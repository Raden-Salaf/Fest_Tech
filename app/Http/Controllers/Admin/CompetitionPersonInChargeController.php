<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CommitteeMember;
use App\Models\Competition;
use App\Models\CompetitionPersonInCharge;
use App\Models\CompetitionPersonInChargeHistory;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CompetitionPersonInChargeController extends Controller
{
    /**
     * Menampilkan kompetisi aktif dan statistik global PJ.
     */
    public function index(): View
    {
        $statistics = [
            'total_competitions' => Competition::query()
                ->where('is_active', true)
                ->count(),

            'assigned' => CompetitionPersonInCharge::query()
                ->whereHas('competition', function ($query) {
                    $query->where('is_active', true);
                })
                ->count(),

            'unassigned' => Competition::query()
                ->where('is_active', true)
                ->whereDoesntHave('personInCharge')
                ->count(),
        ];

        $competitions = Competition::query()
            ->where('is_active', true)
            ->with('personInCharge')
            ->orderBy('name')
            ->paginate(10);

        return view(
            'admin.person-in-charges.index',
            compact('competitions', 'statistics')
        );
    }

    /**
     * Menampilkan form penugasan PJ beserta riwayatnya.
     */
    public function edit(Competition $competition): View
    {
        abort_unless($competition->is_active, 404);

        $competition->load([
            'personInCharge',
            'personInChargeHistories.changedBy',
        ]);

        $committeeMembers = CommitteeMember::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'admin.person-in-charges.edit',
            compact('competition', 'committeeMembers')
        );
    }

    /**
     * Menyimpan PJ baru atau mengganti PJ yang sudah ada.
     */
    public function update(
        Request $request,
        Competition $competition
    ): RedirectResponse {
        abort_unless($competition->is_active, 404);

        // Validasi data berdasarkan sumber PJ yang dipilih.
        $validated = $request->validate([
            'source' => ['required', 'in:committee,manual'],

            'committee_member_id' => [
                'required_if:source,committee',
                'nullable',
                'exists:committee_members,id',
            ],

            'name' => [
                'required_if:source,manual',
                'nullable',
                'string',
                'max:255',
            ],

            'position' => ['nullable', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bio' => ['nullable', 'string'],

            'photo' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            // Alasan wajib agar setiap perubahan memiliki catatan.
            'reason' => ['required', 'string', 'max:2000'],
        ]);

        // Ambil data PJ dari anggota panitia aktif.
        if ($validated['source'] === 'committee') {
            $committeeMember = CommitteeMember::query()
                ->where('is_active', true)
                ->find($validated['committee_member_id']);

            if (!$committeeMember) {
                throw ValidationException::withMessages([
                    'committee_member_id' =>
                        'Anggota panitia tidak ditemukan atau sudah nonaktif.',
                ]);
            }

            $newPerson = [
                'committee_member_id' => $committeeMember->id,
                'name' => $committeeMember->name,
                'position' => $committeeMember->position,
                'institution' => null,
                'email' => $committeeMember->email,
                'phone' => $committeeMember->phone,
                'bio' => $committeeMember->bio,
                'photo' => $committeeMember->photo,
            ];
        } else {
            $newPerson = [
                'committee_member_id' => null,
                'name' => $validated['name'],
                'position' => $validated['position'] ?? null,
                'institution' => $validated['institution'] ?? null,
                'email' => $validated['email'] ?? null,
                'phone' => $validated['phone'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'photo' => null,
            ];
        }

        $uploadedPhotoPath = null;
        $oldManualPhotoPath = null;

        try {
            // Simpan foto baru jika PJ diinput secara manual.
            if (
                $validated['source'] === 'manual'
                && $request->hasFile('photo')
            ) {
                $uploadedPhotoPath = $request->file('photo')
                    ->store('person-in-charges', 'public');

                $newPerson['photo'] = $uploadedPhotoPath;
            }

            // Transaksi menjaga data PJ dan riwayat tetap konsisten.
            DB::transaction(function () use (
                $competition,
                &$newPerson,
                &$oldManualPhotoPath,
                $validated
            ) {
                // Kunci kompetisi agar perubahan PJ tidak bertabrakan.
                Competition::query()
                    ->whereKey($competition->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $assignment = CompetitionPersonInCharge::query()
                    ->where('competition_id', $competition->id)
                    ->lockForUpdate()
                    ->first();

                // Simpan snapshot PJ sebelumnya untuk riwayat.
                $previousPerson = $assignment
                    ? $assignment->only([
                        'committee_member_id',
                        'name',
                        'position',
                        'institution',
                        'email',
                        'phone',
                        'photo',
                    ])
                    : null;

                // Pertahankan foto manual jika tidak ada unggahan baru.
                if (
                    $assignment
                    && $validated['source'] === 'manual'
                    && !$newPerson['photo']
                    && $assignment->committee_member_id === null
                ) {
                    $newPerson['photo'] = $assignment->photo;
                }

                // Foto hanya boleh dihapus jika berasal dari unggahan PJ manual.
                if (
                    $previousPerson
                    && !$previousPerson['committee_member_id']
                    && !empty($previousPerson['photo'])
                    && str_starts_with(
                        $previousPerson['photo'],
                        'person-in-charges/'
                    )
                    && $previousPerson['photo'] !== $newPerson['photo']
                ) {
                    $oldManualPhotoPath = $previousPerson['photo'];
                }

                if ($assignment) {
                    $assignment->update($newPerson);
                } else {
                    CompetitionPersonInCharge::create([
                        'competition_id' => $competition->id,
                        ...$newPerson,
                    ]);
                }

                // Catat PJ lama dan PJ baru sebagai histori.
                CompetitionPersonInChargeHistory::create([
                    'competition_id' => $competition->id,

                    'previous_committee_member_id' =>
                        $previousPerson['committee_member_id'] ?? null,
                    'previous_name' =>
                        $previousPerson['name'] ?? null,
                    'previous_position' =>
                        $previousPerson['position'] ?? null,
                    'previous_institution' =>
                        $previousPerson['institution'] ?? null,
                    'previous_email' =>
                        $previousPerson['email'] ?? null,
                    'previous_phone' =>
                        $previousPerson['phone'] ?? null,

                    'new_committee_member_id' =>
                        $newPerson['committee_member_id'],
                    'new_name' => $newPerson['name'],
                    'new_position' => $newPerson['position'],
                    'new_institution' => $newPerson['institution'],
                    'new_email' => $newPerson['email'],
                    'new_phone' => $newPerson['phone'],

                    'changed_by' => auth()->id(),
                    'reason' => $validated['reason'],
                    'changed_at' => now(),
                ]);
            });

            // Hapus foto manual lama hanya setelah transaksi berhasil.
            if ($oldManualPhotoPath) {
                Storage::disk('public')->delete($oldManualPhotoPath);
            }

            return redirect()
                ->route('admin.person-in-charges.index')
                ->with(
                    'success',
                    'Penanggung jawab kompetisi berhasil disimpan.'
                );

        } catch (\Throwable $e) {
            // Jika database gagal, jangan tinggalkan foto baru tanpa data.
            if ($uploadedPhotoPath) {
                Storage::disk('public')->delete($uploadedPhotoPath);
            }

            report($e);

            return back()
                ->withInput()
                ->with(
                    'error',
                    'Penanggung jawab gagal disimpan. Silakan periksa kembali data.'
                );
        }
    }
}

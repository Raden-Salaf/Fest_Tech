<?php

namespace App\Http\Controllers\Admin;

use App\Exports\CompetitionSubmissionsExport;
use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionSubmission;
use App\Models\CompetitionSubmissionAnswer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class CompetitionSubmissionManagementController extends Controller
{
    /**
     * Menampilkan seluruh pengumpulan karya peserta.
     */
    public function index(Request $request): View
    {
        // Ambil kata pencarian dan filter kompetisi dari query URL.
        $search = trim((string) $request->query('search', ''));
        $competitionId = $request->query('competition_id');

        // Ambil daftar kompetisi untuk dropdown filter.
        $competitions = Competition::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        // Ambil data pengumpulan beserta relasi yang dibutuhkan.
        $submissions = CompetitionSubmission::query()
            ->with([
                'registration.competition',
                'latestVersionRecord',
            ])
            ->withCount('versions')

            // Filter berdasarkan kompetisi yang dipilih.
            ->when(
                $competitionId,
                function (Builder $query) use ($competitionId) {
                    $query->whereHas('registration', function (Builder $registrationQuery) use ($competitionId) {
                        $registrationQuery->where(
                            'competition_id',
                            $competitionId
                        );
                    });
                }
            )

            // Pencarian berdasarkan nama tim, kode pendaftaran,
            // atau nama kompetisi.
            ->when($search !== '', function (Builder $query) use ($search) {
                $query->whereHas('registration', function (Builder $registrationQuery) use ($search) {
                    $registrationQuery
                        ->where('team_name', 'like', "%{$search}%")
                        ->orWhere('registration_code', 'like', "%{$search}%")
                        ->orWhereHas('competition', function (Builder $competitionQuery) use ($search) {
                            $competitionQuery->where(
                                'name',
                                'like',
                                "%{$search}%"
                            );
                        });
                });
            })

            // Pengumpulan terbaru ditampilkan paling atas.
            ->orderByDesc('last_submitted_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.submissions.index', compact(
            'submissions',
            'search',
            'competitions',
            'competitionId'
        ));
    }

    /**
     * Mengekspor seluruh pengumpulan karya dari satu kompetisi.
     */
    public function export(Request $request): BinaryFileResponse
    {
        // Kompetisi wajib dipilih dan harus terdaftar di database.
        $validated = $request->validate([
            'competition_id' => [
                'required',
                'integer',
                'exists:competitions,id',
            ],
        ], [
            'competition_id.required' => 'Pilih kompetisi yang ingin diekspor.',
            'competition_id.exists' => 'Kompetisi yang dipilih tidak ditemukan.',
        ]);

        $competition = Competition::findOrFail(
            $validated['competition_id']
        );

        // Nama file dibuat aman dan mudah dikenali.
        $filename = 'pengumpulan-karya-'
            . Str::slug($competition->name)
            . '-'
            . now()->format('Y-m-d_H-i-s')
            . '.xlsx';

        // Export hanya mengambil submission dari kompetisi terpilih.
        return Excel::download(
            new CompetitionSubmissionsExport($competition),
            $filename
        );
    }

    /**
     * Menampilkan detail dan seluruh riwayat pengumpulan peserta.
     */
    public function show(CompetitionSubmission $submission): View
    {
        // Muat relasi peserta, kompetisi, seluruh versi,
        // serta jawaban pada setiap versi.
        $submission->load([
            'registration.competition',
            'versions.answers',
            'latestVersionRecord.answers',
        ]);

        return view('admin.submissions.show', compact('submission'));
    }

    /**
     * Menampilkan preview file karya peserta secara privat.
     *
     * Preview hanya diperbolehkan untuk PDF dan gambar
     * dengan format yang sudah ditentukan.
     */
    public function preview(
        CompetitionSubmission $submission,
        CompetitionSubmissionAnswer $answer
    ): StreamedResponse {
        // Pastikan jawaban benar-benar berasal dari pengumpulan ini.
        $file = $this->validateSubmissionFile($submission, $answer);

        // Format file yang aman untuk ditampilkan langsung di browser.
        $previewableMimeTypes = [
            'application/pdf',
            'image/jpeg',
            'image/png',
            'image/gif',
            'image/webp',
        ];

        // Tolak preview untuk format yang tidak didukung.
        abort_unless(
            in_array($file['mime'], $previewableMimeTypes, true),
            415,
            'Format file ini tidak mendukung preview. Silakan unduh file untuk membukanya.'
        );

        // Gunakan disk local karena file disimpan secara privat.
        $disk = Storage::disk('local');

        // Tampilkan file langsung di browser tanpa mempublikasikan
        // lokasi penyimpanan aslinya.
        return $disk->response(
            $file['path'],
            $file['filename'],
            [
                'Content-Type' => $file['mime'],
                'X-Content-Type-Options' => 'nosniff',
                'Cache-Control' => 'private, no-store, max-age=0',
                'Pragma' => 'no-cache',
            ],
            'inline'
        );
    }

    /**
     * Mengunduh file karya peserta secara privat.
     */
    public function download(
        CompetitionSubmission $submission,
        CompetitionSubmissionAnswer $answer
    ): StreamedResponse {
        // Validasi kepemilikan jawaban dan keberadaan file.
        $file = $this->validateSubmissionFile($submission, $answer);

        // File tetap diambil dari penyimpanan privat.
        $disk = Storage::disk('local');

        return $disk->download(
            $file['path'],
            $file['filename']
        );
    }

    /**
     * Memvalidasi file jawaban sebelum preview atau download.
     *
     * Pemeriksaan mencakup:
     * - Jawaban harus berasal dari submission yang diminta.
     * - Jawaban harus memiliki tipe field file.
     * - Lokasi file harus tersedia.
     *
     * @return array{path: string, filename: string, mime: string}
     */
    private function validateSubmissionFile(
        CompetitionSubmission $submission,
        CompetitionSubmissionAnswer $answer
    ): array {
        // Pastikan jawaban benar-benar berasal dari versi submission ini.
        $belongsToSubmission = $answer->version()
            ->where('submission_id', $submission->id)
            ->exists();

        abort_unless($belongsToSubmission, 404);

        // Pastikan jawaban merupakan unggahan file.
        abort_unless(
            $answer->field_type === 'file'
                && filled($answer->stored_file_path),
            404
        );

        // File disimpan pada disk local, bukan direktori public.
        $disk = Storage::disk('local');

        // Pastikan file masih tersedia.
        abort_unless(
            $disk->exists($answer->stored_file_path),
            404
        );

        // Ambil MIME type aktual dari file di penyimpanan.
        $mime = $disk->mimeType($answer->stored_file_path)
            ?: 'application/octet-stream';

        // Gunakan nama file asli sebagai nama tampilan/unduhan.
        $filename = basename(
            $answer->original_file_name ?: 'file-peserta'
        );

        return [
            'path' => $answer->stored_file_path,
            'filename' => $filename,
            'mime' => $mime,
        ];
    }
}

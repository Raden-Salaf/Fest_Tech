<?php

namespace App\Exports;

use App\Models\CompetitionRegistration;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ParticipantsExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize
{
    /**
     * Menyimpan filter yang digunakan pada halaman peserta.
     */
    protected array $filters;

    /**
     * Menyimpan daftar pertanyaan formulir yang akan menjadi kolom Excel.
     */
    protected array $formFields = [];

    /**
     * Nomor urut baris data Excel.
     */
    protected int $rowNumber = 0;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;

        // Ambil pertanyaan aktif dari kompetisi yang sesuai filter.
        $competitionIds = CompetitionRegistration::query()
            ->when(
                ! empty($filters['competition_id']),
                fn (Builder $query) => $query->where(
                    'competition_id',
                    $filters['competition_id']
                )
            )
            ->when(
                ! empty($filters['verification_status']),
                fn (Builder $query) => $query->where(
                    'verification_status',
                    $filters['verification_status']
                )
            )
            ->when(
                ! empty($filters['search']),
                function (Builder $query) use ($filters) {
                    $search = trim($filters['search']);

                    $query->where(function (Builder $subQuery) use ($search) {
                        $subQuery
                            ->where('registration_code', 'like', "%{$search}%")
                            ->orWhere('team_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                                $userQuery
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->distinct()
            ->pluck('competition_id');

        $this->formFields = \App\Models\CompetitionFormField::query()
            ->whereIn('competition_id', $competitionIds)
            ->where('is_active', true)
            ->orderBy('competition_id')
            ->orderBy('sort_order')
            ->get(['id', 'competition_id', 'label'])
            ->all();
    }

    /**
     * Mengambil seluruh pendaftaran sesuai filter.
     * Tidak menggunakan pagination agar semua hasil ikut diekspor.
     */
    public function query(): Builder
    {
        return CompetitionRegistration::query()
            ->with([
                'user',
                'competition',
                'members',
                'answers.formField',
                'submissions',
            ])
            ->when(
                ! empty($this->filters['competition_id']),
                fn (Builder $query) => $query->where(
                    'competition_id',
                    $this->filters['competition_id']
                )
            )
            ->when(
                ! empty($this->filters['verification_status']),
                fn (Builder $query) => $query->where(
                    'verification_status',
                    $this->filters['verification_status']
                )
            )
            ->when(
                ! empty($this->filters['search']),
                function (Builder $query) {
                    $search = trim($this->filters['search']);

                    $query->where(function (Builder $subQuery) use ($search) {
                        $subQuery
                            ->where('registration_code', 'like', "%{$search}%")
                            ->orWhere('team_name', 'like', "%{$search}%")
                            ->orWhereHas('user', function (Builder $userQuery) use ($search) {
                                $userQuery
                                    ->where('name', 'like', "%{$search}%")
                                    ->orWhere('email', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->orderByDesc('registered_at')
            ->orderByDesc('id');
    }

    /**
     * Membuat judul kolom Excel.
     */
    public function headings(): array
    {
        $headings = [
            'No.',
            'Kode Pendaftaran',
            'Nama Pendaftar',
            'Email',
            'Kompetisi',
            'Jenis Peserta',
            'Nama Tim',
            'Jumlah Anggota',
            'Anggota Tim',
            'Tanggal Daftar',
            'Status Pendaftaran',
            'Status Verifikasi',
            'Status Pembayaran Terakhir',
        ];

        // Tambahkan kolom sesuai pertanyaan formulir aktif.
        foreach ($this->formFields as $field) {
            $headings[] = $field->label;
        }

        return $headings;
    }

    /**
     * Mengubah satu data pendaftaran menjadi satu baris Excel.
     */
    public function map($registration): array
    {
        $this->rowNumber++;

        // Ketua tim adalah pemilik akun pendaftaran.
        $memberNames = collect([$registration->user?->name])
            ->merge(
                $registration->members
                    ->sortBy('sort_order')
                    ->pluck('name')
            )
            ->filter()
            ->values();

        // Ambil status pengajuan pembayaran paling baru.
        $latestSubmission = $registration->submissions
            ->sortByDesc('submission_number')
            ->first();

        $row = [
            $this->rowNumber,
            $registration->registration_code,
            $registration->user?->name ?? '-',
            $registration->user?->email ?? '-',
            $registration->competition?->name ?? '-',
            $registration->team_name ? 'Tim' : 'Individu',
            $registration->team_name ?? '-',
            $memberNames->count(),
            $memberNames->implode(', '),
            $registration->registered_at?->format('d-m-Y H:i') ?? '-',
            ucfirst($registration->status ?? '-'),
            ucfirst($registration->verification_status ?? '-'),
            ucfirst($latestSubmission?->status ?? 'Belum ada pengajuan'),
        ];

        // Buat peta jawaban berdasarkan ID pertanyaan formulir.
        $answers = $registration->answers->keyBy('form_field_id');

        // Isi kolom pertanyaan. Kosong jika tidak ada jawaban.
        foreach ($this->formFields as $field) {
            $row[] = $answers->get($field->id)?->answer ?? '';
        }

        return $row;
    }

    /**
     * Memberikan format sederhana pada header Excel.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => ['rgb' => '047857'],
                ],
                'alignment' => [
                    'vertical' => 'center',
                ],
            ],
        ];
    }
}

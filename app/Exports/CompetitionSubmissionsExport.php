<?php

namespace App\Exports;

use App\Models\Competition;
use App\Models\CompetitionSubmission;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class CompetitionSubmissionsExport implements
    FromQuery,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize
{
    /**
     * Kompetisi yang dipilih untuk export.
     */
    protected Competition $competition;

    /**
     * Daftar field pengumpulan karya untuk kompetisi.
     */
    protected array $fields = [];

    /**
     * Nomor urut baris Excel.
     */
    protected int $rowNumber = 0;

    public function __construct(Competition $competition)
    {
        $this->competition = $competition;

        // Ambil semua field agar jawaban dari field yang sudah dinonaktifkan
        // tetap dapat terlihat pada hasil export.
        $this->fields = $competition->submissionSetting
            ? $competition->submissionSetting
                ->fields()
                ->orderBy('sort_order')
                ->get([
                    'field_key',
                    'label',
                    'type',
                ])
                ->all()
            : [];
    }

    /**
     * Mengambil seluruh pengumpulan karya pada kompetisi terpilih.
     */
    public function query(): Builder
    {
        return CompetitionSubmission::query()
            ->whereHas('registration', function (Builder $query) {
                $query->where(
                    'competition_id',
                    $this->competition->id
                );
            })
            ->with([
                'registration.user',
                'registration.competition',
                'registration.members',
                'latestVersionRecord.answers',
            ])
            ->orderByDesc('last_submitted_at')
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
            'Kompetisi',
            'Jenis Peserta',
            'Nama Tim',
            'Nama Ketua',
            'Email Ketua',
            'Jumlah Anggota',
            'Anggota Tim',
            'Status Verifikasi',
            'Versi Terakhir',
            'Jenis Versi',
            'Pengumpulan Pertama',
            'Pengumpulan Terakhir',
            'Catatan Peserta',
        ];

        // Tambahkan kolom dinamis sesuai field kompetisi.
        foreach ($this->fields as $field) {
            $headings[] = $field->label;
        }

        return $headings;
    }

    /**
     * Mengubah satu pengumpulan karya menjadi satu baris Excel.
     */
    public function map($submission): array
    {
        $this->rowNumber++;

        $registration = $submission->registration;
        $latestVersion = $submission->latestVersionRecord;

        // Ketua tim adalah pemilik akun pendaftaran.
        $memberNames = collect([
            $registration?->user?->name,
        ])
            ->merge(
                $registration?->members
                    ->sortBy('sort_order')
                    ->pluck('name') ?? collect()
            )
            ->filter()
            ->values();

        // Ambil jawaban hanya dari versi terakhir.
        $answers = $latestVersion?->answers
            ->keyBy('field_key') ?? collect();

        $row = [
            $this->rowNumber,
            $registration?->registration_code ?? '-',
            $registration?->competition?->name ?? '-',
            $registration?->team_name ? 'Tim' : 'Individu',
            $registration?->team_name ?? '-',
            $registration?->user?->name ?? '-',
            $registration?->user?->email ?? '-',
            $memberNames->count(),
            $memberNames->implode(', '),
            ucfirst($registration?->verification_status ?? '-'),
            $submission->latest_version,
            ucfirst($latestVersion?->revision_type ?? '-'),
            $submission->first_submitted_at?->format('d-m-Y H:i') ?? '-',
            $submission->last_submitted_at?->format('d-m-Y H:i') ?? '-',
            $latestVersion?->participant_note ?? '',
        ];

        // Isi jawaban berdasarkan field_key agar urutan kolom konsisten.
        foreach ($this->fields as $field) {
            $answer = $answers->get($field->field_key);

            // Untuk field file, tampilkan nama file asli saja.
            // Lokasi penyimpanan privat tidak dimasukkan ke Excel.
            if ($field->type === 'file') {
                $value = $answer?->original_file_name ?? '';
            } else {
                $value = $answer?->answer_value ?? '';
            }

            $row[] = $value;
        }

        return $row;
    }

    /**
     * Memberikan format pada header Excel.
     */
    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => [
                        'rgb' => 'FFFFFF',
                    ],
                ],
                'fill' => [
                    'fillType' => 'solid',
                    'startColor' => [
                        'rgb' => '047857',
                    ],
                ],
                'alignment' => [
                    'vertical' => 'center',
                    'wrapText' => true,
                ],
            ],
        ];
    }
}

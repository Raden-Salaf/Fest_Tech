<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use App\Models\CompetitionRegistration;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard administrator beserta ringkasan operasional.
     */
    public function index(Request $request)
    {
        // ==========================================
        // VALIDASI FILTER AKTIVITAS
        // ==========================================

        // Pilihan periode yang diperbolehkan.
        $allowedPeriods = ['7', '30', '90', 'all'];

        // Pilihan urutan data yang diperbolehkan.
        $allowedSorts = ['newest', 'oldest'];

        // Ambil filter dari URL dan gunakan nilai default jika tidak valid.
        $period = (string) $request->query('period', '30');
        $sort = (string) $request->query('sort', 'newest');

        if (!in_array($period, $allowedPeriods, true)) {
            $period = '30';
        }

        if (!in_array($sort, $allowedSorts, true)) {
            $sort = 'newest';
        }

        // Batasi panjang kata pencarian agar query tetap terkendali.
        $search = trim((string) $request->query('search', ''));
        $search = mb_substr($search, 0, 100);

        // ==========================================
        // STATISTIK UTAMA
        // ==========================================

        // Menghitung jumlah akun unik yang pernah mendaftar kompetisi.
        $totalParticipants = CompetitionRegistration::distinct('user_id')
            ->count('user_id');

        // Menghitung seluruh administrator.
        $totalAdmins = User::where('role', 'admin')->count();

        // Menghitung seluruh kompetisi.
        $totalCompetitions = Competition::count();

        // Menghitung kompetisi aktif dengan status open.
        $openCompetitions = Competition::where('status', 'open')
            ->where('is_active', true)
            ->count();

        // Menghitung seluruh pendaftaran.
        $totalRegistrations = CompetitionRegistration::count();

        // ==========================================
        // MONITORING STATUS PENDAFTARAN
        // ==========================================

        // Pendaftaran yang masih menunggu pemeriksaan admin.
        $pendingVerifications = CompetitionRegistration::where(
            'verification_status',
            'pending'
        )->count();

        // Pendaftaran yang sudah disetujui.
        $approvedRegistrations = CompetitionRegistration::where(
            'verification_status',
            'approved'
        )->count();

        // Pendaftaran yang ditolak.
        $rejectedRegistrations = CompetitionRegistration::where(
            'verification_status',
            'rejected'
        )->count();

        // ==========================================
        // MONITORING PEMBAYARAN
        // ==========================================

        // Menghitung pendaftaran berbayar yang pengajuan terbarunya
        // masih pending dan sudah memiliki bukti pembayaran.
        $pendingPayments = CompetitionRegistration::query()
            ->where('verification_status', 'pending')
            ->whereHas('competition.paymentSetting', function ($query) {
                $query->where('is_payment_required', true);
            })
            ->whereHas('submissions', function ($query) {
                $query->where('status', 'pending')
                    ->whereNotNull('payment_proof_path')
                    ->whereRaw(
                        'submission_number = (
                            SELECT MAX(latest_submission.submission_number)
                            FROM registration_submissions AS latest_submission
                            WHERE latest_submission.registration_id = registration_submissions.registration_id
                        )'
                    );
            })
            ->count();

        // ==========================================
        // AKTIVITAS PENDAFTARAN
        // ==========================================

        // Query dasar untuk mengambil pendaftaran beserta relasinya.
        // Relasi dimuat sekaligus agar menghindari N+1 query.
        $recentRegistrationsQuery = CompetitionRegistration::query()
            ->with([
                'user',
                'competition',
                'submissions' => function ($query) {
                    $query->orderByDesc('submission_number');
                },
            ]);

        // ==========================================
        // FILTER PERIODE
        // ==========================================

        // Gunakan timezone aplikasi melalui helper now().
        // Periode dihitung berdasarkan hari kalender, termasuk hari ini.
        if ($period !== 'all') {
            $days = (int) $period;

            $startDate = now()
                ->subDays($days - 1)
                ->startOfDay();

            $recentRegistrationsQuery->where(
                'created_at',
                '>=',
                $startDate
            );
        }

        // ==========================================
        // PENCARIAN
        // ==========================================

        // Cari berdasarkan nama peserta, email, atau kode pendaftaran.
        if ($search !== '') {
            $recentRegistrationsQuery->where(function ($query) use ($search) {
                $query->where(
                    'registration_code',
                    'like',
                    "%{$search}%"
                )
                ->orWhereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            });
        }

        // ==========================================
        // PENGURUTAN DAN PAGINATION
        // ==========================================

        // Urutkan berdasarkan waktu pendaftaran.
        // ID menjadi pengurutan tambahan jika timestamp sama.
        $sortDirection = $sort === 'oldest' ? 'asc' : 'desc';

        $recentRegistrationsQuery
            ->orderBy('created_at', $sortDirection)
            ->orderBy('id', $sortDirection);

        // Tampilkan 10 data per halaman.
        // withQueryString mempertahankan filter saat berpindah halaman.
        $recentRegistrations = $recentRegistrationsQuery
            ->paginate(10)
            ->withQueryString();

        // ==========================================
        // INFORMASI FILTER UNTUK TAMPILAN
        // ==========================================

        $periodLabel = match ($period) {
            '7' => '7 hari terakhir',
            '30' => '30 hari terakhir',
            '90' => '90 hari terakhir',
            default => 'Semua waktu',
        };

        // ==========================================
        // MONITORING KUOTA KOMPETISI
        // ==========================================

        // Hitung hanya pendaftaran yang sudah disetujui.
        $quotaAlerts = Competition::query()
            ->where('is_active', true)
            ->whereNotNull('quota')
            ->withCount([
                'registrations as approved_registrations_count' => function ($query) {
                    $query->where('verification_status', 'approved');
                },
            ])
            ->get()
            ->filter(function ($competition) {
                // Kuota nol tidak dihitung sebagai kompetisi yang hampir penuh.
                if ($competition->quota <= 0) {
                    return false;
                }

                // Ambang peringatan dimulai ketika kuota terisi minimal 80%.
                $usagePercentage = (
                    $competition->approved_registrations_count
                    / $competition->quota
                ) * 100;

                return $usagePercentage >= 80;
            })
            ->map(function ($competition) {
                // Tambahkan persentase penggunaan kuota untuk tampilan dashboard.
                $competition->quota_percentage = min(
                    100,
                    round(
                        ($competition->approved_registrations_count / $competition->quota) * 100
                    )
                );

                // Hitung slot yang masih tersedia.
                $competition->remaining_quota = max(
                    0,
                    $competition->quota - $competition->approved_registrations_count
                );

                return $competition;
            })
            ->sortByDesc('quota_percentage')
            ->values();

        // ==========================================
        // KIRIM DATA KE DASHBOARD
        // ==========================================

        return view('admin.dashboard', compact(
            'totalParticipants',
            'totalAdmins',
            'totalCompetitions',
            'openCompetitions',
            'totalRegistrations',
            'pendingVerifications',
            'approvedRegistrations',
            'rejectedRegistrations',
            'pendingPayments',
            'recentRegistrations',
            'quotaAlerts',
            'period',
            'periodLabel',
            'search',
            'sort'
        ));
    }
}

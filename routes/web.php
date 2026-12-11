<?php

use Illuminate\Support\Facades\Route;

// Controller halaman publik.
use App\Http\Controllers\FestivalController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\SponsorController;
use App\Http\Controllers\CommitteeController;

// Controller autentikasi.
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasswordResetController;

// Controller pendaftaran kompetisi.
use App\Http\Controllers\CompetitionRegistrationController;
use App\Http\Controllers\MyRegistrationController;
use App\Http\Controllers\TwibbonParticipantController;
use App\Http\Controllers\CompetitionSubmissionController;

// Controller administrator.
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ParticipantController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CompetitionController as AdminCompetitionController;
use App\Http\Controllers\Admin\CompetitionPaymentController;
use App\Http\Controllers\Admin\CompetitionFormFieldController;
use App\Http\Controllers\Admin\CompetitionSubmissionSettingController;
use App\Http\Controllers\Admin\CompetitionSubmissionFieldController;
use App\Http\Controllers\Admin\CompetitionSubmissionManagementController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SponsorController as AdminSponsorController;
use App\Http\Controllers\Admin\JudgeController;
use App\Http\Controllers\Admin\CommitteeMemberController;
use App\Http\Controllers\Admin\CompetitionPersonInChargeController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TwibbonController;


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

// Halaman utama website.
Route::get('/', [FestivalController::class, 'index'])
    ->name('home');

// Halaman festival.
Route::get('/festival', [FestivalController::class, 'index'])
    ->name('festival.index');

// Halaman daftar berita.
Route::get('/berita', [FestivalController::class, 'berita'])
    ->name('berita.index');

// Detail berita berdasarkan slug.
Route::get('/berita/{slug}', [FestivalController::class, 'detailBerita'])
    ->name('berita.show');

// Halaman daftar sponsor publik.
Route::get('/sponsor', [SponsorController::class, 'index'])
    ->name('sponsor.index');

// Halaman daftar anggota panitia publik.
Route::get('/panitia', [CommitteeController::class, 'index'])
    ->name('panitia.index');

// Daftar seluruh kompetisi.
Route::get('/kompetisi', [CompetitionController::class, 'index'])
    ->name('kompetisi.index');

// Detail kompetisi berdasarkan slug.
Route::get('/kompetisi/{slug}', [CompetitionController::class, 'show'])
    ->name('kompetisi.show');


/*
|--------------------------------------------------------------------------
| AUTENTIKASI
|--------------------------------------------------------------------------
*/

// Menampilkan halaman login.
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

// Memproses login.
Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

// Menampilkan halaman lupa password.
Route::get('/forgot-password', [
    PasswordResetController::class,
    'showLinkRequestForm',
])->middleware('guest')->name('password.request');

// Memproses permintaan tautan reset password.
Route::post('/forgot-password', [
    PasswordResetController::class,
    'sendResetLinkEmail',
])->middleware('guest')->name('password.email');

// Menampilkan halaman pengisian password baru.
Route::get('/reset-password/{token}', [
    PasswordResetController::class,
    'showResetForm',
])->middleware('guest')->name('password.reset');

// Memproses perubahan password.
Route::post('/reset-password', [
    PasswordResetController::class,
    'reset',
])->middleware('guest')->name('password.update');

// Menampilkan halaman registrasi akun.
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

// Memproses registrasi akun.
Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');

// Memproses logout.
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| ROUTE PARTICIPANT
|--------------------------------------------------------------------------
|
| Hanya pengguna yang sudah login dan memiliki role participant
| yang dapat mengakses fitur peserta.
|
*/

Route::middleware(['auth', 'role:participant'])->group(function () {

    // Menampilkan formulir pendaftaran kompetisi.
    Route::get('/kompetisi/{slug}/daftar', [
        CompetitionRegistrationController::class,
        'create',
    ])->name('kompetisi.register');

    // Memproses pendaftaran kompetisi.
    Route::post('/kompetisi/{slug}/daftar', [
        CompetitionRegistrationController::class,
        'store',
    ])->name('kompetisi.register.store');

    // Menampilkan seluruh pendaftaran milik peserta.
    Route::get('/pendaftaran', [
        MyRegistrationController::class,
        'index',
    ])->name('pendaftaran.index');

    // Melihat status dan riwayat pendaftaran.
    Route::get('/pendaftaran/{registration}', [
        CompetitionRegistrationController::class,
        'showStatus',
    ])->name('pendaftaran.status');

    // Mengajukan ulang pendaftaran yang ditolak.
    Route::post('/pendaftaran/{registration}/ajukan-ulang', [
        CompetitionRegistrationController::class,
        'resubmit',
    ])->name('pendaftaran.resubmit');


    /*
    |--------------------------------------------------------------------------
    | PENGUMPULAN KARYA PESERTA
    |--------------------------------------------------------------------------
    */

    // Menampilkan formulir dan riwayat pengumpulan karya.
    Route::get('/pendaftaran/{registration}/karya', [
        CompetitionSubmissionController::class,
        'create',
    ])->name('pendaftaran.submission.create');

    // Memproses pengumpulan karya pertama atau revisi.
    Route::post('/pendaftaran/{registration}/karya', [
        CompetitionSubmissionController::class,
        'store',
    ])->name('pendaftaran.submission.store');

    // Mengunduh file karya dari penyimpanan privat.
    Route::get('/pendaftaran/{registration}/karya/file/{answer}', [
        CompetitionSubmissionController::class,
        'download',
    ])->name('pendaftaran.submission.download');


    /*
    |--------------------------------------------------------------------------
    | TWIBBON PESERTA
    |--------------------------------------------------------------------------
    */

    Route::get('/kompetisi/{slug}/twibbon', [
        TwibbonParticipantController::class,
        'show',
    ])->name('kompetisi.twibbon');
});


/*
|--------------------------------------------------------------------------
| ROUTE ADMINISTRATOR
|--------------------------------------------------------------------------
|
| Semua route di dalam group ini hanya dapat diakses oleh admin.
| Prefix URL: /admin
| Prefix nama route: admin.
|
*/

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN KOMPETISI
        |--------------------------------------------------------------------------
        */

        Route::resource('competitions', AdminCompetitionController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN PENGUMPULAN KARYA
        |--------------------------------------------------------------------------
        */

        Route::get('/competitions/{competition}/submission', [
            CompetitionSubmissionSettingController::class,
            'edit',
        ])->name('competitions.submission.edit');

        Route::put('/competitions/{competition}/submission', [
            CompetitionSubmissionSettingController::class,
            'update',
        ])->name('competitions.submission.update');


        /*
        |--------------------------------------------------------------------------
        | FORM BUILDER PENGUMPULAN KARYA
        |--------------------------------------------------------------------------
        */

        Route::get('/competitions/{competition}/submission/fields', [
            CompetitionSubmissionFieldController::class,
            'index',
        ])->name('competitions.submission.fields.index');

        Route::get('/competitions/{competition}/submission/fields/create', [
            CompetitionSubmissionFieldController::class,
            'create',
        ])->name('competitions.submission.fields.create');

        Route::post('/competitions/{competition}/submission/fields', [
            CompetitionSubmissionFieldController::class,
            'store',
        ])->name('competitions.submission.fields.store');

        Route::get('/competitions/{competition}/submission/fields/{field}/edit', [
            CompetitionSubmissionFieldController::class,
            'edit',
        ])->name('competitions.submission.fields.edit');

        Route::put('/competitions/{competition}/submission/fields/{field}', [
            CompetitionSubmissionFieldController::class,
            'update',
        ])->name('competitions.submission.fields.update');

        Route::delete('/competitions/{competition}/submission/fields/{field}', [
            CompetitionSubmissionFieldController::class,
            'destroy',
        ])->name('competitions.submission.fields.destroy');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PENGUMPULAN KARYA ADMIN
        |--------------------------------------------------------------------------
        */

        // Menampilkan seluruh pengumpulan karya.
        Route::get('/submissions', [
            CompetitionSubmissionManagementController::class,
            'index',
        ])->name('submissions.index');

        // Export Excel berdasarkan kompetisi yang dipilih.
        // Route ini harus berada sebelum route detail {submission}.
        Route::get('/submissions/export', [
            CompetitionSubmissionManagementController::class,
            'export',
        ])->name('submissions.export');

        // Menampilkan detail pengumpulan karya dan riwayat revisi.
        Route::get('/submissions/{submission}', [
            CompetitionSubmissionManagementController::class,
            'show',
        ])->name('submissions.show');

        // Menampilkan preview file jawaban peserta secara privat.
        Route::get('/submissions/{submission}/answers/{answer}/preview', [
            CompetitionSubmissionManagementController::class,
            'preview',
        ])->name('submissions.answers.preview');

        // Mengunduh file jawaban peserta secara privat.
        Route::get('/submissions/{submission}/answers/{answer}/download', [
            CompetitionSubmissionManagementController::class,
            'download',
        ])->name('submissions.answers.download');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN FIELD FORMULIR KOMPETISI
        |--------------------------------------------------------------------------
        */

        Route::get('/competitions/{competition}/fields', [
            CompetitionFormFieldController::class,
            'index',
        ])->name('competitions.fields.index');

        Route::get('/competitions/{competition}/fields/create', [
            CompetitionFormFieldController::class,
            'create',
        ])->name('competitions.fields.create');

        Route::post('/competitions/{competition}/fields', [
            CompetitionFormFieldController::class,
            'store',
        ])->name('competitions.fields.store');

        Route::get('/competitions/{competition}/fields/{field}/edit', [
            CompetitionFormFieldController::class,
            'edit',
        ])->name('competitions.fields.edit');

        Route::put('/competitions/{competition}/fields/{field}', [
            CompetitionFormFieldController::class,
            'update',
        ])->name('competitions.fields.update');

        Route::delete('/competitions/{competition}/fields/{field}', [
            CompetitionFormFieldController::class,
            'destroy',
        ])->name('competitions.fields.destroy');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PESERTA KOMPETISI
        |--------------------------------------------------------------------------
        */

        Route::get('/participants', [ParticipantController::class, 'index'])
            ->name('participants.index');

        Route::get('/participants/export', [
            ParticipantController::class,
            'export',
        ])->name('participants.export');

        Route::get('/participants/submissions/{submission}/proof', [
            ParticipantController::class,
            'proof',
        ])->name('participants.submissions.proof');

        // Menampilkan preview file jawaban formulir pendaftaran.
        Route::get('/participants/{registration}/answers/{answer}/preview', [
            ParticipantController::class,
            'previewAnswer',
        ])->name('participants.answers.preview');

        // Mengunduh file jawaban formulir pendaftaran.
        Route::get('/participants/{registration}/answers/{answer}/download', [
            ParticipantController::class,
            'downloadAnswer',
        ])->name('participants.answers.download');

        Route::get('/participants/{registration}', [
            ParticipantController::class,
            'show',
        ])->name('participants.show');

        Route::patch('/participants/{registration}/approve', [
            ParticipantController::class,
            'approve',
        ])->name('participants.approve');

        Route::patch('/participants/{registration}/reject', [
            ParticipantController::class,
            'reject',
        ])->name('participants.reject');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN USERS
        |--------------------------------------------------------------------------
        */

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::get('/users/{user}/edit', [UserController::class, 'edit'])
            ->name('users.edit');

        Route::put('/users/{user}', [UserController::class, 'update'])
            ->name('users.update');

        Route::delete('/users/{user}', [UserController::class, 'destroy'])
            ->name('users.destroy');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN BERITA
        |--------------------------------------------------------------------------
        */

        Route::resource('news', NewsController::class);


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN SPONSOR
        |--------------------------------------------------------------------------
        */

        Route::resource('sponsors', AdminSponsorController::class);


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN JURI
        |--------------------------------------------------------------------------
        */

        Route::resource('judges', JudgeController::class);


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PANITIA
        |--------------------------------------------------------------------------
        */

        Route::resource('committee-members', CommitteeMemberController::class);


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PENANGGUNG JAWAB (PJ) KOMPETISI
        |--------------------------------------------------------------------------
        */

        Route::get('/person-in-charges', [
            CompetitionPersonInChargeController::class,
            'index',
        ])->name('person-in-charges.index');

        Route::get('/person-in-charges/{competition}/edit', [
            CompetitionPersonInChargeController::class,
            'edit',
        ])->name('person-in-charges.edit');

        Route::put('/person-in-charges/{competition}', [
            CompetitionPersonInChargeController::class,
            'update',
        ])->name('person-in-charges.update');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PEMBAYARAN KOMPETISI
        |--------------------------------------------------------------------------
        */

        Route::get('/payments', [CompetitionPaymentController::class, 'index'])
            ->name('payments.index');

        Route::get('/competitions/{competition}/payment', [
            CompetitionPaymentController::class,
            'edit',
        ])->name('payments.edit');

        Route::put('/competitions/{competition}/payment', [
            CompetitionPaymentController::class,
            'update',
        ])->name('payments.update');

        Route::post('/competitions/{competition}/payment/methods', [
            CompetitionPaymentController::class,
            'storeMethod',
        ])->name('payments.methods.store');

        Route::put('/competitions/{competition}/payment/methods/{method}', [
            CompetitionPaymentController::class,
            'updateMethod',
        ])->name('payments.methods.update');

        Route::delete('/competitions/{competition}/payment/methods/{method}', [
            CompetitionPaymentController::class,
            'destroyMethod',
        ])->name('payments.methods.destroy');


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN WEBSITE
        |--------------------------------------------------------------------------
        */

        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN TWIBBON
        |--------------------------------------------------------------------------
        */

        Route::get('/twibbons', [TwibbonController::class, 'index'])
            ->name('twibbons.index');

        Route::get('/twibbons/{competition}/edit', [
            TwibbonController::class,
            'edit',
        ])->name('twibbons.edit');

        Route::put('/twibbons/{competition}', [
            TwibbonController::class,
            'update',
        ])->name('twibbons.update');

        Route::delete('/twibbons/{competition}', [
            TwibbonController::class,
            'destroy',
        ])->name('twibbons.destroy');
    });

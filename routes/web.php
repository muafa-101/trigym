<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EnrollController;
use App\Http\Controllers\GenerateCodeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - TriGym Laravel
|--------------------------------------------------------------------------
| Seluruh rute aplikasi didaftarkan di sini dan diarahkan ke method
| Controller terkait dengan arsitektur RESTful CRUD (Pertemuan 10).
*/

// 1. Halaman Beranda & Informasi Legal (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home.index');

Route::get('/kebijakan-privasi', fn () => view('legal.show', [
    'pageTitle' => 'Kebijakan Privasi - TriGym',
    'metaDescription' => 'Kebijakan privasi TriGym mengenai perlindungan data pribadi anggota, riwayat check-in, dan informasi keanggotaan.',
    'header' => 'auth',
    'footer' => 'legal',
    'bodyClass' => 'flex min-h-screen flex-col',
    'heading' => 'Kebijakan Privasi TriGym',
    'intro' => 'Kami menjaga kerahasiaan dan keamanan data pribadi seluruh anggota TriGym.',
    'sections' => [
        ['title' => 'Data yang Kami Kumpulkan', 'body' => 'TriGym mengumpulkan nama lengkap, alamat email, foto profil opsional, pilihan paket membership, dan catatan check-in untuk keperluan layanan keanggotaan.'],
        ['title' => 'Penggunaan Data', 'body' => 'Data digunakan secara internal untuk verifikasi akses gym, pendaftaran kelas latihan, dan informasi masa aktif paket membership.'],
    ],
]))->name('legal.privacy');

Route::get('/syarat-ketentuan', fn () => view('legal.show', [
    'pageTitle' => 'Syarat & Ketentuan - TriGym',
    'metaDescription' => 'Syarat dan ketentuan keanggotaan TriGym terkait penggunaan fasilitas, jadwal kelas, dan masa berlaku paket membership.',
    'header' => 'auth',
    'footer' => 'legal',
    'bodyClass' => 'flex min-h-screen flex-col',
    'heading' => 'Syarat & Ketentuan TriGym',
    'intro' => 'Ketentuan penggunaan fasilitas dan layanan keanggotaan di pusat kebugaran TriGym.',
    'sections' => [
        ['title' => 'Keanggotaan & Akses', 'body' => 'Member wajib melakukan check-in menggunakan kode digital sebelum menggunakan area latihan serta menjaga kebersihan peralatan.'],
        ['title' => 'Kelas & Masa Aktif', 'body' => 'Pendaftaran kelas mengikuti kuota jadwal yang tersedia, dan akses fasilitas berlaku sesuai masa aktif paket yang dipilih.'],
    ],
]))->name('legal.terms');

Route::get('/sitemap.xml', function () {
    $urls = [
        ['loc' => route('home.index'), 'changefreq' => 'weekly', 'priority' => '1.0'],
        ['loc' => route('login'), 'changefreq' => 'monthly', 'priority' => '0.6'],
        ['loc' => route('register'), 'changefreq' => 'monthly', 'priority' => '0.8'],
        ['loc' => route('legal.privacy'), 'changefreq' => 'yearly', 'priority' => '0.3'],
        ['loc' => route('legal.terms'), 'changefreq' => 'yearly', 'priority' => '0.3'],
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
        .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";

    foreach ($urls as $item) {
        $xml .= "  <url>\n"
            .'    <loc>'.e($item['loc'])."</loc>\n"
            .'    <changefreq>'.$item['changefreq']."</changefreq>\n"
            .'    <priority>'.$item['priority']."</priority>\n"
            ."  </url>\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap');

// 2. Rute Autentikasi (Sign In, Sign Up, Logout)
Route::middleware('guest')->group(function () {
    Route::get('/signin', [AuthController::class, 'signInIndex'])->name('login');
    Route::post('/signin', [AuthController::class, 'signIn']);

    Route::get('/signup', [AuthController::class, 'signUpIndex'])->name('register');
    Route::post('/signup', [AuthController::class, 'signUp']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// 3. Rute Khusus Member (Wajib Login)
Route::middleware('auth')->group(function () {
    // Dashboard Member
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Pendaftaran Kelas (Enroll)
    Route::get('/enroll', [EnrollController::class, 'index'])->name('enroll.index');
    Route::post('/enroll', [EnrollController::class, 'store'])->name('enroll.store');

    // Generate Check-in Code (AJAX)
    Route::post('/generate-code', [GenerateCodeController::class, 'index'])->name('generate-code.index');

    // CRUD Program Management (Pertemuan 10 Web Programming)
    Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
    Route::get('/programs/create', [ProgramController::class, 'create'])->name('programs.create');
    Route::post('/programs', [ProgramController::class, 'store'])->name('programs.store');
    Route::get('/programs/{id}/edit', [ProgramController::class, 'edit'])->name('programs.edit');
    Route::post('/programs/update/{id}', [ProgramController::class, 'update'])->name('programs.update');
    Route::put('/programs/{id}', [ProgramController::class, 'update'])->name('programs.update.put');
    Route::post('/programs/delete/{id}', [ProgramController::class, 'destroy'])->name('programs.destroy');
    Route::delete('/programs/{id}', [ProgramController::class, 'destroy'])->name('programs.destroy.delete');

    // CRUD Pengelolaan Informasi User & Member
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::post('/users/update/{id}', [UserController::class, 'update'])->name('users.update');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update.put');
    Route::post('/users/delete/{id}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy.delete');
});

// 4. Kompatibilitas URL Lama (.php) -> Redirect permanen 301 ke URL deskriptif
Route::permanentRedirect('/index.php', '/');
Route::permanentRedirect('/dashboard.php', '/dashboard');
Route::permanentRedirect('/signin.php', '/signin');
Route::permanentRedirect('/signup.php', '/signup');
Route::permanentRedirect('/programs.php', '/programs');
Route::permanentRedirect('/users.php', '/users');
Route::post('/generate-code.php', [GenerateCodeController::class, 'index'])->middleware('auth');
Route::post('/enroll.php', [EnrollController::class, 'store'])->middleware('auth');
Route::post('/logout.php', [AuthController::class, 'logout'])->middleware('auth');

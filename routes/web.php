<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Pengunjung\ProfileController as PengunjungProfileController;
use App\Http\Controllers\Musician\DashboardController as MusicianDashboard;
use App\Http\Controllers\Musician\SongController as MusicianSongController;
use App\Http\Controllers\Musician\TransactionController as MusicianTransactionController;
use App\Http\Controllers\Musician\ProfileController as MusicianProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\SongController as AdminSongController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;

// ── Public Routes ──────────────────────────────────────────────────────────────

Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/explore', [PublicController::class, 'explore'])->name('explore');
Route::get('/search', [PublicController::class, 'search'])->name('search');
Route::get('/songs/{slug}', [PublicController::class, 'show'])->name('songs.show');
Route::get('/musicians/{id}', [PublicController::class, 'musician'])->name('musicians.show');
Route::get('/audio/{id}', [PublicController::class, 'streamAudio'])->name('audio.stream');

// Rating & Comment (Pendengar only — Guest cannot rate or comment)
Route::middleware(['auth:pendengar', 'pengunjung'])->group(function () {
    Route::post('/songs/{id}/rate', [PublicController::class, 'rateSong'])->name('songs.rate');
    Route::post('/songs/{id}/comment', [PublicController::class, 'commentSong'])->name('songs.comment');
});

// ── Auth Routes ────────────────────────────────────────────────────────────────

Route::middleware('guest:pendengar,musisi,admin')->group(function () {
    // General login & register
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    // Dedicated Role-Specific Login Routes
    Route::get('/pengunjung/login', [LoginController::class, 'showLoginForm'])->name('pengunjung.login');
    Route::post('/pengunjung/login', [LoginController::class, 'login']);

    Route::get('/musisi/login', [LoginController::class, 'showLoginForm'])->name('musisi.login');
    Route::post('/musisi/login', [LoginController::class, 'login']);

    Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('admin.login');
    Route::post('/admin/login', [LoginController::class, 'login']);

    // Dedicated Role-Specific Register Routes (No public Admin register!)
    Route::get('/pengunjung/register', [RegisterController::class, 'showRegistrationForm'])->name('pengunjung.register');
    Route::post('/pengunjung/register', [RegisterController::class, 'registerPengunjung']);

    Route::get('/musisi/register', [RegisterController::class, 'showRegistrationForm'])->name('musisi.register');
    Route::post('/musisi/register', [RegisterController::class, 'registerMusisi']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth:pendengar,musisi,admin');

// ── Pengunjung (Listener / Pendengar) Portal ────────────────────────────────────

Route::middleware(['auth:pendengar', 'pengunjung'])->prefix('pengunjung')->name('pengunjung.')->group(function () {
    Route::get('/profil', [PengunjungProfileController::class, 'show'])->name('profil');
    Route::put('/profil', [PengunjungProfileController::class, 'updateProfile'])->name('profil.update');
    Route::put('/profil/password', [PengunjungProfileController::class, 'updatePassword'])->name('profil.password');
});

// ── Musician Dashboard ─────────────────────────────────────────────────────────

Route::middleware(['auth:musisi', 'musician'])->prefix('musician')->name('musician.')->group(function () {
    Route::get('/dashboard', [MusicianDashboard::class, 'index'])->name('dashboard');

    // Songs
    Route::get('/songs', [MusicianSongController::class, 'index'])->name('songs.index');
    Route::get('/songs/create', [MusicianSongController::class, 'create'])->name('songs.create');
    Route::post('/songs', [MusicianSongController::class, 'store'])->name('songs.store');
    Route::get('/songs/{id}', [MusicianSongController::class, 'show'])->name('songs.show');
    Route::post('/songs/{id}/resubmit', [MusicianSongController::class, 'resubmit'])->name('songs.resubmit');

    // Transactions
    Route::get('/transactions', [MusicianTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [MusicianTransactionController::class, 'show'])->name('transactions.show');

    // Certificates
    Route::get('/certificates', [MusicianTransactionController::class, 'certificates'])->name('certificates.index');
    Route::get('/certificates/{id}/download', [MusicianTransactionController::class, 'downloadCertificate'])->name('certificates.download');

    // Profile
    Route::get('/profile', [MusicianProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [MusicianProfileController::class, 'update'])->name('profile.update');
});

// ── Admin Dashboard ────────────────────────────────────────────────────────────

Route::middleware(['auth:admin', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Songs Management
    Route::get('/songs', [AdminSongController::class, 'index'])->name('songs.index');
    Route::get('/songs/queue', [AdminSongController::class, 'queue'])->name('songs.queue');
    Route::get('/songs/{id}', [AdminSongController::class, 'show'])->name('songs.show');
    Route::post('/songs/{id}/approve', [AdminSongController::class, 'approve'])->name('songs.approve');
    Route::post('/songs/{id}/reject', [AdminSongController::class, 'reject'])->name('songs.reject');
    Route::post('/songs/{id}/revision', [AdminSongController::class, 'requestRevision'])->name('songs.revision');

    // Users
    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::get('/users/{id}', [AdminUserController::class, 'show'])->name('users.show');
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    // Comments
    Route::get('/comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('/comments/{id}/toggle', [AdminCommentController::class, 'toggleApproval'])->name('comments.toggle');
    Route::delete('/comments/{id}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');

    // Transactions
    Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [AdminTransactionController::class, 'show'])->name('transactions.show');

    // Certificates
    Route::get('/certificates', [AdminTransactionController::class, 'certificates'])->name('certificates.index');
    Route::get('/certificates/{id}/download', [AdminTransactionController::class, 'downloadCertificate'])->name('certificates.download');
});

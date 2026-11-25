<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\BracketController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\MatchController;
use App\Http\Controllers\Admin\RegistrationController as AdminRegistrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\TournamentController as AdminTournamentController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Peserta\DashboardController as PesertaDashboardController;
use App\Http\Controllers\Peserta\NotificationController;
use App\Http\Controllers\Peserta\RegistrationController;
use App\Http\Controllers\Peserta\ScheduleController;
use App\Http\Controllers\Peserta\TeamController;
use App\Http\Controllers\Peserta\TeamMemberController;
use App\Http\Controllers\TournamentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('turnamen', [TournamentController::class, 'index'])->name('tournaments.index');
Route::get('turnamen/{tournament:slug}', [TournamentController::class, 'show'])->name('tournaments.show');
Route::get('turnamen/{tournament:slug}/bracket', [TournamentController::class, 'bracket'])->name('tournaments.bracket');
Route::get('turnamen/{tournament:slug}/klasemen', [TournamentController::class, 'standings'])->name('tournaments.standings');

Route::middleware('auth')->group(function (): void {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::prefix('peserta')->name('peserta.')
        ->middleware('role:kapten,anggota')
        ->group(function (): void {
            Route::get('/', [PesertaDashboardController::class, 'index'])->name('dashboard');

            Route::get('tim', [TeamController::class, 'index'])->name('teams.index');
            Route::get('tim/buat', [TeamController::class, 'create'])->name('teams.create');
            Route::post('tim', [TeamController::class, 'store'])->name('teams.store');
            Route::get('tim/{team}/edit', [TeamController::class, 'edit'])->name('teams.edit');
            Route::put('tim/{team}', [TeamController::class, 'update'])->name('teams.update');

            Route::post('tim/{team}/anggota', [TeamMemberController::class, 'store'])->name('members.store');
            Route::put('tim/{team}/anggota/{member}', [TeamMemberController::class, 'update'])->name('members.update');
            Route::delete('tim/{team}/anggota/{member}', [TeamMemberController::class, 'destroy'])->name('members.destroy');

            Route::get('pendaftaran', [RegistrationController::class, 'index'])->name('registrations.index');
            Route::post('pendaftaran', [RegistrationController::class, 'store'])->name('registrations.store');
            Route::delete('pendaftaran/{registration}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

            Route::get('jadwal', [ScheduleController::class, 'index'])->name('schedule.index');
            Route::get('riwayat', [ScheduleController::class, 'history'])->name('history.index');
            Route::get('notifikasi', [NotificationController::class, 'index'])->name('notifications.index');
        });

    Route::prefix('admin')->name('admin.')
        ->middleware('role:admin')
        ->group(function (): void {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

            Route::get('turnamen', [AdminTournamentController::class, 'index'])->name('tournaments.index');
            Route::get('turnamen/buat', [AdminTournamentController::class, 'create'])->name('tournaments.create');
            Route::post('turnamen', [AdminTournamentController::class, 'store'])->name('tournaments.store');
            Route::get('turnamen/{tournament}/edit', [AdminTournamentController::class, 'edit'])->name('tournaments.edit');
            Route::put('turnamen/{tournament}', [AdminTournamentController::class, 'update'])->name('tournaments.update');
            Route::delete('turnamen/{tournament}', [AdminTournamentController::class, 'destroy'])->name('tournaments.destroy');
            Route::get('turnamen/{tournament}/pemenang', [AdminTournamentController::class, 'winner'])->name('tournaments.winner');

            Route::get('verifikasi', [AdminRegistrationController::class, 'index'])->name('registrations.index');
            Route::patch('verifikasi/{registration}/setujui', [AdminRegistrationController::class, 'approve'])->name('registrations.approve');
            Route::patch('verifikasi/{registration}/tolak', [AdminRegistrationController::class, 'reject'])->name('registrations.reject');

            Route::get('turnamen/{tournament}/bracket', [BracketController::class, 'show'])->name('brackets.show');
            Route::post('turnamen/{tournament}/bracket', [BracketController::class, 'generate'])->name('brackets.generate');

            Route::get('turnamen/{tournament}/jadwal', [MatchController::class, 'index'])->name('matches.index');
            Route::patch('pertandingan/{match}/jadwal', [MatchController::class, 'schedule'])->name('matches.schedule');
            Route::patch('pertandingan/{match}/skor', [MatchController::class, 'score'])->name('matches.score');

            Route::get('laporan', [ReportController::class, 'index'])->name('reports.index');
            Route::get('laporan/{tournament}/csv', [ReportController::class, 'export'])->name('reports.export');

            Route::get('pengguna', [UserController::class, 'index'])->name('users.index');
            Route::patch('pengguna/{user}/peran', [UserController::class, 'updateRole'])->name('users.role');
            Route::delete('pengguna/{user}', [UserController::class, 'destroy'])->name('users.destroy');

            Route::get('pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
            Route::get('pengumuman/buat', [AnnouncementController::class, 'create'])->name('announcements.create');
            Route::post('pengumuman', [AnnouncementController::class, 'store'])->name('announcements.store');
            Route::get('pengumuman/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
            Route::put('pengumuman/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
            Route::delete('pengumuman/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
        });
});

require __DIR__.'/settings.php';

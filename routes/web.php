<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\FamilyManagementController;
use App\Http\Controllers\Admin\PayrollController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\TutorManagementController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Parent\BookingController;
use App\Http\Controllers\Parent\PaymentController;
use App\Http\Controllers\Parent\StudentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TutorController;
use App\Http\Controllers\Tutor\BookingController as TutorBookingController;
use App\Http\Controllers\Tutor\BookingRequestController;
use App\Http\Controllers\Tutor\PayrollController as TutorPayrollController;
use App\Http\Controllers\Tutor\StudentController as TutorStudentController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Page d'accueil publique & Recherche Tuteurs (Phase 1)
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/tutors', [TutorController::class, 'publicIndex'])->name('tutors.index');
Route::get('/tutors/{id}', [TutorController::class, 'show'])->name('tutors.show');

Route::get('/services', function () {
    return view('pages.services');
})->name('services');

Route::get('/a-propos', function () {
    return view('pages.a-propos');
})->name('a-propos');


/*
|--------------------------------------------------------------------------
| Dashboards & Espaces par Rôle (Protégés par auth & verified)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {
    // Espace Administrateur
    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/admin/tutors', [TutorManagementController::class, 'index'])->name('admin.tutors');
        Route::get('/admin/tutors/{id}', [TutorManagementController::class, 'show'])->name('admin.tutors.show');
        Route::get('/admin/tutors/{id}/documents/{type}', [TutorManagementController::class, 'document'])->name('admin.tutors.document');
        Route::get('/admin/tutors/documents/{type}/{filename}', [TutorManagementController::class, 'documentByFilename'])->name('admin.tutors.documents.by-filename');
        Route::post('/admin/tutors/{id}/approve', [TutorManagementController::class, 'approve'])->name('admin.tutors.approve');
        Route::post('/admin/tutors/{id}/reject', [TutorManagementController::class, 'reject'])->name('admin.tutors.reject');
        Route::get('/admin/families', [FamilyManagementController::class, 'index'])->name('admin.families');
        Route::get('/admin/payroll', [PayrollController::class, 'index'])->name('admin.payroll');
        Route::get('/admin/payroll-list', [PayrollController::class, 'index'])->name('admin.payroll.index');
        Route::post('/admin/payroll/{booking}/release', [PayrollController::class, 'releaseFunds'])->name('admin.payroll.release');
        Route::get('/admin/settings', [SettingsController::class, 'index'])->name('admin.settings');
        Route::put('/admin/settings', [SettingsController::class, 'update'])->name('admin.settings.update');
        Route::get('/admin/logs', [ActivityLogController::class, 'index'])->name('admin.logs');
    });

    // Espace Parent (Étape 7)
    Route::middleware('role:parent')->group(function () {
        Route::get('/parent/dashboard', function () {
            return view('dashboards.parent');
        })->name('parent.dashboard');
        Route::get('/parent/directory', [BookingController::class, 'directory'])->name('parent.directory');
        Route::get('/parent/students', [StudentController::class, 'index'])->name('parent.students.index');
        Route::post('/parent/students', [StudentController::class, 'store'])->name('parent.students.store');
        Route::delete('/parent/students/{id}', [StudentController::class, 'destroy'])->name('parent.students.destroy');
        Route::get('/parent/bookings/create/{tutor}', [BookingController::class, 'create'])->name('parent.bookings.create');
        Route::post('/parent/bookings/{tutor}', [BookingController::class, 'store'])->name('parent.bookings.store');
        Route::get('/parent/tutors/{tutor}/book', [BookingController::class, 'create'])->name('parent.tutors.book');
        Route::post('/parent/tutors/{tutor}/book', [BookingController::class, 'store'])->name('parent.tutors.book.store');
        Route::get('/parent/payments', [PaymentController::class, 'index'])->name('parent.payments.index');
        Route::get('/parent/payments/{booking}/checkout', [PaymentController::class, 'checkout'])->name('parent.payments.checkout');
        Route::post('/parent/payments/{booking}/process', [PaymentController::class, 'process'])->name('parent.payments.process');
        Route::post('/parent/payments/{booking}/process-sandbox', [PaymentController::class, 'processSandbox'])->name('parent.payments.processSandbox');
    });

    // Espace Tuteur & Répétiteur (Étape 6.2 & 8.1)
    Route::middleware('role:tutor,repetiteur')->group(function () {
        Route::get('/tutor/dashboard', [TutorController::class, 'index'])->name('tutor.dashboard');
        Route::get('/repetiteur/dashboard', [TutorController::class, 'index'])->name('repetiteur.dashboard');
        Route::post('/tutor/profile', [TutorController::class, 'updateProfile'])->name('tutor.profile.update');
        Route::get('/tutor/bookings', [TutorBookingController::class, 'index'])->name('tutor.bookings.index');
        Route::match(['post', 'put'], '/tutor/bookings/{booking}/accept', [TutorBookingController::class, 'accept'])->name('tutor.bookings.accept');
        Route::match(['post', 'put'], '/tutor/bookings/{booking}/reject', [TutorBookingController::class, 'reject'])->name('tutor.bookings.reject');
        Route::get('/tutor/students', [TutorStudentController::class, 'index'])->name('tutor.students.index');
        Route::get('/tutor/payroll', [TutorPayrollController::class, 'index'])->name('tutor.payroll.index');
    });
});

/*
|--------------------------------------------------------------------------
| Profil utilisateur commun (accessible à tous les rôles connectés)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestion des notifications
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
});

require __DIR__.'/auth.php';

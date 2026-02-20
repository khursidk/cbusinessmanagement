<?php

use App\Http\Controllers\ProfileController;
 use App\Http\Controllers\UserController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\CourseRegistrationController;
 use App\Http\Controllers\ProfileController as AdminProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\ServiceRequestController;
use App\Http\Controllers\BlogController;

 use App\Http\Controllers\FrontendController;

Route::get('/', [FrontendController::class, 'index'])->name('home');

Route::get('/about', [FrontendController::class, 'about'])->name('about');

Route::get('/gallery', [FrontendController::class, 'gallery'])->name('gallery');

Route::get('/courses', [FrontendController::class, 'courses'])->name('courses');
Route::get('/registerpage', [FrontendController::class, 'registerpage'])->name('registerpage');
Route::post('/course-registration', [CourseRegistrationController::class, 'store'])->name('course-registration.store');
Route::get('/course-registration/success', [CourseRegistrationController::class, 'success'])->name('course-registration.success');
Route::get('/course-registration', [CourseRegistrationController::class, 'create'])->name('course-registration.create');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::get('/get-consult', [FrontendController::class, 'getconsult'])->name('getconsult');
Route::post('/service-request', [ServiceRequestController::class, 'store'])->name('service-request.store');
Route::post('/contact/submit', [ContactController::class, 'store'])->name('contact.submit');
Route::get('/services', [FrontendController::class, 'service'])->name('services');
  Route::get('/business-analysis', [FrontendController::class, 'businessAnalysis'])->name('services.business-analysis');

    Route::get('/strategic-planning', [FrontendController::class, 'strategicPlanning'])->name('services.strategic-planning');

    Route::get('/hr-services', [FrontendController::class, 'hrServices'])->name('services.hr-services');

    Route::get('/financial-management', [FrontendController::class, 'financialManagement'])->name('services.financial-management');

    Route::get('/legal-compliance', [FrontendController::class, 'legalCompliance'])->name('services.legal-compliance');

    Route::get('/training', [FrontendController::class, 'training'])->name('services.training');

    Route::get('/business-consulting', [FrontendController::class, 'businessConsulting'])->name('services.business-consulting');

    Route::get('/management-consulting', [FrontendController::class, 'managementConsulting'])->name('services.management-consulting');

    Route::get('/organisational-strategy-efficiency', [FrontendController::class, 'organisationalStrategy'])->name('services.organisational-strategy');

    Route::get('/business-planning', [FrontendController::class, 'businessPlanning'])->name('services.business-planning');
// routes/web.php

Route::get('/blog',        [BlogController::class, 'publicIndex'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'publicShow'])->name('blog.show');

 

// Public auth routes
Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('register', [RegisteredUserController::class, 'store']);
    
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);
});

// Default auth routes (for regular users)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
    
          Route::resource('users', UserController::class);
// Gallery Management Routes
Route::resource('galleries', GalleryController::class)->except(['edit', 'update']);
 Route::resource('contact-messages', ContactMessageController::class)->except(['create', 'store']);
    Route::patch('/contact-messages/{id}/status', [ContactMessageController::class, 'updateStatus'])
        ->name('contact-messages.update-status');    
    Route::resource('course-registrations', CourseRegistrationController::class)->except(['create', 'store']);
    Route::patch('/course-registrations/{id}/status', [CourseRegistrationController::class, 'updateStatus'])
        ->name('course-registrations.update-status');
    Route::get('/course-registrations/export', [CourseRegistrationController::class, 'export'])
        ->name('course-registrations.export');
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});

// Admin routes with 'admin' prefix
Route::prefix('admin')->name('admin.')->group(function () {
    // Admin auth routes
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
        Route::post('login', [AuthenticatedSessionController::class, 'store']);
    });
        Route::resource('blogs', BlogController::class)->except(['show']);

     Route::resource('service-requests', ServiceRequestController::class)->only(['index', 'show', 'destroy']);
    Route::patch('service-requests/{serviceRequest}/status/{status}', [ServiceRequestController::class, 'updateStatus'])
        ->name('service-requests.updateStatus');
    // Admin protected routes
    Route::middleware('auth:admin')->group(function () {
         
        Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
        
        // Admin profile routes
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::put('/password', [AdminProfileController::class, 'updatePassword'])->name('password.update');
        Route::post('/profile/picture', [AdminProfileController::class, 'uploadPicture'])->name('profile.upload-picture');

    });
});

require __DIR__.'/auth.php';
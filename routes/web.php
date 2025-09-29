<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController;
use App\Livewire\Admin\Dashboard as AdminDashboard;
use App\Livewire\Admin\Page\Index as PageIndex;
use App\Livewire\Admin\Media\Index as MediaIndex;
use App\Models\Page;
use App\Livewire\Admin\Event\Index as EventIndex;
use App\Http\Controllers\EventController;
use App\Livewire\Admin\Event\Registrants as EventRegistrants;
use App\Http\Controllers\Admin\CertificateController;
use App\Livewire\Admin\Role\Index as RoleIndex;
use App\Http\Controllers\RegistrationController;
use App\Livewire\Admin\Checkin\CameraScanner;
use App\Livewire\Admin\Checkin\HandheldScanner;
use App\Livewire\Admin\User\Index as UserIndex;
use App\Livewire\Admin\Form\Index as FormIndex;
use App\Livewire\Public\InquiryFormShow;
use App\Models\Event;
use App\Models\Registration;
use App\Livewire\Admin\News\Index as NewsIndex;
use App\Livewire\Admin\News\Categories as NewsCategories;
use App\Http\Controllers\NewsController;
use App\Livewire\UserDashboard;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\OnlineCheckinController;
use App\Http\Controllers\FeedbackResultController;
use App\Livewire\Public\SubmissionsResult;
use App\Http\Controllers\InquiryFormController;
use Livewire\Volt\Volt;
use App\Livewire\Exhibitor\Dashboard as ExhibitorDashboard;
use App\Http\Controllers\ScanController;
use App\Livewire\Public\ExhibitorList;
use App\Livewire\Exhibitor\EditProfile;
use App\Livewire\Public\ExhibitorProfile;
use App\Livewire\ScannerPage;
use App\Livewire\Admin\Analytics\InterestReport;
use App\Livewire\TestCounter;






/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    $featuredEvents = Event::where('is_active', true)
        ->where('start_date', '>=', now())
        ->orderBy('start_date', 'asc')
        ->take(3) // Ambil 3 event terdekat
        ->get();
    return view('welcome', ['featuredEvents' => $featuredEvents]);
})->name('home');

Route::get('/dashboard', UserDashboard::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::get('/scanner', ScannerPage::class)
    ->middleware('auth')
    ->name('scanner.page');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::get('/events/{event:slug}/register/success/{registration:uuid}', function (Event $event, Registration $registration) {
    return view('event.registration-success', [
        'event' => $event,
        'registration' => $registration
    ]);
})->name('events.register.success');



require __DIR__ . '/auth.php';

Volt::route('/register/exhibitor', 'pages.auth.register-exhibitor')
    ->middleware('guest')
    ->name('register.exhibitor');

Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{event:slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/tickets/{registration:uuid}/qrcode', [RegistrationController::class, 'showQrCode'])->name('tickets.qrcode');
Route::get('/check-in/{registration:uuid}', [RegistrationController::class, 'scanCheckIn'])->name('checkin.scan');
Route::get('/forms/{form:slug}', InquiryFormShow::class)->name('forms.show');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{post:slug}', [NewsController::class, 'show'])->name('news.show');

// Rute untuk Check-in Online
Route::get('/online-checkin/{event:slug}', [OnlineCheckinController::class, 'show'])->name('online.checkin.show');
Route::post('/online-checkin/{event:slug}', [OnlineCheckinController::class, 'store'])->name('online.checkin.store');
Route::get('/online-checkin/success/{registration:uuid}', [OnlineCheckinController::class, 'success'])->name('online.checkin.success');


// Rute untuk menampilkan halaman pengisian feedback
Route::get('/feedback/{event:slug}/submit/{registration:uuid}', [\App\Http\Controllers\FeedbackController::class, 'show'])->name('feedback.show');
Route::post('/feedback/{event:slug}/submit/{registration:uuid}', [\App\Http\Controllers\FeedbackController::class, 'store'])->name('feedback.store');

// RUTE BARU: Untuk menampilkan hasil feedback secara publik
Route::get('/events/{event:slug}/feedback/results', [FeedbackResultController::class, 'show'])->name('feedback.results.show');

Route::get('/forms/{form:slug}/results', SubmissionsResult::class)->name('forms.results.show');
Route::get('/forms/{form:slug}/results/export', [InquiryFormController::class, 'exportSubmissions'])->name('forms.results.export');


// EXHIBITOR DASHBOARD ROUTE
Route::get('/exhibitor/dashboard', ExhibitorDashboard::class)
    ->middleware(['auth', 'role:Exhibitor']) // <-- INI PENTING!
    ->name('exhibitor.dashboard');

Route::get('/exhibitor/profile', EditProfile::class)
    ->middleware(['auth', 'role:Exhibitor'])
    ->name('exhibitor.profile');

Route::get('/exhibitors', ExhibitorList::class)->name('exhibitors.index');

Route::get('/exhibitors/{user:uuid}', ExhibitorProfile::class)->name('exhibitors.show');

// Route::get('/scan/link/{exhibitor_uuid}/{attendee_uuid}', [ScanController::class, 'linkExhibitorAndAttendee'])
//     ->name('scan.link');


Route::get('/connect/{uuid}', [ScanController::class, 'connect'])
    ->middleware('auth') // PENTING: Memastikan pengguna sudah login saat scan
    ->name('scan.connect');

// ==> LETAKKAN RUTE DINAMIS DI SINI HARUS TERAKHIR <==
Route::get('/{page:slug}', function (Page $page) {
    if ($page->status !== 'published') {
        abort(404);
    }
    return view('page.show', ['page' => $page]);
})->name('page.show');

// ADMIN ROUTES
Route::middleware(['auth', 'permission:manage pages'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', AdminDashboard::class)->name('dashboard');
    Route::get('/analytics/interest', InterestReport::class)->name('analytics.interest');
    Route::get('/pages', PageIndex::class)->name('pages.index');
    Route::get('/pages/create', [PageController::class, 'create'])->name('pages.create');
    Route::match(['get', 'post'], '/pages/{page}/builder', \App\Livewire\Admin\Page\PageBuilder::class)->name('pages.builder');
    Route::get('/events/{event}/email-templates', \App\Livewire\Admin\Event\EmailTemplateManager::class)->name('events.email-templates')->middleware('can:manage broadcasts');
    Route::get('/global-broadcast', \App\Livewire\Admin\Broadcast\GlobalManager::class)->name('global-broadcast')->middleware('can:send global broadcasts');
    Route::get('/media', MediaIndex::class)->name('media.index');
    Route::get('/events', EventIndex::class)->name('events.index');
    Route::get('/events/{event}/registrants', EventRegistrants::class)->name('events.registrants');
    Route::get('/registrations/{registration}/certificate', [CertificateController::class, 'download'])->name('certificate.download');
    Route::get('/roles', RoleIndex::class)->name('roles.index');
    Route::get('/check-in/{event}/camera', CameraScanner::class)->name('checkin.camera');
    Route::get('/check-in/{event}/handheld', HandheldScanner::class)->name('checkin.handheld');
    Route::get('/users', UserIndex::class)->name('users.index');
    Route::get('/forms', FormIndex::class)->name('forms.index');
    Route::get('/news', NewsIndex::class)->name('news.index');
    Route::get('/news-categories', NewsCategories::class)->name('news.categories');
    Route::get('/settings', \App\Livewire\Admin\Settings\Index::class)->name('settings.index')->middleware('can:manage application settings');
    Route::get('/section-templates', \App\Livewire\Admin\SectionTemplate\Index::class)
        ->name('section-templates.index')
        ->middleware('can:manage section templates');

    Route::get('/menus', \App\Livewire\Admin\Menu\Index::class)
        ->name('menus.index')
        ->middleware('can:manage menus');


    Route::get('/test-counter', TestCounter::class);

    Route::get('/feedback-forms', \App\Livewire\Admin\FeedbackForm\Index::class)
        ->name('feedback-forms.index')
        ->middleware('can:manage forms');
});

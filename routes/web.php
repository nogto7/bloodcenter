<?php

use App\Http\Controllers\Admin\AdminFeedbackController;
use App\Http\Controllers\Admin\AdminNewsController;
use App\Http\Controllers\Admin\AdminSliderController;
use App\Http\Controllers\Admin\AdminDonorController;
use App\Http\Controllers\Admin\AdminHomeController;
use App\Http\Controllers\Admin\AdminHomeQrController;
use App\Http\Controllers\Admin\AdminSeoController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin\AdminThanksgivingController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVideoController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\FaqController;
use App\Http\Controllers\Admin\FileManagerController;
use App\Http\Controllers\Admin\FolderController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\GroupItemController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DonorController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ThanksgivingController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Route::get('/deploy', function(){
//     return view('deploy');
// });

// Route::get('/who', function(){
//     return Auth::user();
// });

// Route::get('/phpinfo', function () {
//     phpinfo();
// });

// Үүд хуудас — бүх зочин эндээс дамжина
Route::get('/', [HomeController::class, 'gateway'])->name('gateway');
Route::get('/home', [HomeController::class, 'index'])->name('home');
Route::get('/donor', [DonorController::class, 'index'])->name('donor');

// Нүүр хуудасны шинэ загварын туршилт. Үндсэн сайтад нөлөөлөхгүй, индексжихгүй.
Route::get('/shine', function () {
    $news = \App\Models\News::listable()->latest()->take(4)->get();

    return view('shine', compact('news'));
});
Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/authenticate', [AuthenticatedSessionController::class, 'store'])->name('authenticate');

Route::get('/feedback', function () {
    return view('feedback.feedback');
})->name('feedback.feedback');

// Нийтэд нээлттэй маягт: нэг IP-ээс цагт 5 удаа
Route::post('/send-feedback', [FeedbackController::class, 'store'])
    ->middleware('throttle:5,60')
    ->name('feedback.send');

Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

Route::get('/news/{slug}', [NewsController::class, 'show'])->name('news.detail');
Route::post('/news/{slug}/unlock', [NewsController::class, 'unlock'])->name('news.unlock');
Route::get('/file/{id}', [PageController::class, 'fileShow'])->name('file.show');
// /department/{id} нь байхгүй departments.show view рүү заадаг тул 500 өгдөг
// байсан. Алба, тасгийн хуудас цэсний хаягаар (/department-4) ажилладаг,
// энэ рүү заасан холбоос сайтад байхгүй тул route-ыг хассан.

// Талархлын өдөр (дэлгэрэнгүй хуудас)
Route::get('/talarkhal', [ThanksgivingController::class, 'show'])->name('thanksgiving.show');
Route::get('/talarkhal/{year}', [ThanksgivingController::class, 'year'])
    ->whereNumber('year')
    ->name('thanksgiving.year');

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware(['auth', 'checkRole:admin'])
    ->as('admin.')
    ->group(function () {

    // Feedback
    Route::resource('feedback', AdminFeedbackController::class)->only(['index', 'destroy']);
    // Route::delete('feedback/{id}', [AdminFeedbackController::class, 'destroy'])->name('feedback.destroy');

    // Menus
    Route::resource('menus', MenuController::class)->except(['show']);

    // Department
    Route::resource('department', DepartmentController::class)->except(['show']);
    Route::post('department/upload', [DepartmentController::class, 'upload'])->name('department.upload');
    Route::get('department/{id}/json', [DepartmentController::class, 'json'])->name('department.json');

    // Employee
    Route::post('employee', [DepartmentController::class, 'employee'])->name('employee.store');
    Route::get('employee/{employee}/json', [DepartmentController::class, 'employeeJson']);
    Route::put('employee/{employee}', [DepartmentController::class, 'employeeUpdate'])->name('employee.update');
    Route::delete('employee/{employee}', [DepartmentController::class, 'employeeDestroy'])->name('employee.destroy');

    // Video
    Route::resource('video', AdminVideoController::class)->except(['show']);

    // FAQ
    Route::get('faq', [FaqController::class, 'index']);
    Route::post('faq', [FaqController::class, 'store']);
    Route::put('faq/{faq}', [FaqController::class, 'update']);
    Route::delete('faq/{faq}', [FaqController::class, 'destroy']);

    Route::get('faq/{faq}/json', [FaqController::class, 'show']);

    // Slider
    Route::resource('slider', AdminSliderController::class)->except(['show']);
    Route::post('slider/upload', [AdminSliderController::class, 'upload'])->name('slider.upload');

    // File Manager
    Route::resource('folders', FolderController::class)->only(['index', 'create', 'store']);
    Route::get('folders-search', [FolderController::class, 'search'])->name('folders.search');
    Route::delete('folders/{folder}', [FolderController::class, 'destroy'])->name('folders.destroy');
    
    // Жагсаалтын дараалал — бүх админы хуудсанд нэг зам
    Route::patch('order/{type}/{id}/{direction}', [OrderController::class, 'move'])
        ->name('order.move');

    // GET admin/files-г доорх FolderController@allFiles (JSON жагсаалт) эзэмшдэг.
    // Resource-д index/create/show үлдээвэл нэр нь дарагдаж, байхгүй
    // маршрут руу чиглүүлэх алдаа дахин үүснэ.
    Route::resource('files', FileManagerController::class)
    ->only(['store','update','destroy']);
    Route::patch('files/{file}/move', [FileManagerController::class, 'moveFile'])->name('files.move');
    // Route::patch('files/{file}/move', [FileManagerController::class, 'moveFile']);

    Route::get('folders/{folder}/files', [FolderController::class, 'files'])->name('folders.files');

    // Group
    Route::resource('groups', GroupController::class)->only(['index', 'store', 'update', 'destroy']);
    Route::get('groups/{group}/json', [GroupController::class, 'getGroup']);
    Route::get('files', [FolderController::class, 'allFiles']); // бүх файлын жагсаалт

    // Group Items
    Route::post('group-items', [GroupController::class, 'storeItem'])->name('group-items.store');
    Route::get('group-items/{groupItem}/json', [GroupController::class, 'getItem']);
    Route::put('group-items/{groupItem}', [GroupController::class, 'updateItem'])->name('group-items.update');
    Route::delete('group-items/{groupItem}', [GroupController::class, 'destroyItem'])->name('group-items.destroy');

    // sort
    Route::post('group-items/sort', [GroupController::class, 'sort'])->name('group-items.sort');

    Route::resource('users', AdminUserController::class)->except(['show']);

    // Site settings (Холбоо барих)
    Route::get('settings/contact', [SiteSettingController::class, 'edit'])->name('settings.contact');
    Route::post('settings/contact', [SiteSettingController::class, 'update'])->name('settings.contact.update');

    // Талархлын өдөр
    Route::get('seo', [AdminSeoController::class, 'index'])->name('seo.index');
    Route::post('seo', [AdminSeoController::class, 'update'])->name('seo.update');
    Route::get('home', [AdminHomeController::class, 'index'])->name('home.index');
    Route::post('home', [AdminHomeController::class, 'update'])->name('home.update');
    Route::resource('home-qr', AdminHomeQrController::class)
        ->only(['store', 'update', 'destroy'])
        ->parameters(['home-qr' => 'homeQr']);

    Route::get('donor', [AdminDonorController::class, 'index'])->name('donor.index');
    Route::post('donor', [AdminDonorController::class, 'update'])->name('donor.update');

    // Талархлын өдөр: жил бүрийн арга хэмжээ
    Route::get('thanksgiving', [AdminThanksgivingController::class, 'index'])->name('thanksgiving.index');
    Route::post('thanksgiving', [AdminThanksgivingController::class, 'store'])->name('thanksgiving.store');
    Route::post('thanksgiving/upload', [AdminThanksgivingController::class, 'upload'])->name('thanksgiving.upload');
    // Дэд мэдээллийн замууд {event}-ээс өмнө байрлана, эс бөгөөс
    // "items" гэсэн хэсгийг арга хэмжээний дугаар гэж уншина
    Route::get('thanksgiving/items/{item}/edit', [AdminThanksgivingController::class, 'editItem'])->name('thanksgiving.items.edit');
    Route::put('thanksgiving/items/{item}', [AdminThanksgivingController::class, 'updateItem'])->name('thanksgiving.items.update');
    Route::delete('thanksgiving/items/{item}', [AdminThanksgivingController::class, 'destroyItem'])->name('thanksgiving.items.destroy');
    Route::get('thanksgiving/{event}', [AdminThanksgivingController::class, 'edit'])->whereNumber('event')->name('thanksgiving.edit');
    Route::post('thanksgiving/{event}', [AdminThanksgivingController::class, 'update'])->whereNumber('event')->name('thanksgiving.update');
    Route::delete('thanksgiving/{event}', [AdminThanksgivingController::class, 'destroy'])->whereNumber('event')->name('thanksgiving.destroy');
    Route::post('thanksgiving/{event}/items', [AdminThanksgivingController::class, 'storeItem'])->whereNumber('event')->name('thanksgiving.items.store');

});

Route::prefix('admin')
    ->middleware(['auth', 'checkRole:admin,publisher,editor'])
    ->as('admin.')
    ->group(function () {

     // News
     Route::resource('news', AdminNewsController::class)->except(['show']);
     Route::post('news/upload', [AdminNewsController::class, 'upload'])->name('news.upload');
     Route::post('news/{news}/publish', [AdminNewsController::class, 'publish'])->name('news.publish');
     Route::post('news/{news}/submit', [AdminNewsController::class,'submit'])->name('news.submit');
});

// Route::prefix('admin')
//     ->middleware(['auth', 'checkRole:editor'])
//     ->as('admin.')
//     ->group(function () {

//      // News
//      Route::resource('news', AdminNewsController::class);
//      Route::post('news/upload', [AdminNewsController::class, 'upload'])->name('news.upload');
// });

/*
|--------------------------------------------------------------------------
| Fallback
|--------------------------------------------------------------------------
*/

// Нэвтрэх, нууц үг сэргээх зэрэг route нь {slug} catch-all-аас ӨМНӨ
// бүртгэгдэх ёстой: эсрэг тохиолдолд catch-all түрүүлж барьж 404 өгнө.
require __DIR__.'/auth.php';

Route::get('{slug}', [PageController::class, 'menu'])->name('page.menu');
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});

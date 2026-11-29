<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MyPostController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Công khai
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tim-kiem', [PostController::class, 'search'])->name('search');
Route::get('/tac-gia/{user}', [AuthorController::class, 'show'])->name('authors.show');

/*
|--------------------------------------------------------------------------
| Xác thực
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/dang-nhap', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/dang-nhap', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::get('/dang-ky', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/dang-ky', [AuthController::class, 'register'])->middleware('throttle:10,1');

    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
});
Route::post('/dang-xuat', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Thành viên (đã đăng nhập)
|--------------------------------------------------------------------------
| NOTE: các route tĩnh (/bai-viet/tao-moi...) phải đặt TRƯỚC /bai-viet/{post}
*/
Route::middleware('auth')->group(function () {
    Route::get('/viet-bai-moi', [PostController::class, 'create'])->name('posts.create');
    Route::post('/bai-viet/tai-anh-noi-dung', [PostController::class, 'uploadEditorImage'])->name('posts.uploadImage');
    Route::post('/bai-viet', [PostController::class, 'store'])->name('posts.store');
    Route::get('/bai-viet-cua-toi', [MyPostController::class, 'index'])->name('my.posts');

    Route::get('/bai-viet/{post}/chinh-sua', [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/bai-viet/{post}', [PostController::class, 'update'])->name('posts.update');
    Route::delete('/bai-viet/{post}', [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/bai-viet/{post}/gui-duyet', [PostController::class, 'submit'])->name('posts.submit');
    Route::post('/bai-viet/{post}/thich', [PostController::class, 'like'])->name('posts.like');
    Route::post('/bai-viet/{post}/luu', [PostController::class, 'bookmark'])->name('posts.bookmark');

    Route::post('/bai-viet/{post}/binh-luan', [CommentController::class, 'store'])->name('comments.store');
    Route::put('/binh-luan/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::post('/binh-luan/{comment}/bao-cao', [CommentController::class, 'report'])->name('comments.report');
    Route::delete('/binh-luan/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/tac-gia/{user}/theo-doi', [AuthorController::class, 'follow'])->name('authors.follow');

    Route::get('/ho-so', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/ho-so', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/ho-so/mat-khau', [ProfileController::class, 'updatePassword'])->name('profile.password');
});

Route::get('/bai-viet/{post}', [PostController::class, 'show'])->name('posts.show');

// Phục vụ tệp ảnh từ storage/app/public khi hosting không hỗ trợ symlink (storage:link)
Route::get('/storage/{path}', function (string $path) {
    $clean = str_replace(['..', '\\'], ['', '/'], ltrim($path, '/'));
    $fullPath = storage_path('app/public/'.$clean);
    if (! is_file($fullPath) && str_ends_with(strtolower($clean), '.avif')) {
        $jpgPath = storage_path('app/public/'.substr($clean, 0, -5).'.jpg');
        if (is_file($jpgPath)) {
            $fullPath = $jpgPath;
        }
    }
    abort_unless(is_file($fullPath), 404);

    $ext = strtolower(pathinfo($fullPath, PATHINFO_EXTENSION));
    $mime = match ($ext) {
        'jpg', 'jpeg', 'jfif' => 'image/jpeg',
        'png' => 'image/png',
        'gif' => 'image/gif',
        'webp' => 'image/webp',
        'avif' => 'image/avif',
        'svg' => 'image/svg+xml',
        default => 'application/octet-stream',
    };

    return response(file_get_contents($fullPath), 200, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=2592000',
    ]);
})->where('path', '.*');

/*
|--------------------------------------------------------------------------
| Quản trị
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('/duyet-bai', [Admin\ReviewController::class, 'index'])->name('review');
    Route::post('/duyet-bai/duyet-tat-ca', [Admin\ReviewController::class, 'approveAll'])->name('review.approveAll');
    Route::post('/duyet-bai/{post}/duyet', [Admin\ReviewController::class, 'approve'])->name('review.approve');
    Route::post('/duyet-bai/{post}/tu-choi', [Admin\ReviewController::class, 'reject'])->name('review.reject');

    Route::get('/bai-viet', [Admin\PostController::class, 'index'])->name('posts.index');
    Route::get('/bai-viet/them', [Admin\PostController::class, 'create'])->name('posts.create');
    Route::post('/bai-viet', [Admin\PostController::class, 'store'])->name('posts.store');
    Route::post('/bai-viet/hang-loat', [Admin\PostController::class, 'bulk'])->name('posts.bulk');
    Route::get('/bai-viet/{post}/sua', [Admin\PostController::class, 'edit'])->name('posts.edit');
    Route::put('/bai-viet/{post}', [Admin\PostController::class, 'update'])->name('posts.update');
    Route::delete('/bai-viet/{post}', [Admin\PostController::class, 'destroy'])->name('posts.destroy');

    Route::get('/nguoi-dung', [Admin\UserController::class, 'index'])->name('users.index');
    Route::post('/nguoi-dung', [Admin\UserController::class, 'store'])->name('users.store');
    Route::post('/nguoi-dung/{user}/khoa', [Admin\UserController::class, 'toggleStatus'])->name('users.toggle');
    Route::put('/nguoi-dung/{user}/vai-tro', [Admin\UserController::class, 'updateRole'])->name('users.role');
    Route::delete('/nguoi-dung/{user}', [Admin\UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/chuyen-muc', [Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/chuyen-muc', [Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/chuyen-muc/{category}', [Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/chuyen-muc/{category}', [Admin\CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/binh-luan', [Admin\CommentController::class, 'index'])->name('comments.index');
    Route::post('/binh-luan/{comment}/chap-nhan-an', [Admin\CommentController::class, 'acceptHide'])->name('comments.acceptHide');
    Route::post('/binh-luan/{comment}/tu-choi-bao-cao', [Admin\CommentController::class, 'dismiss'])->name('comments.dismiss');
    Route::post('/binh-luan/{comment}/an', [Admin\CommentController::class, 'toggle'])->name('comments.toggle');
    Route::delete('/binh-luan/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');
});

<?php

use App\Http\Controllers\Backend\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\frontend\ContactController as LienheController;
use App\Http\Controllers\frontend\HomeController as TrangchuController;
use App\Http\Controllers\frontend\PostController as BaiVietController;
use App\Http\Controllers\frontend\ProductController as SanphamController;
use App\Http\Controllers\Backend\BannerController;
use App\Http\Controllers\Backend\BrandController;
use App\Http\Controllers\Backend\CategoryController;
use App\Http\Controllers\Backend\ContactController as BackendContactController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\OrderController;
use App\Http\Controllers\Backend\PostController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\TopicController;
use App\Http\Controllers\Backend\UserController;
use App\Http\Controllers\frontend\CartController;
use App\Http\Controllers\frontend\ThanhVienController;
use App\Http\Controllers\frontend\CommentController;
use App\Http\Controllers\frontend\RatingController;
use App\Http\Controllers\Backend\CommentController as BackendCommentController;
use App\Http\Controllers\Backend\RatingController as BackendRatingController;
use App\Http\Controllers\PaymentController;
use App\View\Components\ChatWidget;

// Frontend Routes
Route::get('/', [TrangchuController::class, 'index'])->name('frontend.home');
Route::get('/san-pham', [SanphamController::class, 'index'])->name('frontend.product');
Route::get('san-pham/{slug}', [SanphamController::class, 'detail'])->name('frontend.product.detail');
Route::get('danh-muc/{slug}', [SanphamController::class, 'category'])->name('frontend.product.category');
Route::get('/lien-he', [LienheController::class, 'index'])->name('frontend.contact');
Route::get('/bai-viet', [BaiVietController::class, 'index'])->name('frontend.post');
Route::get('/tim-kiem', [TrangchuController::class, 'search'])->name('frontend.search');
Route::get('/bai-viet/{slug}', [BaiVietController::class, 'detail'])->name('frontend.post.detail');

// Payment Routes
Route::prefix('payment')->name('payment.')->group(function () {
    Route::post('/momo', [PaymentController::class, 'processMomoPayment'])->name('momo');
    Route::get('/momo/return', [PaymentController::class, 'momoReturn'])->name('momo.return');
    Route::post('/momo/notify', [PaymentController::class, 'momoNotify'])->name('momo.notify');
    Route::post('/vnpay', [PaymentController::class, 'processVnpayPayment'])->name('vnpay');
    Route::get('/vnpay/return', [PaymentController::class, 'vnpayReturn'])->name('vnpay.return');
    Route::post('/bank', [PaymentController::class, 'processBankPayment'])->name('bank');
    Route::get('/bank/info', [PaymentController::class, 'showBankInfo'])->name('bank.info');
});
// Cart Routes
Route::get('/addcart/{id}', [CartController::class, 'addcart'])->name('frontend.addcart');
Route::post('/updatecart', [CartController::class, 'updatecart'])->name('frontend.updatecart');
Route::get('/delcart/{id?}', [CartController::class, 'delcart'])->name('frontend.delcart');
Route::get('/gio-hang', [CartController::class, 'index'])->name('frontend.cart');
Route::post('/thanh-toan', [CartController::class, 'checkout'])->name('frontend.checkout');
Route::get('/cam-on', [CartController::class, 'thanks'])->name('frontend.thanks');

//chat
Route::post('/chat/send', [ChatWidget::class, 'send'])->name('chat.send');
Route::get('/chat/history', [ChatWidget::class, 'history'])->name('chat.history');
Route::get('/chat', function () {
    return view('chat');
});
// Auth Routes
Route::get('/dang-nhap', [ThanhVienController::class, 'login'])->name('frontend.login');
Route::post('/dang-nhap', [ThanhVienController::class, 'dologin'])->name('frontend.dologin');
Route::get('/dang-ky', [ThanhVienController::class, 'register'])->name('frontend.register');
Route::post('/dang-ky', [ThanhVienController::class, 'doregister'])->name('frontend.doRegister');
Route::post('/dang-xuat', [ThanhVienController::class, 'logout'])->name('frontend.logout');

// User Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/thong-tin', [ThanhVienController::class, 'profile'])->name('frontend.profile');
    Route::get('/profile/edit', [ThanhVienController::class, 'edit'])->name('frontend.profile.edit');
    Route::post('/profile/edit', [ThanhVienController::class, 'update'])->name('frontend.profile.update');
    Route::post('/profile/update-password', [ThanhVienController::class, 'updatePassword'])->name('frontend.profile.update-password');
    Route::get('/thong-tin-don-hang', [ThanhVienController::class, 'order'])->name('site.order');
    Route::get('/chi-tiet-don-hang/{id}', [ThanhVienController::class, 'orderdetail'])->name('site.orderdetail');
});

// Admin Auth Routes
Route::prefix('admin')->group(function () {
    Route::get('login', [AuthController::class, 'login'])->name('backend.login');
    Route::post('login', [AuthController::class, 'dologin'])->name('backend.dologin');
    Route::get('forgotpassword', [AuthController::class, 'doforgotpassword'])->name('admin.doforgotpassword');
    Route::post('forgotpassword', [AuthController::class, 'forgotpassword'])->name('admin.forgotpassword');
    Route::post('updatepassword', [AuthController::class, 'updatepassword'])->name('admin.updatepassword');
});

// Admin Routes
Route::prefix('admin')->middleware('login-admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('logout', [AuthController::class, 'logout'])->name('admin.logout');

    // Product Routes
    Route::prefix('product')->group(function () {
        Route::get('trash', [ProductController::class, 'trash'])->name('admin.product.trash');
        Route::get('status/{id}', [ProductController::class, 'status'])->name('admin.product.status');
        Route::get('restore/{id}', [ProductController::class, 'restore'])->name('admin.product.restore');
        Route::get('delete/{id}', [ProductController::class, 'delete'])->name('admin.product.delete');
    });
    Route::resource('product', ProductController::class)->names([
        'index' => 'admin.product.index',
        'create' => 'admin.product.create',
        'store' => 'admin.product.store',
        'show' => 'admin.product.show',
        'edit' => 'admin.product.edit',
        'update' => 'admin.product.update',
        'destroy' => 'admin.product.destroy'
    ]);

    // Banner Routes
    Route::prefix('banner')->group(function () {
        Route::get('trash', [BannerController::class, 'trash'])->name('admin.banner.trash');
        Route::get('status/{id}', [BannerController::class, 'status'])->name('admin.banner.status');
        Route::get('restore/{id}', [BannerController::class, 'restore'])->name('admin.banner.restore');
        Route::get('delete/{id}', [BannerController::class, 'delete'])->name('admin.banner.delete');
    });
    Route::resource('banner', BannerController::class)->names([
        'index' => 'admin.banner.index',
        'create' => 'admin.banner.create',
        'store' => 'admin.banner.store',
        'show' => 'admin.banner.show',
        'edit' => 'admin.banner.edit',
        'update' => 'admin.banner.update',
        'destroy' => 'admin.banner.destroy'
    ]);

    // Brand Routes
    Route::prefix('brand')->group(function () {
        Route::get('trash', [BrandController::class, 'trash'])->name('admin.brand.trash');
        Route::get('status/{id}', [BrandController::class, 'status'])->name('admin.brand.status');
        Route::get('restore/{id}', [BrandController::class, 'restore'])->name('admin.brand.restore');
        Route::get('delete/{id}', [BrandController::class, 'delete'])->name('admin.brand.delete');
    });
    Route::resource('brand', BrandController::class)->names([
        'index' => 'admin.brand.index',
        'create' => 'admin.brand.create',
        'store' => 'admin.brand.store',
        'show' => 'admin.brand.show',
        'edit' => 'admin.brand.edit',
        'update' => 'admin.brand.update',
        'destroy' => 'admin.brand.destroy'
    ]);

    // Category Routes
    Route::prefix('category')->group(function () {
        Route::get('trash', [CategoryController::class, 'trash'])->name('admin.category.trash');
        Route::get('status/{id}', [CategoryController::class, 'status'])->name('admin.category.status');
        Route::get('restore/{id}', [CategoryController::class, 'restore'])->name('admin.category.restore');
        Route::get('delete/{id}', [CategoryController::class, 'delete'])->name('admin.category.delete');
    });
    Route::resource('category', CategoryController::class)->names([
        'index' => 'admin.category.index',
        'create' => 'admin.category.create',
        'store' => 'admin.category.store',
        'show' => 'admin.category.show',
        'edit' => 'admin.category.edit',
        'update' => 'admin.category.update',
        'destroy' => 'admin.category.destroy'
    ]);

    // Contact Routes
    Route::prefix('contact')->group(function () {
        Route::get('trash', [BackendContactController::class, 'trash'])->name('admin.contact.trash');
        Route::get('status/{id}', [BackendContactController::class, 'status'])->name('admin.contact.status');
        Route::get('restore/{id}', [BackendContactController::class, 'restore'])->name('admin.contact.restore');
        Route::get('delete/{id}', [BackendContactController::class, 'delete'])->name('admin.contact.delete');
    });
    Route::resource('contact', BackendContactController::class)->names([
        'index' => 'admin.contact.index',
        'create' => 'admin.contact.create',
        'store' => 'admin.contact.store',
        'show' => 'admin.contact.show',
        'edit' => 'admin.contact.edit',
        'update' => 'admin.contact.update',
        'destroy' => 'admin.contact.destroy'
    ]);

    // Menu Routes
    Route::prefix('menu')->group(function () {
        Route::get('trash', [MenuController::class, 'trash'])->name('admin.menu.trash');
        Route::get('status/{id}', [MenuController::class, 'status'])->name('admin.menu.status');
        Route::get('restore/{id}', [MenuController::class, 'restore'])->name('admin.menu.restore');
        Route::get('delete/{id}', [MenuController::class, 'delete'])->name('admin.menu.delete');
    });
    Route::resource('menu', MenuController::class)->names([
        'index' => 'admin.menu.index',
        'create' => 'admin.menu.create',
        'store' => 'admin.menu.store',
        'show' => 'admin.menu.show',
        'edit' => 'admin.menu.edit',
        'update' => 'admin.menu.update',
        'destroy' => 'admin.menu.destroy'
    ]);

    // Order Routes
    Route::prefix('order')->group(function () {
        Route::get('trash', [OrderController::class, 'trash'])->name('admin.order.trash');
        Route::get('status/{id}', [OrderController::class, 'status'])->name('admin.order.status');
        Route::get('restore/{id}', [OrderController::class, 'restore'])->name('admin.order.restore');
        Route::get('delete/{id}', [OrderController::class, 'delete'])->name('admin.order.delete');
    });
    Route::resource('order', OrderController::class)->names([
        'index' => 'admin.order.index',
        'create' => 'admin.order.create',
        'store' => 'admin.order.store',
        'show' => 'admin.order.show',
        'edit' => 'admin.order.edit',
        'update' => 'admin.order.update',
        'destroy' => 'admin.order.destroy'
    ]);

    // Post Routes
    Route::prefix('post')->group(function () {
        Route::get('trash', [PostController::class, 'trash'])->name('admin.post.trash');
        Route::get('status/{id}', [PostController::class, 'status'])->name('admin.post.status');
        Route::get('restore/{id}', [PostController::class, 'restore'])->name('admin.post.restore');
        Route::get('delete/{id}', [PostController::class, 'delete'])->name('admin.post.delete');
    });
    Route::resource('post', PostController::class)->names([
        'index' => 'admin.post.index',
        'create' => 'admin.post.create',
        'store' => 'admin.post.store',
        'show' => 'admin.post.show',
        'edit' => 'admin.post.edit',
        'update' => 'admin.post.update',
        'destroy' => 'admin.post.destroy'
    ]);

    // Topic Routes
    Route::prefix('topic')->group(function () {
        Route::get('trash', [TopicController::class, 'trash'])->name('admin.topic.trash');
        Route::get('status/{id}', [TopicController::class, 'status'])->name('admin.topic.status');
        Route::get('restore/{id}', [TopicController::class, 'restore'])->name('admin.topic.restore');
        Route::get('delete/{id}', [TopicController::class, 'delete'])->name('admin.topic.delete');
    });
    Route::resource('topic', TopicController::class)->names([
        'index' => 'admin.topic.index',
        'create' => 'admin.topic.create',
        'store' => 'admin.topic.store',
        'show' => 'admin.topic.show',
        'edit' => 'admin.topic.edit',
        'update' => 'admin.topic.update',
        'destroy' => 'admin.topic.destroy'
    ]);

    // User Routes
    Route::prefix('user')->group(function () {
        Route::get('trash', [UserController::class, 'trash'])->name('admin.user.trash');
        Route::get('status/{id}', [UserController::class, 'status'])->name('admin.user.status');
        Route::get('restore/{id}', [UserController::class, 'restore'])->name('admin.user.restore');
        Route::get('delete/{id}', [UserController::class, 'delete'])->name('admin.user.delete');
    });
    Route::resource('user', UserController::class)->names([
        'index' => 'admin.user.index',
        'create' => 'admin.user.create',
        'store' => 'admin.user.store',
        'show' => 'admin.user.show',
        'edit' => 'admin.user.edit',
        'update' => 'admin.user.update',
        'destroy' => 'admin.user.destroy'
    ]);
});

// Comment & Rating Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::post('/products/{product}/rate', [RatingController::class, 'store'])->name('ratings.store');
    Route::put('/ratings/{rating}', [RatingController::class, 'update'])->name('ratings.update');
    Route::delete('/ratings/{rating}', [RatingController::class, 'destroy'])->name('ratings.destroy');
});

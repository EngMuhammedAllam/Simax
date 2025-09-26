<?php

use App\Http\Controllers\Admin\About\AboutController;
use App\Http\Controllers\Admin\About\TeamWorkController;
use App\Http\Controllers\Admin\auth\LoginController;
use App\Http\Controllers\Admin\Blog\BlogController;
use App\Http\Controllers\Admin\Blog\BlogDetailController;
use App\Http\Controllers\Admin\Dashboard\HomePageController;
use App\Http\Controllers\Admin\feedback\FeedBackController;
use App\Http\Controllers\Admin\gallary\GallaryController;
use App\Http\Controllers\Admin\MetaController;
use App\Http\Controllers\Admin\Product\ProductController;
use App\Http\Controllers\Admin\Serveices\ServiceController;
use App\Http\Controllers\Admin\Setting\ContactController;
use App\Http\Controllers\Admin\Work\WorkController;
use App\Http\Controllers\User\UserAboutController;
use App\Http\Controllers\User\UserBlogController;
use App\Http\Controllers\User\UserGalleryController;
use App\Http\Controllers\User\UserServiceController;
use App\Http\Controllers\WelcomeController;
use Illuminate\Support\Facades\Route;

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

Route::group(["middleware" => "auth"],function (){
    Route::get("/" , function (){
        return redirect()->route('dashboard');
    })->name('welcome');
});
//Route::get('/',[WelcomeController::class,'index'])->name('welcome');

//Route::get('/',[WelcomeController::class,'index'])->name('welcome');
Route::post('newRequest',[WelcomeController::class,'store'])->name('store_user_request');
Route::get('sitemap.xml',[HomePageController::class,'sitemapXml'])->name('sitemap_xml');
Route::get('sitemap',[WelcomeController::class,'sitemap'])->name('public_site_map');
// auth admin
Route::group(['prefix' => "admin","middleware" => "auth"],function (){
    Route::get('home',[HomePageController::class,'index'])->name('dashboard');

    Route::get('site-map',[HomePageController::class,'sitemap'])->name('sitemap');

    Route::post('map-update',[HomePageController::class,'sitemapUpdate'])->name('map_update');

    Route::group(['prefix' => 'meta'],function(){
        Route::get('/',[MetaController::class,'index'])->name('meta');
        Route::post('home-meta-store',[MetaController::class,'homeMeta'])->name('storeHomeMeta');
        Route::post('blog-meta-store',[MetaController::class,'blogMeta'])->name('storeBlogMeta');
        Route::post('service-meta-store',[MetaController::class,'serviceMeta'])->name('storeServiceMeta');
        Route::post('gallery-meta-store',[MetaController::class,'galleryMeta'])->name('storeGalleryMeta');
        Route::post('about-meta-store',[MetaController::class,'aboutMeta'])->name('storeAboutMeta');
        Route::post('contact-meta-store',[MetaController::class,'contactMeta'])->name('storeContactMeta');
        Route::get('show-meta/{id}',[MetaController::class,'show'])->name('showMeta');
        Route::post('update/{id}',[MetaController::class,'update'])->name('updateMeta');
        Route::delete('delete-meta/{id}',[MetaController::class,'destroy'])->name('metaDestroy');
    });

    Route::group(['prefix' => "home-cover"],function(){
        Route::get('edit',[HomePageController::class,'editCover'])->name('edit_cover');
        Route::post('update',[HomePageController::class,'update'])->name('update_cover');
    });

    Route::group(['prefix' =>'partner'],function (){
       Route::post('title',[HomePageController::class,'updateTitle'])->name('partnerTitle');
       Route::post('store-logo',[HomePageController::class,'storeLogo'])->name('storeLogo');
       Route::post('update-logo',[HomePageController::class,'updateLogo'])->name('updateLogo');
       Route::delete('delete-logo',[HomePageController::class,'deleteLogo'])->name('deleteLogo');
    });
        // blog
    Route::group(['prefix','Blog'],function (){
        Route::get('/',[BlogController::class,'index'])->name('all-blog');
        Route::get('add',[BlogController::class,'create'])->name('add-blog');
        Route::get('show/{id}',[BlogController::class,'show'])->name('show_details');
        Route::post('store',[BlogController::class,"store"])->name('store-blog');
        Route::get('edit/{id}',[BlogController::class,"edit"])->name('edit-blog');
        Route::post('update/{id}',[BlogController::class,"update"])->name('update-blog');
        Route::delete('delete',[BlogController::class,"destroy"])->name('delete-blog');
        Route::get('/blog-details/',[BlogDetailController::class,'index'])->name('blog_details');
        Route::get('/blog-detail-edit/',[BlogDetailController::class,'edit'])->name('blog_details_edit');
        Route::post('/blog-detail-update/{id}',[BlogDetailController::class,'update'])->name('blog_details_update');

    });

    // gallaries
    Route::group(['prefix' => "gallary"],function(){
        Route::get('/',[GallaryController::class,'index'])->name('all_gallary');
        Route::get('create',[GallaryController::class,'create'])->name('create_gallary');
        Route::post('store',[GallaryController::class,'store'])->name('store_gallary');
        Route::delete('delete',[GallaryController::class,'destroy'])->name('delete_gallary');
    });

    // service
    Route::group(['prefix'=>"service"],function (){
        Route::get('/',[ServiceController::class,'index'])->name('all_service');
        Route::get('add',[ServiceController::class,'create'])->name('add_service');
        Route::post('store',[ServiceController::class,'store'])->name('store_service');
        Route::get('edit/{id}',[ServiceController::class,'edit'])->name('edit_service');
        Route::post('update/{id}',[ServiceController::class,'update'])->name('update_service');
        Route::delete('delete',[ServiceController::class,'destroy'])->name('delete_service');
    });
    Route::group(['prefix' => "about"],function(){
        Route::get('/',[AboutController::class,'index'])->name('about');
        Route::get('edit/{id}',[AboutController::class,'edit'])->name('about_edit');
        Route::post('update',[AboutController::class,'update'])->name('about_update');
        Route::get('about-material',[AboutController::class,'createMaterail'])->name('about_create_materal');
        Route::post('about-store-material',[AboutController::class,'storeMaterail'])->name('about_store_materal');
        Route::get('edit-material/{id}',[AboutController::class,'editMaterial'])->name('material_edit');
        Route::post('update-material',[AboutController::class,'updateMaterial'])->name('material_update');
        Route::delete('material-delete',[AboutController::class,'deleteMaterial'])->name('material_delete');
    });

    Route::group(['prefix' => "teamwork"],function(){
        Route::get('/',[TeamWorkController::class,'create'])->name('add_teamwork');
        Route::post('store',[TeamWorkController::class,'store'])->name('store_teamwork');
        Route::get('edit/{id}',[TeamWorkController::class,'edit'])->name('edit_teamwork');
        Route::post('update',[TeamWorkController::class,'update'])->name('team_update');
        Route::delete('delete',[TeamWorkController::class,'delete'])->name('team_delete');
    });

    Route::group(['prefix' => 'Request'],function (){
        Route::get('/',[WorkController::class,'index'])->name('all_request');
        Route::delete('delete',[WorkController::class,'destroy'])->name('delete_request');
    });

    Route::group(['prefix'=>'feedback'],function(){
        Route::get('/',[FeedBackController::class,'index'])->name('admin_feedback');
        Route::post('update',[FeedBackController::class,'update'])->name('update_feedback');
        Route::post('updateComment',[FeedBackController::class,'UpdateComment'])->name('UpdateComment_feedback');
        Route::delete('delete',[FeedBackController::class,'delete'])->name('delete_feedback');
    });

    Route::group(['prefix' => 'contact'],function (){
        Route::get('/',[ContactController::class,'index'])->name('setting');
        Route::post('update',[ContactController::class,'update'])->name('update_setting');
    });
    Route::group(['prefix' => 'main-title'],function(){
        Route::post('update-service',[ContactController::class,'service_name'])->name('service_main_title');
        Route::post('update-feedback',[ContactController::class,'feedback_title'])->name('feedback_title');
        Route::post('update-material',[ContactController::class,'material_title'])->name('material_title');
        Route::post('update-team_work',[ContactController::class,'teamWork_title'])->name('teamwork_title');
        Route::post('update-gallery',[ContactController::class,'gallery_title'])->name('gallery_title');
        Route::post('update-contact',[ContactController::class,'contact_title'])->name('contact_title');
        Route::post('footer_description',[ContactController::class,'footerDescription'])->name('footer_desc');
        Route::post('footer_explore',[ContactController::class,'footerExplore'])->name('footer_explore');
        Route::post('blog-title',[ContactController::class,'blogTitle'])->name('blog_title');
        Route::post('category-title',[ContactController::class,'categoryTitle'])->name('category_title');
        Route::post('product-title',[ContactController::class,'productTitle'])->name('product_title');
        Route::post('footer_image',[ContactController::class,'footerImage'])->name('footer_image');
    });

    Route::get('profile',[LoginController::class,'profile'])->name('profile');
    Route::post('profile-update',[LoginController::class,'updateProfile'])->name('profile_update');
    Route::post('logout',[LoginController::class,'logout'])->name('logout');

});

// guest
Route::group(['prefix' => 'admin'],function (){
    Route::get('login',[LoginController::class,"index"]);
    Route::post('login',[LoginController::class,"login"])->name('login');
});

// user guest
Route::group(['prefix' => "blog"],function(){
    Route::get('/',[UserBlogController::class,'index'])->name('user_blog');
    Route::post('comment',[UserBlogController::class,'comment'])->name('blog_comment');
    Route::get('{id:slug_url}',[UserBlogController::class,'show'])->name('user_blog_show');
});


Route::group(['prefix' => 'About-us'],function(){
        Route::get('/',[UserAboutController::class,'index'])->name('user_about');
});

Route::group(['prefix' => "Contact-us"],function(){
    Route::get('/',[UserAboutController::class,'contact'])->name('user_contact_us');
    Route::post('contactUs',[UserAboutController::class,'ContactUs'])->name('store_user_contact');
});

Route::post('storeFeedBack',[WelcomeController::class,'StoreFeedBack'])->name('StoreFeedBack');

Route::group(['prefix'=> "All-Gallery"],function (){
    Route::get('/',[UserGalleryController::class,'index'])->name('UserGallery');
});

Route::group(['prefix'=> "All-categories"],function (){
    Route::get('/index',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'index'])->name('Category');
    Route::get('/create',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'create'])->name('add-category');
    Route::post('/store',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'store'])->name('Category_store');
    Route::get('/edit/{id}',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'edit'])->name('Category_edit');
    Route::post('/update/{id}',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'update'])->name('Category_update');
    Route::delete('/delete/{id}',[\App\Http\Controllers\Admin\Category\CatergoryController::class,'destroy'])->name('Category_delete');
});

Route::group(['prefix'=> "All-products"],function (){
    Route::resource('/products', ProductController::class);
});


//products

//Route::get('', [Ca::class, 'index'])->name('category');

Route::get('/{id:slug_url}',[UserServiceController::class,'show'])->name('user_service_show');




<?php

namespace App\Http\Controllers\Admin\Dashboard;

use App\Enums\metaPageEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Home\CoverRequest;
use App\Models\AboutAs;
use App\Models\Blog;
use App\Models\Catergory;
use App\Models\Comment;
use App\Models\FeedBack;
use App\Models\HomeCover;
use App\Models\Meta;
use App\Models\Partner;
use App\Models\Product;
use App\Models\Service;
use App\Models\Setting;
use App\Models\User;
use App\Models\Workrestamp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
class HomePageController extends Controller
{
    public function index(){
        $category = Catergory::count();
        $blogs  = Blog::count();
        $users = User::Count();
        $products = Product::Count();
        $land = HomeCover::first();
        $feedbacks = FeedBack::latest('id')->get();
        $title = Setting::first();
        return view('pages.Admin.dashboard',[
            "land" => $land,
            "category" =>  $category,
            "blogs" => $blogs,
            "users" => $users,
            "products" => $products,
            "feedbacks" => $feedbacks,
            'title' => $title,
        ]);
    }

    public function editCover(){
        $land = HomeCover::first();
        return view('pages.Admin.homeCover',compact('land'));
    }

    public function update(CoverRequest $request){
        try {
            $land = HomeCover::first();
            if($request->has('image')){
                // update image
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('/public/about', $filename);
                $land->update([
                    'image' =>  $filename
                ]);
            }
            $land->update([
                "first_title" => $request->title,
                "sm_text" => $request->sm_text,
                "mobile" => $request->mobile,
            ]);
            return redirect()->back()->with('info','Data Updated Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    // partner
    public function updateTitle(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);
        $partner = Partner::first();
        $partner->update(['title' => $request->title]);
        return redirect()->back()->with('info', 'title Updated Successfully');
    }
    public function storeLogo(Request $request){
        $validated = $request->validate([
            'file' => 'required|mimes:jpeg,png,jpg,svg,gif,webp|max:2048',
        ]);
        $image = $request->file('file');
        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('/public/about', $filename);
        Partner::create([
            'image' =>  $filename
        ]);
        return redirect()->back()->with('info', 'Logo Added Successfully');
    }

    public function updateLogo(Request $request){
        $validated = $request->validate([
            'file' => 'required|mimes:jpeg,png,jpg,svg,gif,webp|max:2048',
        ]);
        $partner = Partner::findOrFail($request->id);
        $image = $request->file('file');

        $filename = time() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('/public/about', $filename);
        $partner->update([
            'image' =>  $filename
        ]);
        return redirect()->back()->with('info', 'Logo Updated Successfully');
    }

    public function deleteLogo(Request $request){
        $partner = Partner::findOrFail($request->id);
        $partner->delete();
        return redirect()->back()->with('info','Logo Deleted Successfully');
    }

    // sitemap
    public function sitemap(){
        $metas = Meta::get();

        $file = asset('storage/services/file/sitemap.xml');
        $values =  Response::make(file_get_contents($file), 200, [
            'Content-Type' => 'application/xml',
        ]);
        return view('pages.Admin.sitemap',compact('values','metas'));

    }

    public function sitemapXml(){
        $file = asset('storage/services/file/sitemap.xml');
       return Response::make(file_get_contents($file), 200, [
            'Content-Type' => 'application/xml',
        ]);
    }
    public function sitemapUpdate(Request $request){
        $validated = $request->validate([
            'cron_time' => 'required|in:1,2,3,4',
        ]);
        $setting = Setting::firstOrFail();
        $setting->update(['cron_time' => $request->cron_time]);
        return redirect()->back();
    }


}

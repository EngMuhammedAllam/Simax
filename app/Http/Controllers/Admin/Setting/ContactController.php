<?php

namespace App\Http\Controllers\Admin\Setting;

use App\Enums\metaPageEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Service\MainSectionServicesRequest;
use App\Http\Requests\Admin\Setting\ContactRequest;
use App\Models\Meta;
use App\Models\Setting;
use http\Env\Response;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(){
        $contact = Setting::first();
//        $meta = Meta::wherePage(metaPageEnum::contact->value)->firstOrFail();
        $title = Setting::first();
        return view('pages.Admin.Setting.index',compact('contact','title'));
    }

    public function update(ContactRequest $request){
        try {
            $contact = Setting::first();
            $contact->update($request->validated());
            return redirect()->back()->with('info','Data Updated Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }

    public function service_name(MainSectionServicesRequest $request){
        $setting = Setting::first();
       /* if($request->hasFile('image')){
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('/public/services/image', $filename);
            $setting->update([
                'service_image' =>  $filename
            ]);
        }*/
        $setting->update([
            'service_title' => $request->main_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function feedback_title(Request $request){
        $setting = Setting::first();
        $setting->update([
            'feed_back_title' => $request->main_feed_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function material_title(Request $request){
        $setting = Setting::first();
        $setting->update([
            'material' => $request->main_material_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function teamWork_title(Request $request){
        $setting = Setting::first();
        $setting->update([
            'team_title' => $request->main_team_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function gallery_title(Request $request){
        $setting = Setting::first();
        $setting->update([
            'gallery_title' => $request->main_gallery_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function contact_title(Request $request){
        $setting = Setting::first();
        $setting->update([
            'contact_us_title' => $request->contact_us_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function footerDescription(Request $request){
        $setting = Setting::first();
        $setting->update([
            'footer_description' => $request->footer_description
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function footerExplore(Request $request){
        $setting = Setting::first();
        $setting->update([
            'footer_explore' => $request->footer_explore
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function blogTitle(Request $request){
        $setting = Setting::first();
        $setting->update([
            'blog_title' => $request->blog_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }
    public function categoryTitle(Request $request){
        $setting = Setting::first();
        $setting->update([
            'category_title' => $request->category_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }
    public function productTitle(Request $request){
        $setting = Setting::first();
        $setting->update([
            'product_title' => $request->product_title
        ]);
        return redirect()->back()->with('info','Data Updated Successfully');
    }

    public function footerImage(Request$request){
        $validated = $request->validate([
            'file' => 'required|mimes:jpeg,png,jpg,svg,gif,webp|max:2048',
        ]);
        $image = $request->file('file');
        $imageName = time() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('/public/services/image', $imageName);

        $image = Setting::first();
        $image->update([
            'footer_image' => $imageName
        ]);

        return redirect()->back()->with('info','Data Updated Successfully');

    }
}

<?php

namespace App\Http\Controllers;

use App\Enums\metaPageEnum;
use App\Http\Requests\FeedBackRequest;
use App\Http\Requests\UserRequest;
use App\Models\AboutAs;
use App\Models\FeedBack;
use App\Models\HomeCover;
use App\Models\Meta;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Workrestamp;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(){
        $about = AboutAs::first();
        $service = Service::first();
        $services = Service::get();
        $feedbacks = FeedBack::where('id','<>',1)->whereStatus(true)->latest('id')->take(5)->get();
        $feedlast = FeedBack::first();
        $land = HomeCover::first();
        $meta = Meta::wherePage(metaPageEnum::Home->value)->first();
        $title = Setting::first();
        return view('pages.User.index',[
            'land' => $land,
            'about' => $about,
            'service' => $service,
            'services' => $services,
            'feedlast' => $feedlast,
            'feedbacks' => $feedbacks,
            'meta' => $meta,
            'title' => $title
        ]);
    }

    public function store(UserRequest $request){
        try {

            Workrestamp::create($request->validated());
                return  redirect()->back()->with('info','we received Your request');
        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on data');
        }
    }

    public function StoreFeedBack(FeedBackRequest $request){
        try {
                FeedBack::create($request->validated());
                return redirect()->back()->with('info','Thanks For FeedBack');
        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on data');
        }
    }

    public function sitemap(){
        return view('pages.User.sitemap');
    }
}

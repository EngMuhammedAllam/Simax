@extends('pages.Admin.layouts.master')
@section('title')
    Site Map
@endsection
@section('page-header')
    {{--<div class="flex items-center justify-between space-x-2">
        <h2 class="text-base font-medium tracking-wide text-slate-800 line-clamp-1 dark:text-navy-100">
            Welcome To Blog page
        </h2>
    </div>--}}
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="flex flex-col items-center justify-between space-y-4 py-5 sm:flex-row sm:space-y-0 lg:py-6">
            <div class="flex items-center space-x-1">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                <h2 class="text-xl font-medium text-slate-700 line-clamp-1 dark:text-navy-50">
                    Restamping Site Map
                </h2>
            </div>
            @php
            $setting = \App\Models\Setting::first();
            @endphp
         {{--   <form method="POST" action="{{route('map_update')}}">
                @csrf
                <div class="flex justify-between items-center space-x-px gap-4">
                    <span> Sitemap.xml</span>
                    <select name="cron_time" required
                        class="form-select mt-1.5 w-full rounded-lg border border-slate-300 bg-white px-3 py-2 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:bg-navy-700 dark:hover:border-navy-400 dark:focus:border-accent">
                        <option value="{{\App\Enums\cronEnum::EveryMinute->value}}" @if($setting->cron_time ==\App\Enums\cronEnum::EveryMinute->value) selected @endif>EveryMinute</option>
                        <option value="{{\App\Enums\cronEnum::EveryHour->value}}" @if($setting->cron_time ==\App\Enums\cronEnum::EveryHour->value) selected @endif>Hourly</option>
                        <option  value="{{\App\Enums\cronEnum::daily->value}}" @if($setting->cron_time ==\App\Enums\cronEnum::daily->value) selected @endif>Daily</option>
                        <option  value="{{\App\Enums\cronEnum::weekly->value}}" @if($setting->cron_time ==\App\Enums\cronEnum::weekly->value) selected @endif>Weekly</option>
                    </select>
                    <button type="submit"
                            class="btn  bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90"                                >
                        Update
                    </button>
                </div>

                @error('cron_time')
                <span class="text-tiny+ text-error">{{$message}}</span>
                @enderror

            </form>--}}
            <div class="flex items-center space-x-1">
                <a href="{{route('sitemap_xml')}}" target="_blank"
                   class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                    Sitemap.xml
                </a>
            </div>
        </div>
        <div class="my-3 mx-4 h-px bg-slate-200 dark:bg-navy-500"></div>
        <div class="">
            <div class="grid grid-cols-3 gap-4 sm:grid-cols-3 pt-2 pl-4">
                <div class="mt-8">
                    <h2 class="text-xl font-medium text-slate-700 line-clamp-1 dark:text-navy-50">Main</h2>
                    @php
                        $home = \App\Models\Meta::wherePage(\App\Enums\metaPageEnum::Home->value)->first();
                        $about =  \App\Models\Meta::wherePage(\App\Enums\metaPageEnum::About->value)->first();
                        $gallery =  \App\Models\Meta::wherePage(\App\Enums\metaPageEnum::Gallery->value)->first();
                        $contact =  \App\Models\Meta::wherePage(\App\Enums\metaPageEnum::contact->value)->first();
                        $blogs = \App\Models\Meta::whereNotNull('blog_id')->get();
                        $services = \App\Models\Meta::whereNotNull('service_id')->get();
                    @endphp

                    <div class="p-3" style="color: #0a58ca">
                        <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                           href="{{route('welcome')}}">{{$home->title}}</a>
                        <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                           href="{{route('user_about')}}">{{$about->title}}</a>
                        <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                           href="{{route('UserGallery')}}">{{$gallery->title}}</a>
                        <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                           href="{{route('user_contact_us')}}">{{$contact->title}}</a>
                    </div>
                </div>

                <!-- Blogs Section -->
                <div class="mt-8">
                    <h2 class="text-xl font-medium text-slate-700 line-clamp-1 dark:text-navy-50">Blogs</h2>
                    <!-- Content for Blogs section -->
                    <div class="p-3" style="color: #0a58ca">
                        @foreach($blogs as $blog)
                            <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                               href="{{route('user_blog_show',$blog->blog->slug_url)}}">{{$blog->blog->title}}</a>
                        @endforeach
                    </div>
                </div>
                <!-- Services Section -->
                <div class="mt-8">
                    <h2 class="text-xl font-medium text-slate-700 line-clamp-1 dark:text-navy-50">Services</h2>
                    <!-- Content for Services section -->
                    <div class="p-3" style="color: #0a58ca">
                        @foreach($services as $service)
                            <a class="block p-3 text-blue-500 hover:underline cursor-pointer"
                               href="{{route('user_service_show',$service->service->slug_url)}}">{{$service->service->name}}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <!-- Home Section -->
        </div>
    </main>
@endsection

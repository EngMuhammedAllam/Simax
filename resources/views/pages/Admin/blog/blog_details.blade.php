@extends('pages.Admin.layouts.master')
@section('title')
        Blog Details
@endsection
@section('page-header')
@endsection
@section('content')

    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12 xl:col-span-12">
                <div class="flex justify-between py-3">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                        Blog details
                    </h3>
                </div>
                <div class="card col-span-12 lg:col-span-12 py-10">
                    <div class="rounded-l-lg bg-slate-150 pt-4 pb-1 dark:bg-navy-800">
                        <h2
                            class="px-4 text-base font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 sm:px-5 lg:text-lg">
                             banar Image :
                        </h2>
                        <div class=" mt-4  space-x-4 overflow-x-auto px-4 pb-4 sm:px-5">
                            <div class=" shrink-0 flex-col">
                                <img class="h-48 w-full rounded-2xl object-cover object-center"
                                     @if(!empty($blogDetil->image))
                                         src="{{ asset('storage/blog/'.$blogDetil->image) }}"
                                     @else
                                         src="{{ asset('assets/images/house-3.jpg') }}"
                                     @endif
                                <div class="card mx-2 -mt-8 grow rounded-2xl p-3.5">
                                    <div class="flex space-x-2 pt-2">
                                        <p class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                            @if(!empty($blogDetil->banar_title))
                                                banar title :  {{$blogDetil->banar_title}}
                                            @endif
                                        </p>

                                    </div>
                                    {{--</div>--}}

                                    <div class="flex items-end justify-end">
                                        <a href="{{route('blog_details_edit',$blogDetil->id)}}"
                                           class="btn h-7 w-7 rounded-full {{--bg-black/20--}} p-0 hover:bg-black/30 focus:bg-black/30">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

            </div>

        </div>
    </main>

@endsection

@extends('pages.Admin.layouts.master')
@section('title')
    Home Cover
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
                          d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <h2 class="text-xl font-medium text-slate-700 line-clamp-1 dark:text-navy-50">
                    Home Page
                </h2>
            </div>
        </div>

        <div class="card col-span-12 lg:col-span-12 py-10">
            <div class="rounded-l-lg bg-slate-150 pt-4 pb-1 dark:bg-navy-800">
                <h2
                    class="px-4 text-base font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 sm:px-5 lg:text-lg">
                    Home Cover
                </h2>
                <div class=" mt-4  space-x-4 overflow-x-auto px-4 pb-4 sm:px-5">
                    <div class="  shrink-0 flex-col">
                        <img class="h-48 w-full rounded-2xl object-cover object-center"
                             @if(!empty($land->image))
                                 src="{{ asset('storage/home/'.$land->image) }}"
                             @else
                                 src="{{ asset('assets/images/house-3.jpg') }}"
                             @endif
                             alt="{{$land->alt}}" />
                        <div class="card mx-2 -mt-8 grow rounded-2xl p-3.5">
                            <div class="flex space-x-2">
                                <p class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                    Image alt :    {{$land->alt}}
                                </p>
                            </div>
                            {{-- <div class="flex justify-center">--}}
                            <div class="flex space-x-2 pt-2">
                                @if(!empty($land->first_title))
                                    {{$land->first_title}}
                                @endif
                            </div>
                            <div class="mt-2">
                                <p class = "text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                    @if(!empty($land->sm_text))
                                        {{$land->sm_text}}
                                    @endif
                                </p>
                            </div>
                            <div class="mt-2"> mobile :
                                <p
                                   class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                    @if(!empty($land->mobile))
                                        {{$land->mobile}}
                                    @endif</p>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6 pt-5">
            <div class="col-span-12 lg:col-span-9">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="is-scrollbar-hidden overflow-x-auto">
                            <div class="border-b-2 border-slate-150 dark:border-navy-500">
                                <div class="tabs-list -mb-0.5 flex">
                                    <button
                                        class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-primary px-4 font-medium text-primary dark:border-accent dark:text-accent-light sm:px-5">
                                        <i class="fa-solid fa-layer-group text-base"></i>
                                        <span>Main Cover</span>
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <form method="POST" action="{{route('update_cover')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Title</span>
                                            <input name="title" value="{{$land->first_title}}"
                                                   class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Title"
                                                   type="text"/>
                                            @error('title')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Small Text</span>
                                            <input name="sm_text" value="{{$land->sm_text}}"
                                                   class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Write Small Text"
                                                   type="text"/>
                                            @error('sm_text')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>

                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Title</span>
                                            <input name="mobile" value="{{$land->mobile}}"
                                                   class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Write Your Mobile "
                                                   type="text"/>
                                            @error('mobile')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Image alt</span>
                                            <input name="alt" value="{{$land->alt}}"
                                                   class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Image Alt "
                                                   type="text"/>
                                            @error('alt')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>

                                    <label class="block sm:col-span-12 pt-3">
                                        <span>Current Image</span>
                                       <img  class="max-w-xs" @if(!empty($land->image))
                                                  src="{{ asset('storage/home/'.$land->image) }}"
                                              @else
                                                  src="{{ asset('assets/images/house-3.jpg') }}"
                                              @endif
                                              alt="image" />
                                    </label>
                                    <div class="flex justify-between pt-3">
                                        <label
                                            class="btn relative bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            <input
                                                tabindex="-1"
                                                type="file" name="image"
                                                class="pointer-events-none absolute inset-0 h-full w-full opacity-0"
                                            />
                                            <div class="flex items-center space-x-2">
                                                <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                                <span>Update Image</span>
                                            </div>
                                        </label>
                                        @error('image')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                        <div>
                                            <button class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90"
                                                    type="submit">
                                                save
                                            </button>
                                        </div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-span-12 lg:col-span-3">

                <div class="hidden  sm:col-span-4 sm:block">
                    <div class="sticky top-24 mt-3">
                        <ol class="steps is-vertical line-space">
                            <li class="step pb-8 before:bg-primary dark:before:bg-accent">
                                <div
                                    class="step-header rounded-full bg-primary text-white dark:bg-accent">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-slate-700 dark:text-navy-100">
                                    title
                                </h3>
                            </li>
                            <li class="step pb-8 before:bg-primary dark:before:bg-accent">
                                <div
                                    class="step-header rounded-full bg-primary text-white dark:bg-accent">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-slate-700 dark:text-navy-100">
                                    small Text
                                </h3>
                            </li>

                            <li class="step pb-8 before:bg-primary dark:before:bg-accent">
                                <div
                                    class="step-header rounded-full bg-primary text-white dark:bg-accent"
                                >
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        class="h-5 w-5"
                                        viewBox="0 0 20 20"
                                        fill="currentColor"
                                    >
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                <h3 class="ml-4 text-slate-700 dark:text-navy-100">
                                    Image
                                </h3>
                            </li>

                            <li
                                class="step pb-8 before:bg-slate-200 dark:before:bg-navy-500">
                                <div class="step-header rounded-full bg-slate-200 text-slate-800 dark:bg-navy-500 dark:text-white">
                                    4
                                </div>
                                <h3 class="ml-4 text-slate-700 dark:text-navy-100">Save</h3>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

        </div>
    </main>
@endsection
@section('js')

@endsection

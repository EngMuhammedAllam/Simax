@extends('pages.Admin.layouts.master')
@section('title')

        Blog Details Edit
@endsection
@section('page-header')
@endsection
@section('content')

    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12 xl:col-span-12">
                <div class="flex justify-between py-3">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                        Blog details Edit
                    </h3>
                </div>
                <form method="POST" action="{{route('blog_details_update',$blogDetil->id)}}" enctype="multipart/form-data">
                    @csrf
                <div class="card col-span-12 lg:col-span-12 py-10">
                    <div class="rounded-l-lg bg-slate-150 pt-4 pb-1 dark:bg-navy-800">
                        <h2
                            class="px-4 text-base font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 sm:px-5 lg:text-lg">
                        </h2>
                        <div class=" mt-4  space-x-4 overflow-x-auto px-4 pb-4 sm:px-5">
                            <div class=" shrink-0 flex-col">
                                <img class="h-48 w-full rounded-2xl object-cover object-center"
                                     @if(!empty($blogDetil->banar_image))
                                         src="{{ asset('storage/blog/'.$blogDetil->banar_image) }}"
                                     @else
                                         src="{{ asset('assets/images/house-3.jpg') }}"
                                     @endif
                                <div class="card mx-2 -mt-8 grow rounded-2xl p-3.5">
                                    <div class="flex space-x-2 pt-2">
                                        <p class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                        <div class="form-group">
                                            <label
                                                class="btn relative bg-success font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                @error('banar_image')
                                                <span class="text-tiny+ text-error">{{$message}}</span>
                                                @enderror
                                                <input  tabindex="-1"  type="file" name="banar_image" class="pointer-events-none absolute inset-0 h-full w-full opacity-0"  />
                                                <div class="flex items-center space-x-2">
                                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                                    <span>Update Image</span>
                                                </div>
                                            </label>
                                            @error('image')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </div>

                                        </p>

                                    </div>
                                    {{--</div>--}}
                                    <label class="block">
                                        <span>Banar Title</span>
                                        <span class="relative mt-1.5 flex">
                                                  <input name="banar_title" value="{{$blogDetil->banar_title}}")}}"
                                                         class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2  placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                         placeholder="Write New Redirection If You Want "
                                                         type="text"/>
                                            </span>
                                        @error('banar_title')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </label>
                                    <div class=" pt-4 flex justify-end ml-auto mr-3">
                                        <button class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            Save
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                </form>
            </div>

        </div>
    </main>

@endsection

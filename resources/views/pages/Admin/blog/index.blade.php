@extends('pages.Admin.layouts.master')
@section('title')
        Blog
@endsection
@section('page-header')
@endsection
@section('content')

    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12 xl:col-span-12">
                <div class="flex justify-between py-3">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                        Blogs
                    </h3>
                </div>
                <div class="flex justify-end py-3">
                    <a href="{{route('add-blog')}}"
                        class="btn rounded-full bg-primary mr-2 font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                        New Blog
                    </a>
{{--                    <a href="{{route('blog_details')}}"--}}
{{--                       class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">--}}
{{--                        Blog Details--}}
{{--                    </a>--}}
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:gap-6">
                    @foreach($blogs as $blog)
                        <div class="card lg:flex-row">
                        <img class="h-48 w-full shrink-0 rounded-t-lg bg-cover bg-center object-cover object-center lg:h-auto lg:w-48 lg:rounded-t-none lg:rounded-l-lg"
                             src="{{ asset('storage/blog/'.$blog->image) }}" alt="image" />
                        <div class="flex w-full grow flex-col px-4 py-3 sm:px-5">
                            <div class="flex items-center justify-end">
                                    <div x-data="{showModal{{$blog->id}}:false}">

                                        <button  @click="showModal{{$blog->id}} = true"
                                                 class="btn h-7 w-7 rounded-full {{--bg-black/20--}} p-0 hover:bg-black/30 focus:bg-black/30">
                                            <i class=" fa fa-trash-alt"></i>
                                        </button>
                                        {{-- model delete--}}
                                        <template x-teleport="#x-teleport-target">
                                            <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden px-4 py-6 sm:px-5"
                                                 x-show="showModal{{$blog->id}}"
                                                 role="dialog"
                                                 @keydown.window.escape="showModal{{$blog->id}} = false">
                                                <div
                                                    class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300"
                                                    @click="showModal{{$blog->id}} = false"
                                                    x-show="showModal{{$blog->id}}"
                                                    x-transition:enter="ease-out"
                                                    x-transition:enter-start="opacity-0"
                                                    x-transition:enter-end="opacity-100"
                                                    x-transition:leave="ease-in"
                                                    x-transition:leave-start="opacity-100"
                                                    x-transition:leave-end="opacity-0"
                                                ></div>

                                                <div class="relative max-w-md rounded-lg bg-white pt-10 pb-4 text-center transition-all duration-300 dark:bg-navy-700"
                                                     x-show="showModal{{$blog->id}}"
                                                     x-transition:enter="easy-out"
                                                     x-transition:enter-start="opacity-0 [transform:translate3d(0,1rem,0)]"
                                                     x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]"
                                                     x-transition:leave="easy-in"
                                                     x-transition:leave-start="opacity-100 [transform:translate3d(0,0,0)]"
                                                     x-transition:leave-end="opacity-0 [transform:translate3d(0,1rem,0)]">
                                                    <form method="POST" action="{{route('delete-blog')}}">
                                                        @csrf
                                                        @method('DELETE')
                                                        <input type="hidden" name="id" value="{{$blog->id}}">
                                                        <div class="avatar h-20 w-20">
                                                            <img
                                                                class="rounded-full"
                                                                src="{{ asset('storage/blog/'.$blog->image) }}"
                                                                alt="avatar"
                                                            />
                                                            {{-- <div
                                                                 class="absolute right-0 m-1 h-4 w-4 rounded-full border-2 border-white bg-primary dark:border-navy-700 dark:bg-accent"
                                                             ></div>--}}
                                                        </div>
                                                        <div class="mt-4 px-4 sm:px-12">
                                                            <h3 class="text-lg text-slate-800 dark:text-navy-50">
                                                                Are You Sure Delete Blog
                                                            </h3>
                                                            <p class="mt-1 text-slate-500 dark:text-navy-200">
                                                                {{$blog->title}}
                                                            </p>
                                                        </div>
                                                        <div class="my-4 mt-16 h-px bg-slate-200 dark:bg-navy-500"></div>

                                                        <div class="space-x-3">
                                                            {{-- <button @click="showModal{{$blog->id}} = false" class="btn min-w-[7rem] rounded-full border border-slate-300 font-medium text-slate-800 hover:bg-slate-150 focus:bg-slate-150 active:bg-slate-150/80 dark:border-navy-450 dark:text-navy-50 dark:hover:bg-navy-500 dark:focus:bg-navy-500 dark:active:bg-navy-500/90">
                                                                 Cancel
                                                             </button>--}}
                                                            <button @click="showModal{{$blog->id}} = true" type="submit"
                                                                    class="btn min-w-[7rem] rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                                Apply
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </template>
                                    </div>

                                    <div x-data="usePopper({ placement: 'bottom-end', offset: 4 })" @click.outside="if(isShowPopper) isShowPopper = false"
                                         class="inline-flex">


                                        <div >
                                            <a href="{{route('edit-blog',$blog->id)}}"
                                               class="btn h-7 w-7 rounded-full {{--bg-black/20--}} p-0 hover:bg-black/30 focus:bg-black/30">
                                                <i class="fa fa-edit"></i>
                                                {{-- <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-white"
                                                      fill="none" stroke-width="2" viewBox="0 0 24 24" stroke="currentColor">
                                                     <path stroke-linecap="round" stroke-linejoin="round"
                                                           d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                                 </svg>--}}
                                            </a>
                                        </div>
                                    </div>

                            </div>
                            <div>
                                <a href="#"
                                   class="text-lg font-medium text-slate-700 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                    {{$blog->title}}
                                </a>
                            </div>
                            <div class="mt-1 line-clamp-3" style="max-width: 412px ; max-height: 60px ; overflow:hidden;">
                                {!!$blog->content!!}
                            </div>
                            <div class="grow">
                                <div class="mt-2 flex items-center text-xs">
                                    <a href="#"
                                       class="flex items-center space-x-2 hover:text-slate-800 dark:hover:text-navy-100">
                                        <div class="avatar h-6 w-6">
                                            <img class="rounded-full " src="{{ asset('storage/blog/avatar.png') }}"
                                                 alt="avatar" />
                                        </div>
                                        <span class="line-clamp-1">{{$blog->user->name}}</span>
                                    </a>
                                    <div class="mx-3 my-1 w-px self-stretch bg-slate-200 dark:bg-navy-500"></div>
                                    <span class="shrink-0 text-slate-400 dark:text-navy-300">{{$blog->created_at->format('d - m - y')}}
                            </span>
                                </div>
                            </div>
                            <div class="mt-1 flex justify-end">
                                <a href="{{route('show_details',$blog->id)}}"
                                   class="btn px-2.5 py-1.5 font-medium text-primary hover:bg-primary/20 focus:bg-primary/20 active:bg-primary/25 dark:text-accent-light dark:hover:bg-accent-light/20 dark:focus:bg-accent-light/20 dark:active:bg-accent-light/25">
                                    READ ARTICLE
                                </a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

        </div>
    </main>

@endsection

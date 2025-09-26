@extends('pages.Admin.layouts.master')
@section('title')
    Blog Details
@endsection
@section('page-header')
    {{--<div class="flex items-center justify-between space-x-2">
        <h2 class="text-base font-medium tracking-wide text-slate-800 line-clamp-1 dark:text-navy-100">
            Welcome To Blog page
        </h2>
    </div>--}}
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)]">
        <div class="grid grid-cols-12 lg:gap-6">
            <div class="col-span-12 pt-6 lg:col-span-12 lg:pb-6">
                <div class="flex items-center justify-between py-5">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                        Blog Details
                    </h3>
                </div>
                <div class="card p-4 lg:p-6">
                    <!-- Author -->
                    <div>
                        <div class="flex items-center justify-content-start">
                            <div class="flex items-center space-x-3">
                                <div x-data="usePopper({
                                    offset: 12,
                                    placement: 'bottom',
                                    modifiers: [
                                        { name: 'preventOverflow', options: { padding: 10 } }
                                    ]
                                })" class="flex" @mouseleave="isShowPopper = false"
                                     @mouseenter="isShowPopper = true">
                                    <div x-ref="popperRef" class="avatar h-12 w-12">
                                        <img class="mask is-squircle" src="{{ asset('storage/teamwork/'.$blog->user->image) }}"
                                             alt="avatar" />
                                    </div>

                                    <div x-ref="popperRoot" class="popper-root" :class="isShowPopper && 'show'">
                                        <div class="popper-box">
                                            <div class="h-4 w-4" data-popper-arrow>
                                                <svg viewBox="0 0 16 9" xmlns="http://www.w3.org/2000/svg"
                                                     class="absolute h-4 w-4" fill="currentColor">
                                                    <path class="text-slate-150 dark:text-navy-600"
                                                          d="M1.5 8.357s-.48.624 2.754-4.779C5.583 1.35 6.796.01 8 0c1.204-.009 2.417 1.33 3.76 3.578 3.253 5.43 2.74 4.78 2.74 4.78h-13z" />
                                                    <path class="text-white dark:text-navy-700"
                                                          d="M0 9s1.796-.017 4.67-4.648C5.853 2.442 6.93 1.293 8 1.286c1.07-.008 2.147 1.14 3.343 3.066C14.233 9.006 15.999 9 15.999 9H0z" />
                                                </svg>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <a href="#"
                                       class="font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                        {{$blog->user->name}}
                                    </a>
                                    <div class="mt-1.5 flex items-center text-xs">
                                        <span class="line-clamp-1">{{$blog->created_at->format('Y-m-d')}}</span>
                                        <div class="mx-2 my-0.5 w-px self-stretch bg-white/20"></div>
                                      {{--  <p class="shrink-0">8 min red</p>--}}
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="mt-6 flex items-center space-x-3 sm:hidden">
                            <button
                                class="btn space-x-2 rounded-full border border-slate-300 px-4 text-xs+ font-medium text-slate-700 hover:bg-slate-150 focus:bg-slate-150 active:bg-slate-150/80 dark:border-navy-450 dark:text-navy-100 dark:hover:bg-navy-500 dark:focus:bg-navy-500 dark:active:bg-navy-500/90">
                                <svg xmlns="http://www.w3.org/2000/svg"
                                     class="h-4.5 w-4.5 text-slate-400 dark:text-navy-300" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z" />
                                </svg>

                                <span> Save</span>
                            </button>
                            <div class="flex">
                                <button
                                    class="btn h-8 w-8 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                                    <i class="fab fa-twitter text-base"></i>
                                </button>
                                <button
                                    class="btn h-8 w-8 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                                    <i class="fab fa-linkedin text-base"></i>
                                </button>
                                <button
                                    class="btn h-8 w-8 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                                    <i class="fab fa-instagram text-base"></i>
                                </button>
                                <button
                                    class="btn h-8 w-8 rounded-full p-0 hover:bg-slate-300/20 focus:bg-slate-300/20 active:bg-slate-300/25 dark:hover:bg-navy-300/20 dark:focus:bg-navy-300/20 dark:active:bg-navy-300/25">
                                    <i class="fab fa-facebook text-base"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Blog Post -->
                    <div class="mt-6 font-inter text-base text-slate-600 dark:text-navy-200">
                        <h1 class="text-xl font-medium text-slate-900 dark:text-navy-50 lg:text-2xl">
                           {{$blog->title}}
                        </h1>
                        <img class="mt-5 h-80 w-full rounded-lg object-cover object-center"
                             src="{{ asset('storage/blog/'.$blog->image) }}" alt="image" />
                        <br />
                        <p>
                         {!! $blog->content !!}
                        </p>
                        <br />
                    </div>

                    <div class="mt-6 font-inter text-base text-slate-600 dark:text-navy-200">
                        <h1 class="text-xl font-medium text-slate-900 dark:text-navy-50 lg:text-2xl">
                            Comments
                        </h1>
                        <div class="grid grid-cols-1 gap-4 sm:gap-5 lg:gap-6">
                            <div>
                                <div class="card mt-3">
                                    <div
                                        class="is-scrollbar-hidden min-w-full overflow-x-auto"
                                        x-data="pages.tables.initExample1"
                                    >
                                        <table class="is-hoverable w-full text-left">
                                            <thead>
                                            <tr>
                                                <th
                                                    class="whitespace-nowrap rounded-tl-lg bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                                >
                                                    #
                                                </th>
                                                <th
                                                    class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                                >
                                                    Date
                                                </th>

                                                <th
                                                    class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                                >
                                                    Comments
                                                </th>


                                                <th
                                                    class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                                >
                                                    Action
                                                </th>

                                            </tr>
                                            </thead>
                                            <tbody>

                                            @foreach($comments as $comment )
                                                <tr
                                                    class="border-y border-transparent border-b-slate-200 dark:border-b-navy-500">
                                                    <td
                                                        class="whitespace-nowrap px-4 py-3 sm:px-5"
                                                    >
                                                        {{$loop->iteration}}
                                                    </td>
                                                    <td class="whitespace-nowrap px-4 py-3 sm:px-5">

                                                        {{$comment->created_at->format('Y-m-d')}}
                                                    </td>
                                                    <td
                                                        class="whitespace-wrap px-4 py-3 sm:px-5 ">
                                                        {{$comment->message}}
                                                    </td>
                                                    <td class="whitespace-nowrap px-4 py-3 flex justify-between">
                                                        <div x-data="{showModal{{$comment->id}}:false}">
                                                            <button  @click="showModal{{$comment->id}} = true"
                                                                     class="btn h-7 w-7 rounded-full bg-black/20 p-0 hover:bg-black/30 focus:bg-black/30">
                                                                <i class=" fa fa-trash-alt"></i>
                                                            </button>
                                                            <template x-teleport="#x-teleport-target">
                                                                <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden px-4 py-6 sm:px-5"
                                                                     x-show="showModal{{$comment->id}}"
                                                                     role="dialog"
                                                                     @keydown.window.escape="showModal{{$comment->id}} = false">
                                                                    <div
                                                                        class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300"
                                                                        @click="showModal{{$comment->id}} = false"
                                                                        x-show="showModal{{$comment->id}}"
                                                                        x-transition:enter="ease-out"
                                                                        x-transition:enter-start="opacity-0"
                                                                        x-transition:enter-end="opacity-100"
                                                                        x-transition:leave="ease-in"
                                                                        x-transition:leave-start="opacity-100"
                                                                        x-transition:leave-end="opacity-0"
                                                                    ></div>

                                                                    <div class="relative max-w-md rounded-lg bg-white pt-10 pb-4 text-center transition-all duration-300 dark:bg-navy-700"
                                                                         x-show="showModal{{$comment->id}}"
                                                                         x-transition:enter="easy-out"
                                                                         x-transition:enter-start="opacity-0 [transform:translate3d(0,1rem,0)]"
                                                                         x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]"
                                                                         x-transition:leave="easy-in"
                                                                         x-transition:leave-start="opacity-100 [transform:translate3d(0,0,0)]"
                                                                         x-transition:leave-end="opacity-0 [transform:translate3d(0,1rem,0)]">
                                                                        <form method="POST" action="{{route('delete_feedback')}}">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <input type="hidden" name="id" value="{{$comment->id}}">
                                                                            <div class="mt-4 px-4 sm:px-12">
                                                                                <h3 class="text-lg text-slate-800 dark:text-navy-50">
                                                                                </h3>
                                                                                <p class="mt-1 text-slate-500 dark:text-navy-200">
                                                                                    Are You Sure Delete Comment
                                                                                </p>
                                                                            </div>
                                                                            <div class="my-4 mt-16 h-px bg-slate-200 dark:bg-navy-500"></div>

                                                                            <div class="space-x-3">

                                                                                <button @click="showModal{{$comment->id}} = true" type="submit"
                                                                                        class="btn min-w-[7rem] rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                                                    Apply
                                                                                </button>
                                                                            </div>
                                                                        </form>
                                                                    </div>
                                                                </div>
                                                            </template>
                                                        </div>
                                                        @if($comment->status == false)
                                                            <div x-data="{showModal{{$comment->id}}:false}">
                                                                <button  @click="showModal{{$comment->id}} = true"
                                                                         class="badge rounded-full border border-warning text-warning">
                                                                    Pending
                                                                </button>

                                                                <template x-teleport="#x-teleport-target">
                                                                    <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden px-4 py-6 sm:px-5"
                                                                         x-show="showModal{{$comment->id}}"
                                                                         role="dialog"
                                                                         @keydown.window.escape="showModal{{$comment->id}} = false">
                                                                        <div
                                                                            class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300"
                                                                            @click="showModal{{$comment->id}} = false"
                                                                            x-show="showModal{{$comment->id}}"
                                                                            x-transition:enter="ease-out"
                                                                            x-transition:enter-start="opacity-0"
                                                                            x-transition:enter-end="opacity-100"
                                                                            x-transition:leave="ease-in"
                                                                            x-transition:leave-start="opacity-100"
                                                                            x-transition:leave-end="opacity-0"
                                                                        ></div>

                                                                        <div class="relative max-w-md rounded-lg bg-white pt-10 pb-4 text-center transition-all duration-300 dark:bg-navy-700"
                                                                             x-show="showModal{{$comment->id}}"
                                                                             x-transition:enter="easy-out"
                                                                             x-transition:enter-start="opacity-0 [transform:translate3d(0,1rem,0)]"
                                                                             x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]"
                                                                             x-transition:leave="easy-in"
                                                                             x-transition:leave-start="opacity-100 [transform:translate3d(0,0,0)]"
                                                                             x-transition:leave-end="opacity-0 [transform:translate3d(0,1rem,0)]">
                                                                            <form method="POST" action="{{route('UpdateComment_feedback')}}">
                                                                                @csrf
                                                                                <input type="hidden" name="id" value="{{$comment->id}}">
                                                                                <div class="mt-4 px-4 sm:px-12">
                                                                                    <h3 class="text-lg text-slate-800 dark:text-navy-50">
                                                                                        Accept Comment
                                                                                    </h3>
                                                                                    <p class="mt-1 text-slate-500 dark:text-navy-200">

                                                                                    </p>
                                                                                </div>
                                                                                <div class="my-4 mt-16 h-px bg-slate-200 dark:bg-navy-500"></div>

                                                                                <div class="space-x-3">
                                                                                    <button @click="showModal{{$comment->id}} = true" type="submit"
                                                                                            class="btn min-w-[7rem] rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                                                        Apply
                                                                                    </button>
                                                                                </div>
                                                                            </form>
                                                                        </div>
                                                                    </div>
                                                                </template>
                                                            </div>
                                                        @else
                                                            <button class="badge rounded-full border border-info text-info"> Accepted </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
                {{-- recent blogs--}}
                <div class="mt-5">
                    <div class="flex items-center justify-between">
                        <p class="text-lg font-medium text-slate-800 dark:text-navy-100">
                            Recent Articles
                        </p>
                        <a href="{{route('all-blog')}}"
                           class="border-b border-dotted border-current pb-0.5 text-xs+ font-medium text-primary outline-none transition-colors duration-300 hover:text-primary/70 focus:text-primary/70 dark:text-accent-light dark:hover:text-accent-light/70 dark:focus:text-accent-light/70">View
                            All</a>
                    </div>
                    <div class="mt-3 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5 lg:grid-cols-1 lg:gap-6">
                        @foreach($blogs as $lastBlog)
                        <div class="card lg:flex-row">
                            <img class="h-48 w-full shrink-0 rounded-t-lg bg-cover bg-center object-cover object-center lg:h-auto lg:w-48 lg:rounded-t-none lg:rounded-l-lg"
                                 src="{{ asset('storage/blog/'.$lastBlog->image) }}" alt="image" />
                            <div class="flex w-full grow flex-col px-4 py-3 sm:px-5">
                                <div>
                                    <a href="#"
                                       class="text-lg font-medium text-slate-700 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                        {{$lastBlog->title}}</a>
                                </div>
                                <div class="mt-1 line-clamp-3" style="max-width: 1080px ; max-height: 60px ; overflow:hidden;">
                                    {!! $lastBlog->content !!}
                                </div>
                                <div class="grow">
                                    <div class="mt-2 flex items-center text-xs">
                                        <a href="#"
                                           class="flex items-center space-x-2 hover:text-slate-800 dark:hover:text-navy-100">
                                            <div class="avatar h-6 w-6">
                                                <img class="rounded-full" src="{{ asset('assets/admin/images/200x200.png') }}"
                                                     alt="avatar" />
                                            </div>
                                            <span class="line-clamp-1">{{$lastBlog->user->name}}</span>
                                        </a>
                                        <div class="mx-3 my-1 w-px self-stretch bg-slate-200 dark:bg-navy-500"></div>
                                        <span class="shrink-0 text-slate-400 dark:text-navy-300">{{$lastBlog->created_at->format('Y-m-d')}}
                                        </span>
                                    </div>
                                </div>
                                <div class="mt-1 flex justify-end">
                                    <a href="{{route('show_details',$lastBlog->id)}}"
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
        </div>
    </main>
@endsection
@section('js')

@endsection

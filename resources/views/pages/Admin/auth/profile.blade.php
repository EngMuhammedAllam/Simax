@extends('pages.Admin.layouts.master')
@section('title')
    Profile
@endsection

@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="flex items-center space-x-4 py-5 lg:py-6">
            <h2 class="text-xl font-medium text-slate-800 dark:text-navy-50 lg:text-2xl">
                Profile
            </h2>
            <div class="hidden h-full py-1 sm:flex">
                <div class="h-full w-px bg-slate-300 dark:bg-navy-600"></div>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">

            <div class="col-span-12 lg:col-span-10">
                <div class="card">
                    <div
                        class="flex flex-col items-center space-y-4 border-b border-slate-200 p-4 dark:border-navy-500 sm:flex-row sm:justify-between sm:space-y-0 sm:px-5">
                        <h2 class="text-lg font-medium tracking-wide text-slate-700 dark:text-navy-100">
                            Account Setting
                        </h2>
                    </div>

                    <div class="p-4 sm:p-5">
                        <div class="flex flex-col ">
                            <span class="text-base font-medium text-slate-600 dark:text-navy-100">Current image</span>
                            <div class="avatar mt-1.5 h-20 w-20">
                                <img class="mask is-squircle" src="{{asset('storage/teamwork/'.auth()->user()->image)}}" alt="avatar" />
                            </div>
                        </div>
                        <form method="POST" action="{{route('profile_update')}}" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="id" value="{{auth()->user()->id}}">
                            <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <label class="block">
                                    <span> name </span>
                                    <span class="relative mt-1.5 flex">
                                        <input name="name" value="{{auth()->user()->name}}"
                                               class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                               placeholder="Enter name" type="text" />
                                        <span
                                            class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                            <i class="fa-regular fa-user text-base"></i>
                                        </span>
                                    </span>
                                </label>
                                @error('name')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <label class="block">
                                    <span>Email Address </span>
                                    <span class="relative mt-1.5 flex">
                                    <input name="email" value="{{auth()->user()->email}}"
                                           class="form-input peer w-full rounded-full border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                           placeholder="Enter email address" type="email" />
                                    <span
                                        class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                        <i class="fa-regular fa-envelope text-base"></i>
                                    </span>
                                </span>
                                </label>
                                @error('email')
                                 <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <label class="block">
                                    <input name="password"
                                        class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pr-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        placeholder="New Password"
                                        type="password"/>
                                    <div class="pointer-events-none absolute right-0 flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">

                                    </div>
                                </label>
                                @error('password')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <label class="block">
                                    <input name="password_confirmation"
                                        class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pr-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        placeholder="confirm Password"
                                        type="password"/>
                                    <div
                                        class="pointer-events-none absolute right-0 flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">

                                    </div>
                                </label>
                                @error('password_confirmation')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <label class="block">
                                    <span>Facebook Url</span>
                                    <div class="relative mt-1.5 flex">
                                        <input name="facebook_url" value="{{auth()->user()->facebook_link}}"
                                               class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                               placeholder="facebook_url"
                                               type="text"/>
                                        <span class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                                         <i class="fa-solid fa-flag"></i>
                                                </span>
                                        @error('facebook_url')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                </label>
                                @error('password_confirmation')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <label class="block">
                                    <span>Twitter link</span>
                                    <div class="relative mt-1.5 flex">
                                        <input name="twitter_link" value="{{auth()->user()->twitter_link}}"
                                               class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                               placeholder="Twitter Link"
                                               type="text"/>
                                        <span class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                                   <i class="fa-regular fa-building text-base"></i>
                                                 </span>
                                        @error('twitter_link')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                </label>
                                <label class="block">
                                    <span>Whatsapp Link</span>
                                    <div class="relative mt-1.5 flex">
                                        <input name="whatsapp_link" value="{{auth()->user()->whatsapp_link}}"
                                               class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                               placeholder="Service Title"
                                               type="text"/>
                                        <span class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                                         <i class="fa-solid fa-flag"></i>
                                                </span>
                                        @error('whatsapp_link')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                </label>
                                <label class="block">
                                    <span>Pinterest link</span>
                                    <div class="relative mt-1.5 flex">
                                        <input name="Pinterest_link" value="{{auth()->user()->pinterest_link}}"
                                               class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 pl-9 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                               placeholder="Pinterest_link"
                                               type="text"/>
                                        <span class="pointer-events-none absolute flex h-full w-10 items-center justify-center text-slate-400 peer-focus:text-primary dark:text-navy-300 dark:peer-focus:text-accent">
                                                   <i class="fa-regular fa-building text-base"></i>
                                                 </span>
                                        @error('Pinterest_link')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                </label>
                            </div>
                            <div class="my-7 h-px bg-slate-200 dark:bg-navy-500"></div>
                            <div class="flex justify-between">
                                <label
                                    class="btn relative bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                    <input
                                        tabindex="-1"
                                        type="file" name="image"
                                        class="pointer-events-none absolute inset-0 h-full w-full opacity-0"
                                    />
                                    <div class="flex items-center space-x-2">
                                        <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                        <span>Upload Image</span>
                                    </div>
                                </label>
                                @error('image')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                                <button type="submit"
                                    class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                    Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('js')

@endsection

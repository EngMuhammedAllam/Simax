@extends('pages.Admin.layouts.master')
@section('title')
    Blog
@endsection
@push('css')
    <!-- include libraries(jQuery, bootstrap) -->

@endpush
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
                    New Blog
                </h2>
            </div>

        </div>
        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="is-scrollbar-hidden overflow-x-auto">
                            <div class="border-b-2 border-slate-150 dark:border-navy-500">
                                <div class="tabs-list -mb-0.5 flex">
                                    <button
                                        class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-primary px-4 font-medium text-primary dark:border-accent dark:text-accent-light sm:px-5">
                                        <i class="fa-solid fa-layer-group text-base"></i>
                                        <span>Blog Information </span>
                                    </button>

                                </div>
                            </div>
                        </div>
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <form method="POST" action="{{route('store-blog')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class=" pt-2">
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Blog Title</span>
                                            <input name="title" value="{{old('title')}}"
                                                   class="form-input mt-1.5 w-100 rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Enter Blog title" type="text" />
                                            @error('title')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>
                                    <label class="block pt-4">
                                        <span class="font-medium text-slate-600 dark:text-navy-100">Content</span>
                                    </label>
                                    <div x-data="{ quillText: '{{old('blog_content')}}' }">
                                        <div class="mt-1.5 w-full">
                                            <div class="h-48 ql-container" x-init="
                                                $el._x_quill = new Quill($el, {
                                                    modules: {
                                                      toolbar: [
                                                                ['bold', 'italic', 'underline', 'strike'],
                                                                ['blockquote', 'code-block'],
                                                                [{ header: 1 }, { header: 2 }],
                                                                [{ list: 'ordered' }, { list: 'bullet' }],
                                                                [{ script: 'sub' }, { script: 'super' }],
                                                                [{ indent: '-1' }, { indent: '+1' }],
                                                                [{ direction: 'rtl' }],
                                                                [{ size: ['small', false, 'large', 'huge'] }],
                                                                [{ header: [1, 2, 3, 4, 5, 6, false] }],
                                                                [{ color: [] }, { background: [] }],
                                                                [{ font: [] }],
                                                                [{ align: [] }],
                                                                ['link'], // link button
                                                            ],
                                                        },
                                                        placeholder: 'Enter your content...',
                                                        theme: 'snow',
                                                    });

                                                     $el._x_quill.root.innerHTML = quillText;

                                                    $el._x_quill.on('text-change', function() {
                                                        quillText = $el._x_quill.root.innerHTML;

                                                    });
                                                ">
                                            </div>
                                        </div>
                                        <textarea x-model="quillText"  name="blog_content" style="display: none;"></textarea>
                                    </div>
                                    @error('blog_content')
                                     <span class="text-tiny+ text-error">{{$message}}</span>
                                    @enderror

                                            <div class="form-group mt-4 ml-3">
                                                <h1 class="m-3 font-bold" >Blog Image </h1>
                                                <div class="flex justify-between">
                                                    <!-- First Item -->
                                                    <div class="w-1/2 pr-2">
                                                        <label class="btn relative bg-success font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                            <input tabindex="-1" type="file" name="image" class="pointer-events-none absolute inset-0 h-full w-full opacity-0" />
                                                            <div class="flex items-center space-x-2">
                                                                <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                                                <span>Upload Image</span>
                                                            </div>
                                                        </label>
                                                        @error('image')
                                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                                        @enderror
                                                    </div>

                                                    <!-- Second Item -->
                                                    <div class="w-1/2 pl-2">
                                                        <label class="block">
                                                            <span class="font-medium text-slate-600 dark:text-navy-100">Image Description</span>
                                                            <input name="alt_image" value=""  class="form-input mt-1.5 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent" placeholder="Enter Second alt" type="text" />
                                                            @error('alt_image')
                                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                                            @enderror
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                    {{-- meta information --}}
                                    <div class="tabs-list -mb-0.5 flex pt-3">
                                        <button
                                            class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-primary px-4 font-medium text-primary dark:border-accent dark:text-accent-light sm:px-5">
                                            <i class="fa-solid fa-layer-group text-base"></i>
                                            <span>Meta Information </span>
                                        </button>
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                        <label class="block ">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Meta Title</span>
                                            <input name="meta_title" value="{{old('meta_title')}}"
                                                   class="form-input mt-1.5 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Enter post title" type="text" />
                                        </label>
                                        @error('meta_title')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                        <label class="block">
                                            <span>Canonical Url</span>
                                            <span class="relative mt-1.5 flex">
                                                  <input name="canonical_url" value="{{old('canonical_url')}}"
                                                         class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2  placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                         placeholder="Enter Link for Canonical meta as https://mastersrs.com.au"
                                                         type="text"/>
                                            </span>
                                        </label>
                                        @error('canonical_url')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                        <label class="block pt-3 pb-2">
                                            <span>Meta Keyword Content </span>
                                            <textarea
                                                rows="5" name="keyword"
                                                placeholder=" Enter Keyword content "
                                                class="form-textarea w-full rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                            >{{old('keyword')}}</textarea>
                                        </label>
                                        @error('keyword')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                        <label class="block pt-4 pb-2">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Meta Description Content</span>
                                            <textarea
                                                rows="5" name="meta_description"
                                                placeholder=" Enter Description content "
                                                class="form-textarea w-full rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                            >{{old('meta_description')}}</textarea>
                                        </label>
                                        @error('meta_description')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror
                                    </div>
                                    <label class="block pt-3 pb-2">
                                        <span>Add Schema Markup Data </span>
                                        <textarea
                                            rows="15" name="schema_data"
                                            placeholder='<script type="application/ld+json">
                                {
                                    "@context": "https://schema.org",
                                    "@type": "Article",
                                    "headline": "",
                                    "image": "",
                                    "author": {
                                        "@type": "",
                                        "name": ""
                                    },
                                    "publisher": {
                                        "@type": "Organization",
                                        "name": "",
                                        "logo": {
                                            "@type": "ImageObject",
                                            "url": ""
                                        }
                                    },
                                    "datePublished": ""
                                }
                </script>'
                                            class="form-textarea w-full rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        >{{ old('schema_data') }}</textarea>
                                    </label>
                                    @error('schema_data')
                                    <span class="text-tiny+ text-error">{{$message}}</span>
                                    @enderror
                                    <div class=" pt-4 flex justify-end">
                                        <button class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            Submit
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
@section('js')
@endsection

@extends('pages.Admin.layouts.master')
@section('title')
    Edit Blog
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
                    Edit Blog
                </h2>
            </div>

        </div>
        {{-- @if ($errors->any())
             <div class="alert flex space-x-2 rounded-lg border border-error px-4 py-4 text-error">
                 @foreach ($errors->all() as $error)
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                         <path fill-rule="evenodd"
                               d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                               clip-rule="evenodd"/>
                     </svg>
                     <p>{{ $error }}</p>
                 @endforeach
             </div>
         @endif--}}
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
                                        <span>General</span>
                                    </button>
                                    {{-- <button
                                         class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-transparent px-4 font-medium hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100 sm:px-5">
                                         <i class="fa-solid fa-tags text-base"></i>
                                         <span>Meta Tags</span>
                                     </button>
                                     <button
                                         class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-transparent px-4 font-medium hover:text-slate-800 focus:text-slate-800 dark:hover:text-navy-100 dark:focus:text-navy-100 sm:px-5">
                                         <i class="fa-solid fa-bars-staggered text-base"></i>
                                         <span> Keywords </span>
                                     </button>--}}
                                </div>
                            </div>
                        </div>
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <form action="{{ route('update-blog' , $blog->id) }}" method="post"
                                      enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="id" value="{{$blog->id}}">
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 pt-2">
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Blog Title</span>
                                            <input name="title" value="{{$blog->title}}" required
                                                   class="form-input mt-1.5 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Enter post title" type="text" />
                                            @error('title')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>

                                        <label class="block">
                                            <span>Slug Url after ( https://mastersrs.com.au/blog/ )</span>
                                            <span class="relative mt-1.5 flex">
                                                  <input name="slug_url" value="{{$blog->slug_url}}" required
                                                         class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2  placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                         placeholder="Slug url"
                                                         type="text"/>
                                            </span>
                                            @error('slug_url')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>

                                        <label class="block">
                                            <span>New Redirection after (https://mastersrs.com.au/blog/ )</span>
                                            <span class="relative mt-1.5 flex">
                                                  <input name="new_redirection" value="{{$blog->new_redirection}}"
                                                         class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2  placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                         placeholder="Write New Redirection If You Want "
                                                         type="text"/>
                                            </span>
                                            @error('new_redirection')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>
                                    <label class="block pt-4">
                                        <span class="font-medium text-slate-600 dark:text-navy-100">Content</span>
                                    </label>
                                    <div x-data="{ quillText: `{{$blog->content}}` }">
                                        <div class="mt-1.5 w-full">
                                            <div class="h-48 ql-container" x-init="
                                                $el._x_quill = new Quill($el, {
                                                    modules: {
                                                       toolbar: [
                                                            ['bold', 'italic', 'underline', 'strike'], // toggled buttons
                                                            ['blockquote', 'code-block'],
                                                            [{ header: 1 }, { header: 2 }], // custom button values
                                                            [{ list: 'ordered' }, { list: 'bullet' }],
                                                            [{ script: 'sub' }, { script: 'super' }], // superscript/subscript
                                                            [{ indent: '-1' }, { indent: '+1' }], // outdent/indent
                                                            [{ direction: 'rtl' }], // text direction
                                                            [{ size: ['small', false, 'large', 'huge'] }], // custom dropdown
                                                            [{ header: [1, 2, 3, 4, 5, 6, false] }],
                                                            [{ color: [] }, { background: [] }], // dropdown with defaults from theme
                                                            [{ font: [] }],
                                                            [{ align: [] }],
                                                            ['link'], // remove formatting button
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
                                        <textarea x-model="quillText" name="blog_content" style="display: none;"></textarea>
                                    </div>
                                    @error('blog_content')
                                    <span class="text-tiny+ text-error">{{$message}}</span>
                                    @enderror
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                        <label class="sm:col-span-8">
                                            <span>Current  Image</span>
                                            <img class="h-48 object-cover object-center" src="{{asset('storage/blog/'.$blog->image)}}"
                                                 alt="image" />
                                        </label>
                                        <label class="block">
                                            <span class="font-medium text-slate-600 dark:text-navy-100">Image Alt </span>
                                            <input name="alt_image" value="{{$blog->alt_image}}" required
                                                   class="form-input mt-1.5 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                   placeholder="Enter Second alt" type="text" />
                                            @error('alt_image')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </label>
                                    </div>



                                    <div class="pt-4 flex justify-between">
                                        <label
                                            class="btn relative bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            <input tabindex="-1" type="file" name="image"
                                                   class="pointer-events-none absolute inset-0 h-full w-full opacity-0"
                                            />
                                            <div class="flex items-center space-x-2">
                                                <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                                <span>Update Image</span>
                                            </div>
                                        </label>

                                    </div>
                                    @error('image')
                                    <span class="text-tiny+ text-error">{{$message}}</span>
                                    @enderror
                                    <div class=" pt-4 flex justify-end">
                                        <button type="submit" class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        @if(isset($meta))
            <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6 pt-6">
                <div class="col-span-12 lg:col-span-12">
                    <div class="card">
                        <div class="tabs flex flex-col">
                            <div class="is-scrollbar-hidden overflow-x-auto">
                                <div class="border-b-2 border-slate-150 dark:border-navy-500">
                                    <div class="tabs-list -mb-0.5 flex">
                                        <button
                                            class="btn h-14 shrink-0 space-x-2 rounded-none border-b-2 border-primary px-4 font-medium text-primary dark:border-accent dark:text-accent-light sm:px-5">
                                            <i class="fa-solid fa-layer-group text-base"></i>
                                            <span>Blog Meta</span>
                                        </button>

                                    </div>
                                </div>
                            </div>
                            <div class="tab-content p-4 sm:p-5">
                                <div class="space-y-5">
                                    <form method="POST" action="{{route('updateMeta',$meta->id)}}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                            <label class="block">
                                                <span class="font-medium text-slate-600 dark:text-navy-100">Meta Title</span>
                                                <input name="title" value="{{$meta->title}}" required
                                                       class="form-input mt-1.5 w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                       placeholder="Enter post title" type="text" />
                                            </label>
                                            @error('title')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                            <label class="block">
                                                <span>Canonical Url</span>
                                                <span class="relative mt-1.5 flex">
                                                  <input name="canonical_url" value="{{$meta->canonical_url}}"
                                                         class="form-input peer w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2  placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                         placeholder="Enter Link for Canonical meta as https://mastersrs.com.au"
                                                         type="text"/>
                                                </span>
                                                @error('canonical_url')
                                                <span class="text-tiny+ text-error">{{$message}}</span>
                                                @enderror
                                            </label>

                                        </div>
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 pt-2">
                                            <label class="block pt-4">
                                                <span class="font-medium text-slate-600 dark:text-navy-100">Meta KeyWord Content</span>
                                                <textarea
                                                    rows="5" name="keyword"
                                                    placeholder=" Enter Keyword  content "
                                                    class="form-textarea w-full rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                >{{$meta->keyword}}</textarea>
                                            </label>
                                            @error('keyword')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                            <label class="block pt-4">
                                                <span class="font-medium text-slate-600 dark:text-navy-100">Description Content</span>
                                                <textarea
                                                    rows="5" name="description"
                                                    placeholder=" Enter Description content "
                                                    class="form-textarea w-full rounded-lg border border-slate-300 bg-transparent p-2.5 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                                >{{$meta->description}}</textarea>
                                            </label>
                                            @error('description')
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
                                            >{{$meta->structured_data}}</textarea>
                                        </label>
                                        @error('schema_data')
                                        <span class="text-tiny+ text-error">{{$message}}</span>
                                        @enderror

                                        <div class=" pt-4 flex justify-end">

                                            <button class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        @endif
    </main>
@endsection
@section('js')

@endsection

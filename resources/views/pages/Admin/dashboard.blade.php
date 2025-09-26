@extends('pages.Admin.layouts.master')
@section('title')
    Home
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="mt-4 grid grid-rows-3  gap-4 sm:mt-5 sm:gap-5 lg:mt-6 lg:gap-6">
            <div class="card col-span-12 lg:col-span-12 py-10 ">
                <div class="mt-3 flex flex-col justify-between px-4 sm:flex-row sm:items-center sm:px-5">
                    <div class="flex flex-1 items-center justify-between space-x-2 sm:flex-initial">
                        <h2 class="text-sm+ font-medium tracking-wide text-slate-700 dark:text-navy-100">
                            Statically
                        </h2>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-3 px-4 sm:mt-5 sm:grid-cols-3 sm:gap-5 sm:px-5 lg:mt-6">
                    <a href="{{route('all-blog')}}">
                        <div class="rounded-lg bg-slate-100 p-4 dark:bg-navy-600">
                            <div class="flex justify-between">
                                <p class="text-xl font-semibold text-slate-700 dark:text-navy-100">
                                    {{$blogs}}
                                </p>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-warning" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="mt-1 text-xs+">Blogs</p>
                        </div>
                    </a>
                    <a href="{{route('Category')}}">
                        <div class="rounded-lg bg-slate-100 p-4 dark:bg-navy-600">
                            <div class="flex justify-between space-x-1">
                                <p class="text-xl font-semibold text-slate-700 dark:text-navy-100">
                                    {{$category}}
                                </p>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary dark:text-accent"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="mt-1 text-xs+">Category</p>
                        </div>
                    </a>
                    <a href="{{route('products.index')}}">
                        <div class="rounded-lg bg-slate-100 p-4 dark:bg-navy-600">
                            <div class="flex justify-between space-x-1">
                                <p class="text-xl font-semibold text-slate-700 dark:text-navy-100">
                                    {{$products}}
                                </p>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-primary dark:text-accent"
                                     fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                          d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <p class="mt-1 text-xs+">Product</p>
                        </div>
                    </a>
                </div>
            </div>

            <div class="card col-span-12 lg:col-span-12 py-10">
                <div class="rounded-l-lg bg-slate-150 pt-4 pb-1 dark:bg-navy-800">
                    <h2
                        class="px-4 text-base font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 sm:px-5 lg:text-lg">
                        Home Cover
                    </h2>
                    <div class=" mt-4  space-x-4 overflow-x-auto px-4 pb-4 sm:px-5">
                        <div class=" shrink-0 flex-col">
                           <img class="h-48 w-full rounded-2xl object-cover object-center"
                                 @if(!empty($land->image))
                                     src="{{ asset('storage/home/'.$land->image) }}"
                                 @else
                                     src="{{ asset('assets/images/house-3.jpg') }}"
                                 @endif
                                 alt="{{$land->alt}}" />
                            <div class="card mx-2 -mt-8 grow rounded-2xl p-3.5">
                               {{-- <div class="flex justify-center">--}}
                                <div class="flex space-x-2">
                                    <p class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">

                                        Image alt :    {{$land->alt}}
                                    </p>

                                </div>
                                <div class="flex space-x-2 pt-2">
                                    <p class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                        @if(!empty($land->first_title))
                                            {{$land->first_title}}
                                        @endif
                                    </p>

                                </div>
                                    <div class="mt-2">
                                        <p
                                           class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                            @if(!empty($land->sm_text))
                                                {{$land->sm_text}}

                                            @endif</p>
                                    </div>
                                <div class="mt-2"> Mobile :
                                    <a href="#"
                                       class="text-sm+ font-medium text-slate-700 line-clamp-1 hover:text-primary focus:text-primary dark:text-navy-100 dark:hover:text-accent-light dark:focus:text-accent-light">
                                        @if(!empty($land->mobile))
                                            {{$land->mobile}}
                                        @endif</a>
                                </div>
                                {{--</div>--}}

                                <div class="flex items-end justify-end">
                                    <a href="{{route('edit_cover')}}"
                                       class="btn h-7 w-7 rounded-full {{--bg-black/20--}} p-0 hover:bg-black/30 focus:bg-black/30">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class=" card col-span-12 lg:col-span-12 xl:col-span-12 p-4">
                <div class="my-3 flex h-8 items-center justify-between">
                    <h2 class="font-medium tracking-wide text-slate-700 line-clamp-1 dark:text-navy-100 lg:text-base">
                        Feed Back
                    </h2>
                </div>

                <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
                    <div class="col-span-12 lg:col-span-12">
                        <div class="card">
                            <div class="tabs flex flex-col">
                                <div class="tab-content p-4 sm:p-5">
                                    <div class="space-y-5">
                                        <form method="POST" action="{{route('feedback_title')}}" enctype="multipart/form-data">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 pt-2">
                                                <div x-data="{ quill_main_title: `{{$title->feed_back_title}}`}">
                                                    <div class="mt-1.5 w-full">
                                                        <div class="h-main ql-container" x-init="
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
                                                                                ['link'],
                                                                                ['clean'], // remove formatting button
                                                                            ],
                                                                            },
                                                                            placeholder: 'Write Main Title About ...',
                                                                            theme: 'snow',
                                                                        });
                                                                        $el._x_quill.root.innerHTML = quill_main_title;
                                                                        $el._x_quill.on('text-change', function() {
                                                                            quill_main_title = $el._x_quill.root.innerHTML;
                                                                        });
                                                                    ">
                                                        </div>
                                                    </div>

                                                    <textarea x-model="quill_main_title" name="main_feed_title" style="display: none;"></textarea>
                                                </div>
                                                @error('main_title')
                                                <span class="text-tiny+ text-error">{{$message}}</span>
                                                @enderror
                                            </div>
                                            <div class=" pt-4 flex justify-end">
                                                <button  type="submit"
                                                         class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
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
                                            name
                                        </th>
                                        <th
                                            class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                        >
                                            messages
                                        </th>
                                        <th
                                            class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                        >
                                            rate
                                        </th>


                                        <th
                                            class="whitespace-nowrap bg-slate-200 px-4 py-3 font-semibold uppercase text-slate-800 dark:bg-navy-800 dark:text-navy-100 lg:px-5"
                                        >
                                            Action
                                        </th>


                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($feedbacks as $feedback )
                                        <tr
                                            class="border-y border-transparent border-b-slate-200 dark:border-b-navy-500">
                                            <td
                                                class="whitespace-nowrap px-4 py-3 sm:px-5"
                                            >
                                                {{$loop->iteration}}
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-3 sm:px-5">

                                                {{$feedback->created_at->format('Y-m-d')}}
                                            </td>
                                            <td
                                                class="whitespace-nowrap px-3 py-3 font-medium text-slate-700 dark:text-navy-100 lg:px-5"
                                            >
                                                {{$feedback->name}}
                                            </td>
                                            <td
                                                class="whitespace-wrap px-4 py-3 sm:px-5 ">
                                                {{$feedback->message}}
                                            </td>
                                            <td
                                                class="whitespace-wrap px-4 py-3 sm:px-5">
                                                <div class="flex space-x-2">
                                                    {{$feedback->rate}}   <img class="w-4 pb-2" src="{{asset('assets/admin/images/awards/rate.png')}}">

                                                </div>
                                            </td>
                                            <td class="whitespace-nowrap px-4 py-3 ">
                                                @if($feedback->status == true)
                                                    <div
                                                        class="badge rounded-full border border-info text-info">
                                                        Accepted
                                                    </div>
                                                @else
                                                    <div x-data="{showModal{{$feedback->id}}:false}">
                                                        <button  @click="showModal{{$feedback->id}} = true"
                                                                 class="badge rounded-full border border-warning text-warning">
                                                            Pending
                                                        </button>
                                                        {{-- model delete--}}
                                                        <template x-teleport="#x-teleport-target">
                                                            <div class="fixed inset-0 z-[100] flex flex-col items-center justify-center overflow-hidden px-4 py-6 sm:px-5"
                                                                 x-show="showModal{{$feedback->id}}"
                                                                 role="dialog"
                                                                 @keydown.window.escape="showModal{{$feedback->id}} = false">
                                                                <div
                                                                    class="absolute inset-0 bg-slate-900/60 transition-opacity duration-300"
                                                                    @click="showModal{{$feedback->id}} = false"
                                                                    x-show="showModal{{$feedback->id}}"
                                                                    x-transition:enter="ease-out"
                                                                    x-transition:enter-start="opacity-0"
                                                                    x-transition:enter-end="opacity-100"
                                                                    x-transition:leave="ease-in"
                                                                    x-transition:leave-start="opacity-100"
                                                                    x-transition:leave-end="opacity-0"
                                                                ></div>

                                                                <div class="relative max-w-md rounded-lg bg-white pt-10 pb-4 text-center transition-all duration-300 dark:bg-navy-700"
                                                                     x-show="showModal{{$feedback->id}}"
                                                                     x-transition:enter="easy-out"
                                                                     x-transition:enter-start="opacity-0 [transform:translate3d(0,1rem,0)]"
                                                                     x-transition:enter-end="opacity-100 [transform:translate3d(0,0,0)]"
                                                                     x-transition:leave="easy-in"
                                                                     x-transition:leave-start="opacity-100 [transform:translate3d(0,0,0)]"
                                                                     x-transition:leave-end="opacity-0 [transform:translate3d(0,1rem,0)]">
                                                                    <form method="POST" action="{{route('update_feedback')}}">
                                                                        @csrf
                                                                        <input type="hidden" name="id" value="{{$feedback->id}}">
                                                                        <div class="mt-4 px-4 sm:px-12">
                                                                            <h3 class="text-lg text-slate-800 dark:text-navy-50">
                                                                                Accept Feed Back
                                                                            </h3>
                                                                            <p class="mt-1 text-slate-500 dark:text-navy-200">

                                                                            </p>
                                                                        </div>
                                                                        <div class="my-4 mt-16 h-px bg-slate-200 dark:bg-navy-500"></div>

                                                                        <div class="space-x-3">
                                                                            {{-- <button @click="showModal{{$blog->id}} = false" class="btn min-w-[7rem] rounded-full border border-slate-300 font-medium text-slate-800 hover:bg-slate-150 focus:bg-slate-150 active:bg-slate-150/80 dark:border-navy-450 dark:text-navy-50 dark:hover:bg-navy-500 dark:focus:bg-navy-500 dark:active:bg-navy-500/90">
                                                                                 Cancel
                                                                             </button>--}}
                                                                            <button @click="showModal{{$feedback->id}} = true" type="submit"
                                                                                    class="btn min-w-[7rem] rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                                                Apply
                                                                            </button>
                                                                        </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </template>
                                                    </div>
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
            {{--  Blog Title --}}
                <div class="col-span-12 lg:col-span-12">
                    <div class="card">
                        <div class="tabs flex flex-col">
                            <div class="tab-content p-4 sm:p-5">
                                <div class="space-y-5">
                                    <label> Blog Title </label>
                                    <form method="POST" action="{{route('blog_title')}}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 pt-2">
                                            <div x-data="{ quill_main_footer_contact: `{{$title->blog_title}}`}">
                                                <div class="mt-1.5 w-full">
                                                    <div class="h-main ql-container" x-init="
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
                                                                                ['link'],
                                                                                ['clean'], // remove formatting button
                                                                            ],
                                                                            },
                                                                            placeholder: 'Write Main Title About ...',
                                                                            theme: 'snow',
                                                                        });
                                                                        $el._x_quill.root.innerHTML = quill_main_footer_contact;
                                                                        $el._x_quill.on('text-change', function() {
                                                                            quill_main_footer_contact = $el._x_quill.root.innerHTML;
                                                                        });
                                                                   ">
                                                    </div>
                                                </div>
                                                <textarea x-model="quill_main_footer_contact" name="blog_title" style="display: none;"></textarea>
                                            </div>
                                        </div>
                                        <div class=" pt-4 flex justify-end">
                                            <button  type="submit"
                                                     class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                Save
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            {{--  product Title --}}
            <div class="col-span-12 lg:col-span-12">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <label> Product Title </label>
                                <form method="POST" action="{{route('product_title')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 pt-2">
                                        <div x-data="{ quill_main_footer_contact: `{{$title->product_title}}`}">
                                            <div class="mt-1.5 w-full">
                                                <div class="h-main ql-container" x-init="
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
                                                                                ['link'],
                                                                                ['clean'], // remove formatting button
                                                                            ],
                                                                            },
                                                                            placeholder: 'Write Main Title About ...',
                                                                            theme: 'snow',
                                                                        });
                                                                        $el._x_quill.root.innerHTML = quill_main_footer_contact;
                                                                        $el._x_quill.on('text-change', function() {
                                                                            quill_main_footer_contact = $el._x_quill.root.innerHTML;
                                                                        });
                                                                   ">
                                                </div>
                                            </div>
                                            <textarea x-model="quill_main_footer_contact" name="product_title" style="display: none;"></textarea>
                                        </div>
                                    </div>
                                    <div class=" pt-4 flex justify-end">
                                        <button  type="submit"
                                                 class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                            Save
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{--  Category Title --}}
            <div class="col-span-12 lg:col-span-12">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <label> Category Title </label>
                                <form method="POST" action="{{route('category_title')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 pt-2">
                                        <div x-data="{ quill_main_footer_contact: `{{$title->category_title}}`}">
                                            <div class="mt-1.5 w-full">
                                                <div class="h-main ql-container" x-init="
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
                                                                                ['link'],
                                                                                ['clean'], // remove formatting button
                                                                            ],
                                                                            },
                                                                            placeholder: 'Write Main Title About ...',
                                                                            theme: 'snow',
                                                                        });
                                                                        $el._x_quill.root.innerHTML = quill_main_footer_contact;
                                                                        $el._x_quill.on('text-change', function() {
                                                                            quill_main_footer_contact = $el._x_quill.root.innerHTML;
                                                                        });
                                                                   ">
                                                </div>
                                            </div>
                                            <textarea x-model="quill_main_footer_contact" name="category_title" style="display: none;"></textarea>
                                        </div>
                                    </div>
                                    <div class=" pt-4 flex justify-end">
                                        <button  type="submit"
                                                 class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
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
    </main>
@endsection

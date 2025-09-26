@extends('pages.Admin.layouts.master')
@section('title')
    Contact
@endsection

@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="flex items-center space-x-4 py-5 lg:py-6">
            <h2 class="text-xl font-medium text-slate-800 dark:text-navy-50 lg:text-2xl">
                Contact Page
            </h2>
        </div>

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6 pb-3">
            <div class="col-span-12 lg:col-span-12">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <form method="POST" action="{{route('contact_title')}}" enctype="multipart/form-data">
                                    @csrf
                                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-1 pt-2">
                                        <div x-data="{ quill_main_contact_title: `{{$title->contact_us_title}}`}">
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
                                                                        $el._x_quill.root.innerHTML = quill_main_contact_title;
                                                                        $el._x_quill.on('text-change', function() {
                                                                            quill_main_contact_title = $el._x_quill.root.innerHTML;
                                                                        });
                                                                    ">
                                                </div>
                                            </div>

                                            <textarea x-model="quill_main_contact_title" name="contact_us_title" style="display: none;"></textarea>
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

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6 pt-4">
            <div class="col-span-12 lg:col-span-10">
                <div class="card">
                    <div
                        class="flex flex-col items-center space-y-4 border-b border-slate-200 p-4 dark:border-navy-500 sm:flex-row sm:justify-between sm:space-y-0 sm:px-5">
                        <h2 class="text-lg font-medium tracking-wide text-slate-700 dark:text-navy-100">
                            Contact Information
                        </h2>
                    </div>
                    <div class="p-4 sm:p-5">
                        <form method="POST" action="{{route('update_setting')}}" >
                        @csrf
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="block">
                                <span>email</span>
                                <input name="email" required value="{{$contact->email}}"
                                       class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                       placeholder="Email Address"
                                       type="text"
                                />
                            </label>
                            @error('email')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Phone Number</span>
                                <input name="phone" required  value="{{$contact->phone}}"
                                       class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                       placeholder="Phone Number"
                                       type="text"
                                />
                            </label>
                            @error('phone')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Address</span> required
                                <input name="address" value="{{$contact->address}}"
                                       class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                       placeholder="Address"
                                       type="text"
                                />
                                @error('address')
                                <span class="text-tiny+ text-error">{{$message}}</span>
                                @enderror
                            </label>
                            <label class="block">
                                <span>openHourly</span>
                                <input name="openHourly" required value="{{$contact->openHourly}}"
                                       class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                       placeholder="Write Open Hourly Like (Mon - Sat(8am - 5pm)"
                                       type="text"
                                />
                            </label>
                            @error('openHourly')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Facebook Url</span>
                                <input name="facebook_link" value="{{$contact->facebook_link}}"
                                       class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                       placeholder="Facebook Url"
                                       type="text"
                                />
                            </label>
                            @error('facebook_link')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Twitter Link</span>
                                <input  name="twitter_link" value="{{$contact->twitter_link}}"
                                        class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        placeholder="Twitter Link"
                                        type="text"
                                />
                            </label>
                            @error('twitter_link')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Whatsapp number </span>
                                <input  name="whatsapp_link" value="{{$contact->whatsapp_link}}" required
                                        class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        placeholder="Write Whatsapp number"
                                        type="text"
                                />
                            </label>
                            @error('whatsapp_link')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                            <label class="block">
                                <span>Pinterest Link </span>
                                <input  name="pinterest_link" value="{{$contact->pinterest_link}}"
                                        class="form-input w-full rounded-lg border border-slate-300 bg-transparent px-3 py-2 placeholder:text-slate-400/70 hover:border-slate-400 focus:border-primary dark:border-navy-450 dark:hover:border-navy-400 dark:focus:border-accent"
                                        placeholder="Write Pinterest Link "
                                        type="text"
                                />
                            </label>
                            @error('pinterest_link')
                            <span class="text-tiny+ text-error">{{$message}}</span>
                            @enderror
                        </div>

                            <label class="block pt-4">
                                <span class="font-medium text-slate-600 dark:text-navy-100">More Info On Contact Us </span>
                            </label>
                            <div x-data="{ quillText: `{{ $contact->description }}`}">
                                <div class="mt-1.5 w-full">
                                    <div class="h-64 ql-container" x-data x-init="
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
                                                placeholder: 'Enter your content...',
                                                theme: 'snow',
                                            });

                                            // Set the initial content when editing
                                            $el._x_quill.clipboard.dangerouslyPasteHTML(0, quillText);

                                            $el._x_quill.on('text-change', function() {
                                                quillText = $el._x_quill.root.innerHTML;
                                            });
                                        ">
                                    </div>
                                </div>
                                <textarea x-model="quillText" name="description" style="display: none;"></textarea>
                            </div>

                        <div class="flex justify-end pt-4">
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
        </div>
    </main>
@endsection
@section('js')

@endsection

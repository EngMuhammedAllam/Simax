@extends('pages.Admin.layouts.master')
@section('title')
    FeedBack
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">
        <div class="flex items-center space-x-4 py-5 lg:py-6">
            <h2 class="text-xl font-medium text-slate-800 dark:text-navy-50 lg:text-2xl">
                Our FeedBack
            </h2>
            <div class="hidden h-full py-1 sm:flex">
                <div class="h-full w-px bg-slate-300 dark:bg-navy-600"></div>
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
                                           {{-- @for($i = 0; $i < $feedback->rate; $i++)
                                                <img class="w-4" src="{{asset('assets/admin/images/awards/rate.png')}}">
                                            @endfor--}}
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


    </main>
@endsection
@section('js')


@endsection

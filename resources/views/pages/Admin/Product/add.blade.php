@extends('pages.Admin.layouts.master')
@section('title')
    Poducts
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
                    New Product
                </h2>
            </div>
        </div>
        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12">
                <div class="card">
                    <div class="tabs flex flex-col">
                        <div class="tab-content p-4 sm:p-5">
                            <div class="space-y-5">
                                <h2>Add Product</h2>
                                <form action="{{route('products.store')}}" method="post" enctype="multipart/form-data">
                                    @csrf
                                    <div class="form-group">
                                        <label for="name">Name:
                                            @error('name')
                                             <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input type="text" class="form-control" id="name" name="name" value="{{old('name')}}" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="price">Price:
                                            @error('price')
                                            <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </label>
                                        <input type="text" class="form-control" id="price" value="{{ old('price') }}" name="price" required>
                                    </div>
                                    <select class="form-control choices-no-search"  data-trigger name="category_id" value="{{ old('category_id') ? old('category_id'):'' }}"
                                            onchange="console.log($(this).val())" id="choices-multiple-remove-button">
                                        <option placeholder disabled selected> Choose Category </option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{  $category->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <span class="text-tiny+ text-error">{{$message}}</span>
                                    @enderror
                                    <div class="row">
                                        <div class="form-group mr-3">
                                            <h1 class="m-3 font-bold">Images </h1>
                                            <label class="btn relative bg-success font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                                                <input tabindex="-1" type="file" name="images[]" multiple value="{{old('images[]')}}"
                                                       class="pointer-events-none absolute inset-0 h-full w-full opacity-0" />
                                                <div class="flex items-center space-x-2">
                                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>
                                                    <span>Update Images</span>
                                                </div>
                                            </label>
                                            @error('images')
                                            <span class="text-tiny+ text-error">{{$message}}</span>
                                            @enderror
                                        </div>
{{--                                        <div class="form-group mr-5">--}}
{{--                                            <h1 class="m-3 font-bold" >Main Image </h1>--}}
{{--                                            <label--}}
{{--                                                class="btn relative bg-success font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">--}}
{{--                                                <input tabindex="-1" type="file" name="image" value="{{old('image')}}"--}}
{{--                                                       class="pointer-events-none absolute inset-0 h-full w-full opacity-0" />--}}
{{--                                                <div class="flex items-center space-x-2">--}}
{{--                                                    <i class="fa-solid fa-cloud-arrow-up text-base"></i>--}}
{{--                                                    <span>Update Image</span>--}}
{{--                                                </div>--}}
{{--                                            </label>--}}
{{--                                            @error('image')--}}
{{--                                            <span class="text-tiny+ text-error">{{$message}}</span>--}}
{{--                                            @enderror--}}
{{--                                        </div>--}}
                                    </div>
                            </div>

                                    <div class="form-group">
                                        <button type="submit" style="color:black" type="submit" class="btn btn-primary">Submit</button>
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

@extends('pages.Admin.layouts.master')
@section('title')
    Categories
@endsection
@section('page-header')
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12 xl:col-span-12">
                <div class="flex items-center justify-between py-5">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                       list Of Categories
                    </h3>
                    <a href="{{route('add-category')}}"
                        class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                        New Category
                    </a>
                </div>

                <div class="container">
                    <h2>Categories</h2>
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Image</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($categories as $category)
                                <tr>
                                    <td>{{ $category->name }}</td>
                                    <td>{{ $category->description }}</td>
                                    <td><img  src="{{ asset('storage/category/'.$category->image) }}" width="40" height="30"></td>
                                    <td class="table-column-fit-content">
                                        <div class="hstack gap-2 fs-15">
                                            <a href="{{ route('Category_edit', $category->id) }}" class="btn btn-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('Category_delete', $category->id) }}" class="d-inline " method="POST">
                                                @csrf
                                                {{ method_field('Delete') }}
                                                <input id="id" type="hidden" name="id" class="form-control"
                                                       value="{{ $category->id }}">
                                                <button type="submit" class="btn btn-danger" style="background: red">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                                <div class="modal fade" id="delete{{ $category->id }}" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="exampleModalLabel">Delete section</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                Are you sure you want to delete this section?
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                <form action="{{--{{ route('sections.destroy', $category->id) }}--}}" method="POST">
                                                    @csrf
                                                    {{ method_field('Delete') }}
                                                    <input id="id" type="hidden" name="id" class="form-control"
                                                           value="{{ $category->id }}">
                                                    <button type="submit" class="btn btn-primary" style="background-color: darkred">Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                            <!-- Add more rows for additional categories -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </main>

@endsection

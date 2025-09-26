@extends('pages.Admin.layouts.master')
@section('title')
    Products
@endsection
@section('page-header')
@endsection
@section('content')
    <main class="main-content w-full px-[var(--margin-x)] pb-8">

        <div class="grid grid-cols-12 gap-4 sm:gap-5 lg:gap-6">
            <div class="col-span-12 lg:col-span-12 xl:col-span-12">
                <div class="flex items-center justify-between py-5">
                    <h3 class="text-xl font-medium text-slate-800 dark:text-navy-50">
                        Products Page
                    </h3>
                    <a href="{{route('products.create')}}"
                        class="btn rounded-full bg-primary font-medium text-white hover:bg-primary-focus focus:bg-primary-focus active:bg-primary-focus/90 dark:bg-accent dark:hover:bg-accent-focus dark:focus:bg-accent-focus dark:active:bg-accent/90">
                        New product
                    </a>
                </div>

                <div class="container">
                    <h2>Products</h2>
                    <div class="table-responsive">
                        <table class="table table-striped border-3">
                            <thead>
                            <tr>
                                <th> Name </th>
                                <th> Price </th>
                                <th> Image </th>
                                <th> Action </th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->price }}</td>
                                    @php $prodImage = $product->images->first()?->image; @endphp
                                    <td><img  src="{{ asset('storage/Product/'.$prodImage) }}" width="40" height="30"></td>
                                    <td class="table-column-fit-content">
                                        <div class="hstack gap-2 fs-15">
                                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-primary">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                            <form action="{{ route('products.destroy', $product->id) }}" class="d-inline " method="POST">
                                                    @csrf
                                                    {{ method_field('Delete') }}
                                                    <input id="id" type="hidden" name="id" class="form-control"
                                                           value="{{ $product->id }}">
                                                    <button type="submit" class="btn btn-danger" style="background: red">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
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

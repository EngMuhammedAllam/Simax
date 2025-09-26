<?php

namespace App\Http\Controllers\Admin\Product;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Catergory;
use App\Models\ImageProduct;
use App\Models\Product;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::get() ;
//        return $products;
        return view('pages.Admin.Product.index' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Catergory::get();
        return view('pages.Admin.Product.add' , compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProductRequest $request)
    {

        $product = Product::create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id,
        ]);
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $i = 1 ;
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(storage_path("app/public/Product"), $filename);
                $image = ImageProduct::create([
                    'image' => $filename,
                    'product_id' => $product->id
                ]);
            }
        }
        return redirect()->route('products.index')->with('success', 'Catergory Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = Catergory::get();
        $images = $product->images;
        return view('pages.Admin.Product.edit' , compact('product' , 'categories' , 'images')); ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProductRequest $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->update([
            "name" => $request->name,
            "price" => $request->price,
            "category_id" => $request->category_id,
        ]);

        if ($request->hasFile('images')) {
            $product->images()->delete();
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $image->move(storage_path("app/public/Product"), $filename);
                ImageProduct::create([
                    'image' => $filename,
                    'product_id' => $product->id
                ]);
            }
        }
        return redirect()->route('products.index')->with('success', 'Catergory Updated Successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Catergory Deleted Successfully');
    }
}

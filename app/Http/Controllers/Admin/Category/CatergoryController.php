<?php

namespace App\Http\Controllers\Admin\Category;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoryRequest;
use App\Http\Requests\CategoryUpdateRequest;
use App\Models\Catergory;
use function PHPUnit\Framework\isEmpty;

class CatergoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Catergory::all();
        return view('pages.Admin.Category.index',compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function create()
    {
        return view('pages.Admin.Category.add');
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(CategoryRequest $request)
    {
        $filename = null;
        $filename2 = null;

        if ($request->hasFile('image')) {
            $filename = time() . '1' . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(storage_path("app/public/category"), $filename);
        }
        Catergory::create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $filename,
        ]);

        return redirect()->route('Category')->with('success', 'Category Added Successfully');
    }


    /**
     * Display the specified resource.
     */
    public function show(Catergory $catergory)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Catergory $catergory , $id)
    {
        $category = Catergory::find($id);
        return view('pages.Admin.Category.edit',compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategoryUpdateRequest $request, $id)
    {
        $category = Catergory::findOrFail($id);

        if ($request->hasFile('image')) {
            $filename = time() . '.' . $request->file('image')->getClientOriginalExtension();
            $request->file('image')->move(storage_path("app/public/category"), $filename);
        }

        $data = [
            "name" => $request->name,
            "description" => $request->description,
            "image" => $filename ?? $category->image,
        ];

        $category->update($data);

        return redirect()->route('Category')->with('success', 'Category Updated Successfully');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Catergory $catergory , $id)
    {
        $catergory = Catergory::find($id);


    if( $catergory->product->isEmpty()){
        $catergory->delete();
    }else{
        return redirect()->route('Category')->with('warning', 'category have product cannot deleted');
    }

        return redirect()->route('Category')->with('success', 'Catergory Deleted Successfully');
    }
}

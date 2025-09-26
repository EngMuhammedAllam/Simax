<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogDetail;
use Illuminate\Http\Request;

class BlogDetailController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $blogDetil = BlogDetail::first();
       return view('pages.Admin.blog.blog_details' ,compact('blogDetil'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(BlogDetail $blogDetail)
    {
        $blogDetil = BlogDetail::first();
        return view('pages.Admin.blog.blog_details_edit' ,compact('blogDetil'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $blogDetil = BlogDetail::findOrFail($id);
        if ($request->hasFile('banar_image')) {
            $filename = time() . '.' . $request->file('banar_image')->getClientOriginalExtension();
            $request->file('banar_image')->move(storage_path("app/public/blog"), $filename);
        }
        $blogDetil->update([
            'banar_title' => $request->banar_title,
            'banar_image' => $filename ?? $blogDetil->banar_image,
        ]);
        return redirect()->back()->with('info','Blog Details Updated');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(BlogDetail $blogDetail)
    {
        //
    }
}

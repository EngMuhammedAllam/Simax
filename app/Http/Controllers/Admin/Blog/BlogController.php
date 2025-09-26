<?php

namespace App\Http\Controllers\Admin\Blog;

use App\Enums\metaPageEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Blog\BlogMetaRequest;
use App\Http\Requests\Admin\Blog\BlogRequest;
use App\Models\Blog;
use App\Models\Comment;
use App\Models\Meta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(){
        $blogs = Blog::latest('id')->latest('id')->get();
        return view('pages.Admin.blog.index',compact('blogs'));
    }
    public function create(){
        return view('pages.Admin.blog.add');
    }

    public function store(BlogRequest $request){
//        return $request ;
     if ($request->hasFile('image')) {
         $filename = time() . '.' . $request->file('image')->getClientOriginalExtension();
         $request->file('image')->move(storage_path("app/public/blog"), $filename);
     }

        $blog  =  Blog::create([
            "title" => $request->title,
            "content" => $request->blog_content,
            "image" => $filename,
            "user_id" => auth()->user()->id,
            "slug_url" => strtolower(str_replace(" ","_",$request->title)),
            "alt_image" => $request->alt_image,
          //  "new_redirection" => strtolower(str_replace(" ","-",$request->title)),
        ]);
        Meta::create([
            "title" => $request->meta_title ?? $request->title,
            "canonical_url" => $request->canonical_url ?? '',
            "keyword" => $request->keyword ?? '',
            "description" => $request->meta_description ?? '',
            'page' => metaPageEnum::Blog->value ?? '',
            "blog_id" => $blog->id,
            "structured_data" => $request->schema_data ?? '',
        ]);
        return redirect()->route('all-blog')->with('info','New Blog Added Successfully');
    }

    public function show($id){
        try {
            $blog = Blog::findOrFail($id);
//            return $blog ;
            $comments  = Comment::where('blog_id',$id)->get();
            $blogs = Blog::latest('id')->take(3)->get();
            return  view('pages.Admin.blog.blogDetails',compact('blog' ,'comments','blogs'));

        }catch (\Exception $ex){
            return redirect()->back()->with('error','there are error on data');
        }
    }

    public function edit($id){
        try {
            $blog = Blog::findOrFail($id);
            $meta = Meta::whereBlogId($id)->first();
            return view('pages.Admin.blog.edit',compact('blog','meta'));
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }
    public function update(BlogRequest $request,$id){
        try {
            $blog = Blog::findOrFail($id);
            if($request->has('image')){
                // delete old image
                $oldImagePath = asset('storage/blog/') . $blog->image;
                if (file_exists($oldImagePath)) {
                    unlink($oldImagePath);
                }
                // update image
                $image = $request->file('image');
                $filename = time() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('/public/blog', $filename);
                $blog->update([
                    'image' =>  $filename
                ]);
            }
            $blog->update([
                "title" => $request->title,
                "content" => $request->blog_content,
                "slug_url" => strtolower(str_replace(" ","-",$request->slug_url)),
                "alt_image" => $request->alt_image,
                "new_redirection" => strtolower(str_replace(" ","-",$request->new_redirection)),
            ]);
            return  redirect()->route('all-blog')->with('info','Blog Updated Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }
    }
    public  function destroy(Request $request){
        try {
            $blog = Blog::findOrFail($request->id);
            $oldImagePath = asset('storage/blog/') . $blog->image;
            if (file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }
//            $blog->comments()->delete();
            $blog->delete();
            return redirect()->back()->with('info','blog Deleted Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->withErrors($ex->getMessage());
        }
    }
}

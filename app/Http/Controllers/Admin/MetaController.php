<?php

namespace App\Http\Controllers\Admin;

use App\Enums\metaPageEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Meta\HomeRequest;
use App\Models\Meta;
use Illuminate\Http\Request;

class MetaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('pages.Admin.meta.index');
    }

    public function homeMeta(HomeRequest $request){

      Meta::create($request->validated()+['page' => metaPageEnum::Home->value]);
      return redirect()->back()->with('info','Meta Home Stored Successfully');
    }

    public function blogMeta(HomeRequest $request){
        Meta::create($request->validated()+['page' => metaPageEnum::Blog->value]);
        return redirect()->back()->with('info','Meta Blog Stored Successfully');
    }

    public function serviceMeta(HomeRequest $request){
        Meta::create($request->validated()+['page' => metaPageEnum::Service->value]);
        return redirect()->back()->with('info','Meta Service Stored Successfully');
    }

    public function galleryMeta(HomeRequest $request){
        Meta::create($request->validated()+['page' => metaPageEnum::Gallery->value]);
        return redirect()->back()->with('info','Meta Gallery Stored Successfully');
    }

    public function aboutMeta(HomeRequest $request){
        Meta::create($request->validated()+['page' => metaPageEnum::About->value]);
        return redirect()->back()->with('info','Meta About Stored Successfully');
    }

    public function contactMeta(HomeRequest $request){
        Meta::create($request->validated()+['page' => metaPageEnum::contact->value]);
        return redirect()->back()->with('info','Meta Contact Stored Successfully');
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $metas = Meta::wherePage($id)->get();
        return view('pages.Admin.meta.edit',compact('metas'));
    }

    public function update(HomeRequest $request, string $id)
    {
        try{
            $meta = Meta::findOrFail($id);
            $meta->update([
                "title" => $request->title,
                "keyword" => $request->keyword,
                "description" => $request->keyword,
                "canonical_url" => $request->canonical_url,
                "structured_data" => $request->schema_data,
            ]);
            return redirect()->back()->with('info','Data Updated Successfully');
        }catch (\Exception $ex){
            return redirect()->back()->with('error',$ex->getMessage());
        }

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $meta = Meta::findOrFail($id);
        $meta->delete();
        return redirect()->back()->with('info','Meta Data Deleted Successfully');

    }
}

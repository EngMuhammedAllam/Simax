<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BlogDetailResource;
use App\Http\Resources\BlogResource;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\HomeCoverResource;
use App\Http\Resources\ImageResource;
use App\Http\Resources\ProductResource;
use App\Http\Resources\SettingResource;
use App\Models\Blog;
use App\Models\BlogDetail;
use App\Models\Catergory;
use App\Models\FeedBack;
use App\Models\HomeCover;
use App\Models\Product;
use App\Models\Setting;
use App\Trait\ApiResponseTrait;

class ApiController extends Controller
{
    use ApiResponseTrait;


    public function testTemonial()
    {
        $feedback = FeedBack::get();
        if ($feedback) {
            return $this->successResponse( $feedback , 'success', 200);
        }
        return $this->errorResponse(null, 'feedback not found', 404);
    }
    public function searchProduct($data)
    {
        $searchTerm = $data;
        $products = Product::where('name', 'like', '%' . $searchTerm . '%')->get();
        if ($products) {
            return $this->successResponse( $products , 'success', 200);
        }
        return $this->errorResponse(null, 'product not found', 404);
    }

    public function blog()
    {
        $blog = BlogResource::collection(Blog::paginate(6));
        $blogDetails = BlogDetailResource::collection(BlogDetail::get());
        if ($blog) {
            return $this->successResponseBlog($blogDetails , $blog , 'success', 200);
        }
        return $this->errorResponse(null, 'blog not found', 404);
    }

    public function showBlog($id)
    {
        $blog = Blog::findOrFail($id);
        $blogDetails['banar_title'] = $blog->banar_title;
        $blogDetails['banar_image'] = $blog->banar_image;
        if ($blog) {
            return $this->successResponseBlog($blog->user->name , $blogDetails , new BlogResource($blog) , 'success', 200);
        }
        return $this->errorResponse(null, 'blog not found', 404);
    }


    public function homeCovers()
    {
        $homeCovers = HomeCoverResource::collection(HomeCover::get());
        if ($homeCovers) {
            return $this->successResponse( $homeCovers , 'success', 200);
        }
        return $this->errorResponse(null, 'home cover not found', 404);
    }

    public function settings()
    {
        $settings = SettingResource::collection(Setting::get());
        if ($settings) {
            return $this->successResponse( $settings , 'success', 200);
        }
        return $this->errorResponse(null, 'setting not found', 404);
    }

    public function products()
    {
        $products = ProductResource::collection(Product::all());
        if ($products) {
            return $this->successResponse( $products , 'success', 200);
        }
        return $this->errorResponse(null, 'product not found', 404);
    }

    public function similarProduct()
    {
        $products = ProductResource::collection(Product::all());
        if ($products) {
            return $this->successResponse( $products , 'success', 200);
        }
        return $this->errorResponse(null, 'product not found', 404);
    }

    public function showProduct($id)
    {
        $product = Product::find($id);
        $images =  $product->images;
        if ($product) {
            $category = $product->category;
//            unset($product->category);
            return $this->successResponseSingle(ImageResource::collection($images),new ProductResource($product) , 'success', 200);
        }
        return $this->errorResponse(null, 'product not found', 404);
    }

    public function categories()
    {
        $category = CategoryResource::collection(Catergory::all());
        if ($category) {
            return $this->successResponse($category , 'success', 200);
        }
        return $this->errorResponse(null, 'product not found', 404);
    }

    public function showCategory($id)
    {
        $category = Catergory::find($id);
        if (!$category) {
            return $this->errorResponse(null, 'Category not found', 404);
        }
        $products = $category->product; // Access products only if category is found
        return $this->successSingleCategory(ProductResource::collection($products) ,new CategoryResource($category), 'Success', 200);
    }

}

<?php

namespace App\Trait;

trait ApiResponseTrait
{
   public function successResponse($data = null, $message = "success", $status = 200)
   {
       $array = [
           'success' => $status,
           'message' => $message,
//           "category" => $category,
           'data' => $data
       ];
       return response()->json($array, $status);
   }
    public function successResponseSingle( $images , $data = null, $message = "success", $status = 200)
    {
        $array = [
            'success' => $status,
            'message' => $message,
            'images' => $images,
//           "category" => $category,
            'data' => $data
        ];
        return response()->json($array, $status);
    }


   public function errorResponse($data = null, $message = "error", $status = 404)
   {
       $array = [
           'status' => $status,
           'message' => $message,
           'data' => $data
       ];
       return response()->json($array, $status);
   }

    public function successResponseBlog($userDetails , $blogDetails ,$data = null, $message = "success", $status = 200)
    {
        $array = [
            'success' => $status,
            'message' => $message,
            'blog-details' => $blogDetails,
            'user-details' => $userDetails,
//           "category" => $category,
            'data' => $data
        ];
        return response()->json($array, $status);
    }

    public function successSingleCategory($product ,$data = null, $message = "success", $status = 200)
    {
        $array = [
            'success' => $status,
            'message' => $message,
            'data' => $data,
            'products' => $product,
        ];
        return response()->json($array, $status);
    }

}

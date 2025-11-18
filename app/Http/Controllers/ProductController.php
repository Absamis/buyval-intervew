<?php 

namespace App\Http\Controllers;

use App\Http\Requests\AddProductRequest;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller{

    public function __construct()
    {
    }

    public function store(AddProductRequest $request){
        $data = $request->validated();
        $user = Auth::user();
        if(!$user->is_seller){
            return response()->json([
                "message" => "Only user can "
            ], 403);
        }
        $data["user_id"] = $user->id;
        $resp = Product::create($data);
        return response()->json([
            "message" => "Product created successfully",
            "product" => $resp
        ], 200);
    }
}
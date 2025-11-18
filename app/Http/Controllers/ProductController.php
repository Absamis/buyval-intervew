<?php 

namespace App\Http\Controllers;

use App\Http\Requests\AddProductRequest;
use App\Models\Product;
use Illuminate\Http\Request;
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

    public function index(Request $request){
        $search = $request->input("search");
        $user = Auth::user();
        $resp = Product::where("user_id", $user->id)
        ->when($search, fn($q) => $q->where("name", "LIKE", "%$search%"))
        ->get();
        return response()->json([
            "message" => "Product fetched",
            "data" => $resp
        ]);
    }
}
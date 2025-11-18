<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function login(Request $request){
        $request->validate([
            "email" => ["required"],
            "password" => ["required"]
        ]);
        if(!Auth::attempt($request->all())){
            return response()->json(["message" => "Invalid login details"], 401);
        }
        $user = User::where("email", $request->email)->first();
        $token = $user->createToken("ne-dev")->plainTextToken;
        return response()->json([
            "token" => $token
        ]);
    }
}

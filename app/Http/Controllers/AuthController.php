<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\stock_manager;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function signup(Request $request){
        stock_manager::create([
            'username'=>$request->username,
            'password'=>$request->password,
        ]);
        return response()->json([
            "message"=>"Account created"
        ]);

    }
    public function  login(Request $request){
        $user=stock_manager::where(
            'username',$request->username
        )
        ->where ('password',$request->password)->first();
        if ($user){
            return response()->json([
                "message"=>"login success"
            ]);
        }
        return response()->json([
            "message"=>"Invalid login"
        ]);
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\stock;

class StockController extends Controller
{
    public function index(){
        return stock::all();
    }
    // create stock
    public function store(Request $request){
        $stock=stock::create([
            'product_name'=>$request->product_name,
            'quantity'=>$request->quantity,
            'price'=>$request->price
        ]);
        return response()->json([
            "message"=>"stock saved",
            "data"=>$stock
        ]);
    }
    // update stock
      public function update(Request $request,$id){
        $stock=stock::find($id);
        if(!$stock){
            return response()->json(["message"=>"stock not found",404]);
        }
        $stock=stock::update([
            'product_name'=>$request->product_name,
            'quantity'=>$request->quantity,
            'price'=>$request->price
        ]);
        return response()->json([
            "message"=>"stock updated"
        ]);
    }
    // stock delete
    public function destroy($id){
        $stock=stock::find($id);
        if(!$stock){
            return response()->json(["message"=>"stock not found",404]);
        }
        $stock->delete();
        return response()->json([
            "message"=>"stock deleted"
        ]);
    }
}
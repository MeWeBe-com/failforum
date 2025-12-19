<?php

namespace App\Http\Controllers;

use App\Models\TrendingKeywords;
use Illuminate\Http\Request;

class TrendingKeywordsController extends Controller
{
    //

    public function index(Request $request){
       
        $data['keywords'] = TrendingKeywords::all();
        
        return view('keywords.list',$data);
    }

    public function CreateKeyword($id = null){
       
        if(!empty($id)){
            $data['keywords'] = TrendingKeywords::where('id',$id)->first();
        }else{
            $data['keywords'] = "";
        }
        
        return view('keywords.create',$data);
    }

    public function StoreKeyword(Request $request){

        if(!empty($request->id)){

            $user = TrendingKeywords::where('id',$request->id)->first();
            $user->category_id = "29";
            $user->keywords = $request->keywords;

            $user->link = $request->link;
            $user->type = $request->type;

            
            $user->status = "0";

            $user->save();
       
        }else{
            $user = new TrendingKeywords;
            $user->category_id = "29";
            $user->keywords = $request->keywords;

            $user->link = $request->link;
            $user->type = $request->type;
            
            $user->status = "0";
            $user->save();
       
        }
        
        return redirect()->route('Keywords');
    }
    
     public function DeleteKeyword(Request $request,$id){
        $user = TrendingKeywords::where('id',$id)->delete();
        return redirect()->route('Keywords');
    }
}

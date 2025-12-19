<?php

namespace App\Http\Controllers;

use App\Models\Articles;
use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    //

    public function index(Request $request){
       
        $data['articles'] = Articles::orderBy('article_id','desc')->get();
        
        return view('articles.list',$data);
    }

    public function CreateArticle($id = null){
       
        if(!empty($id)){
            $data['articles'] = Articles::where('article_id',$id)->first();
        }else{
            $data['articles'] = "";
        }
        
        return view('articles.create',$data);
    }

    public function StoreArticle(Request $request){

        if(!empty($request->id)){

            $user = Articles::where('article_id',$request->id)->first();
            $user->keywords = $request->keywords;
            $user->status = $request->status;

            $user->save();
       
        }
        
        return redirect()->route('Articles');
    }

    public function ViewArticle(Request $request,$id){
       
        $data['article'] = Articles::where('article_id',$id)->first();
        
        return view('articles.view',$data);
    }

}

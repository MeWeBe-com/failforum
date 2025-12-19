<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //

    public function index(Request $request){
       
        $data['users'] = User::all();
        
        return view('Users.list',$data);
    }

    public function CreateUser($id = null){
       
        if(!empty($id)){
            $data['user'] = User::where('id',$id)->first();
        }else{
            $data['user'] = "";
        }
        
        return view('Users.create',$data);
    }

    public function StoreUser(Request $request){

        if(!empty($request->id)){

            $user = User::where('id',$request->id)->first();
            $user->name = $request->id;
            $user->email = $request->id;

            if(!empty($password)){
                $user->email = $request->id;
            }

            $user->status = $request->status;

            $user->save();
       
        }else{
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = $request->id;
            $user->status = $request->status;
            $user->save();
       
        }
        
        return redirect()->route('Users');
    }

    public function logout() {
        Auth::logout();
        return redirect('/login');
    }
}

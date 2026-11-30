<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminAuthController extends Controller
{
    public function login_form(){
       return view('dashboard.pages.login');
    }

    public function login_check(Request $request){
      if(Auth::guard('plain')->attempt($request->except('_token'))){
     return to_route('dashboard.index');
      }
      else{
        return to_route('dashboard.login');
      }
    }

    public function logout(){
          Auth::guard('plain')->logout();
          return to_route('dashboard.login');
    }
}

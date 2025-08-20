<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index (){
        return view('pages.login');
    }

    public  function login(Request $request){
        $validated = $request->validate([
            'email' => 'required|email',
            'password'=> 'required',
        ]);
        if(Auth::attempt($validated)){
            $request->session()->regenerate();
            return redirect()->route('admin');
        }
    }

    public function logout(Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}

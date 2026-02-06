<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    // Show page Singup
    public function showRegisterForm(){
        return view('auth.register');
    }

    // Register a new user
    public function register(Request $request){
        $request->validate([
        'name'=>'required|string|max:250',
        'email'=>'required|email|unique:users,email',
        'password'=>'required|string|min:6|confirmed',
    
        ]);

        $user=User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role'=>'passenger',

        ]);
       // take the user to login page
        return redirect()->route('login');
    }
}

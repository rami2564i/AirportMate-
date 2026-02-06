<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Testing\Fluent\Concerns\Has;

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



    // creat the function  login
    public function login(Request $request){
      // let's see if he add email and password

      $request->validate([
        'email'=>'reuired|email',
        'password'=>'required|string',

      ]);

      // let's if the email and password is corecct
      $user=User::where('email',$request->email)->first();
      if(!$user){
        return back()->withErrors(['email'=>'this email not found']);
      };
      if(!Hash::check($request->password,$user->password)){
        return back()->withErrors(['password'=>'this password incorect!!']);
      };
      // rigth now save object user in sission
      Auth::login($user);


      



    }

}

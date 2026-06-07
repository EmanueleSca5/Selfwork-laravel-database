<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function registerForm(){
        return view("register");
    }

    public function register(Request $request){
        $validateData = $request->validate([
            "name" => "required|string|max:255",
            "email" => "required|string|email|max:255|unique:users,email",
            "password" => "required|string|min:8|confirmed"
        ]);
        $user = User::create([
            "name" => $validateData["name"],
            "email" => $validateData["email"],
            "password" => Hash::make($validateData["password"]),
    
        ]);
    
        Auth::login($user);
    
        return redirect()->route("home")->with("success", "Registrazione avvenuta con successo");
    }

    public function loginForm(){
        return view("login");
    }


    public function login(Request $request){
        $credentials = $request->validate([
            "email" => "required|email",
            "password" => "required"
        ]);

        if (Auth::attempt($credentials)){
            $request->session()->regenerate();

            return redirect()->intended("/")->with("success", "login effettuato con successo");
        }

        return back()->withErrors([
            "email" => "Le credenziali fornite non sono corrette.",
        ])->onlyInput("email");
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect("/")->with("success", "Logout effettuato con successo");
    }
}


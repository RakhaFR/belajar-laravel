<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login()
    {
        return view("login");
    }

    public function register()
    {
        return view("register");
    }

    public function loginPost(Request $request)
    {
        $user = $request->validate([
            "email"=>"required|email",
            "password"=>"required"
        ]);

        if(Auth::attempt($user)) {
            return redirect()->route("genre.index")->with("success", "Login successful");
        } else {
            return back()->withErrors([
                "email"=>"Invalid email or password"
            ])->withInput();
            echo "Login failed";
        }
    }
}

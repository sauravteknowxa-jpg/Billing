<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class LoginController extends Controller


{

    public function showLogin()
    {
        return view('login');
    }




    public function login(Request $request)

            {
                $credentials = $request->only('email', 'password');

                if (Auth::attempt($credentials)) {
                    return redirect()->route('dashboard');
                }

                return back()->with('error', 'Invalid Credentials');
            }


    public function logout()
            {
                auth()->logout();
                return redirect('/login');
            }



}

    








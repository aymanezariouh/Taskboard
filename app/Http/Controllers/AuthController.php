<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function ShowLogin(){
        return view('pages.login');
    }
    public function Login(){
        
    }
}

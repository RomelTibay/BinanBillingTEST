<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController{
    public function Login() {

        return view('Login_view');
        
    }
}
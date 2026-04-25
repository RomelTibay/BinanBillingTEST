<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController{
    public function login() {

        return view('Login_view');

    }
}
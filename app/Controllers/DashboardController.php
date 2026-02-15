<?php

namespace App\Controllers;

use App\Models\UserModel;

class DashboardController extends BaseController
{

    public function user_dashboard(){
        return view('Dashboard/user_dashboard'); 
    }

    public function admin_dashboard (){
        return view('Dashboard/admin_dashboard'); 
    }

    public function users (){
        $model = new UserModel(); 
        $users = $model -> findAll(); 
        return view('Dashboard/users', ['users' => $users]); 
    }

}
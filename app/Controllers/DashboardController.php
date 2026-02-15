<?php

namespace App\Controllers;

use App\Models\UserModel;

class DashboardController extends BaseController
{

    public function user_dashboard (){
        $model = new UserModel(); 
        $users = $model -> findAll(); 
        return view('Dashboard/user_dashboard', ['users' => $users]); 
    }

   public function admin_dashboard()
    {
        if (session()->get('user_type') !== 'admin') {
            return redirect()->to('login');
        }

        $userModel = new UserModel();
        $data['users'] = $userModel->findAll();

        return view('admin_dashboard', $data);
    }

}
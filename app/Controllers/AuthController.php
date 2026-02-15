<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function register()
    {
        return view('register');
    }

    public function saveRegister()
    {
        $validation = \Config\Services::validation();

        $rules = [
            'username' => 'required|min_length[3]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]|max_length[12]'
        ];

        if (!$this->validate($rules)) {
            return redirect() ->back() ->withInput() ->with('validation', $this->validator);
        }

        $userModel = new UserModel();

        $userModel->save([
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->to('login')->with('success', 'Account created successfully! <br> You can login now.');
    }

    public function login()
    {
        return view('login');
    }

    public function checkLogin()
    {
        $session = session();
        $userModel = new UserModel();

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {

            $session->set([
                'user_id'    => $user['id'],
                'username' => $user['username'],
                'user_email' => $user['email'],
                'user_type'  => $user['user_type'], 
                'isLoggedIn' => true
            ]);

            if ($user['user_type'] == "user") {
                return redirect()->to("user_dashboard");
            } else if ($user['user_type'] == "admin") {
                return redirect()->to("admin_dashboard");
            }
        }

        return redirect()->back()->with('error', 'Invalid Username or Password');
    }


    public function logout()
    {
        session()->destroy();
        return redirect()->to(base_url());
    }
}

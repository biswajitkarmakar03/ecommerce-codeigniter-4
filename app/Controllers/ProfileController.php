<?php

namespace App\Controllers;

class ProfileController extends BaseController
{
    public function profile()
    {
        $session = session();
        
        if (!$session->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $model = new \App\Models\UserDetailsModel();

        $user_id = $session->get('user_id');

        $record = $model->where('user_id', $user_id)->first();

        return view('profile', [
            'record' => $record
        ]);
    }


    public function updateProfile()
    {
        $session = session();

        if (!$session->get('isLoggedIn')) {
            return redirect()->to('login');
        }

        $model = new \App\Models\UserDetailsModel();

        $user_id = $session->get('user_id');

        $data = [
            'country'           => $this->request->getPost('country'),
            'state'             => $this->request->getPost('state'),
            'district'          => $this->request->getPost('district'),
            'pincode'           => $this->request->getPost('pincode'),
            'mobile'            => $this->request->getPost('mobile'),
            'local_address'     => $this->request->getPost('local_address'),
            'permanent_address' => $this->request->getPost('permanent_address'),
        ];

        $existing = $model->where('user_id', $user_id)->first();

        if ($existing) {
            $data['id'] = $existing['id']; 
        } else {
            $data['user_id'] = $user_id;
        }

        $model->save($data);

        return redirect()->back()->with('success', 'Profile updated successfully');
    }
}

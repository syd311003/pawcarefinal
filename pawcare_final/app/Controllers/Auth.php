<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function login()
    {
        $session = session();
        $model = new UserModel();
        $email = $this->request->getVar('email');
        $password = (string)$this->request->getVar('password');

        $user = $model->where('email', $email)->first();
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $sessData = [
                    'id' => $user['id'],
                    'name' => $user['name'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'branch_id' => $user['branch_id'] ?? null,
                    'isLoggedIn' => TRUE
                ];
                $session->set($sessData);
                return redirect()->to('/dashboard');
            }
        }
        $session->setFlashdata('error', 'Email atau Password salah.');
        return redirect()->to('/auth');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/auth');
    }
}

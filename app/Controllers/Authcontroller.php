<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function index()
    {
        return view('v_login');
    }

    public function loginAction()
    {
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set(['id' => $user['id'], 'role' => $user['role'], 'isLoggedIn' => true]);
            return $user['role'] == 'admin' ? redirect()->to('/admin/dashboard') : redirect()->to('/');
        }
        return redirect()->back()->with('error', 'Login Gagal!');
    }
    public function logout()
    {
        
        session()->destroy();

        
        return redirect()->to('/login')->with('success', 'Anda berhasil logout!');
    }

    public function register()
    {
        return view('v_register');
    }

    public function registerAction()
    {
        $model = new UserModel();
        $model->save([
            'username' => $this->request->getPost('username'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'customer'
        ]);
        return redirect()->to('/login')->with('success', 'Berhasil Daftar!');
    }
}

<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\AdminModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('admin_id')) {
            return redirect()->to('/admin/dashboard');
        }

        return view('admin/login');
    }

    public function attemptLogin()
    {
        $email    = trim((string) $this->request->getPost('email'));
        $password = (string) $this->request->getPost('password');

        $admin = model(AdminModel::class)->where('email', $email)->first();
        if (! $admin || ! password_verify($password, $admin['password'])) {
            return redirect()->back()->with('error', 'Invalid email or password.')->withInput();
        }

        session()->set([
            'admin_id'    => $admin['id'],
            'admin_name'  => $admin['name'],
            'admin_email' => $admin['email'],
        ]);

        return redirect()->to('/admin/dashboard');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/admin/login');
    }
}

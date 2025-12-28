<?php

namespace App\Controllers;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/login');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }
        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'full_name' => 'required|min_length[3]|max_length[255]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'matches[password]',
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', [
                'validation' => $this->validator,
            ]);
        }

        $userModel = new \App\Models\UserModel();

        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'username' => explode('@', $this->request->getPost('email'))[0] . rand(100, 999), // Simple username generation
            'password_hash' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role' => 'donor', // Default role
        ];

        $userModel->save($data);

        // Optional: Auto login or redirect to login
        return redirect()->to('/login')->with('success', 'تم إنشاء الحساب بنجاح. يمكنك تسجيل الدخول الآن.');
    }

    public function attemptLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required',
        ];

        if (!$this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator,
            ]);
        }

        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new \App\Models\UserModel();
        $user = $userModel->where('email', $email)->first();

        if ($user) {
            if (password_verify($password, $user['password_hash'])) {
                $sessionData = [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'role' => $user['role'],
                    'full_name' => $user['full_name'],
                    'isLoggedIn' => true,
                ];

                session()->set($sessionData);

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    return redirect()->to('/dashboard/admin')->with('success', 'تم تسجيل الدخول بنجاح!');
                }

                // Redirect other users to home page
                return redirect()->to('/')->with('success', 'تم تسجيل الدخول بنجاح!');
            }
        }

        return redirect()->back()->withInput()->with('error', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}

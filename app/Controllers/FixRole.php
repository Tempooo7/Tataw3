<?php

namespace App\Controllers;

use App\Models\UserModel;

class FixRole extends BaseController
{
    public function index()
    {
        $userId = session()->get('id');

        if (!$userId) {
            return redirect()->to('/login')->with('error', 'Please login first');
        }

        $userModel = new UserModel();
        $userModel->update($userId, ['role' => 'admin']);

        // Update session
        session()->set('role', 'admin');

        return redirect()->to('/dashboard/admin')->with('success', 'تم ترقية حسابك إلى مدير بنجاح! (Your account has been promoted to Admin)');
    }
}

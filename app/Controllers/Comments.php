<?php

namespace App\Controllers;

use App\Models\CommentModel;

class Comments extends BaseController
{
    protected $commentModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
    }

    public function store()
    {
        // Check if user is logged in
        if (!session()->get('isLoggedIn')) {
            return redirect()->back()->with('error', 'يجب تسجيل الدخول لإضافة تعليق');
        }

        // Validation
        $rules = [
            'related_id' => 'required|numeric',
            'type' => 'required|in_list[campaign,volunteer]',
            'content' => 'required|min_length[3]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'الرجاء كتابة تعليق صحيح (على الأقل 3 أحرف)');
        }

        // Prepare comment data
        $data = [
            'user_id' => session()->get('id'),
            'related_id' => $this->request->getPost('related_id'),
            'type' => $this->request->getPost('type'),
            'content' => $this->request->getPost('content'),
            'status' => 'approved' // Auto-approve for now; change to 'pending' if manual moderation is needed
        ];

        // Save comment
        if ($this->commentModel->save($data)) {
            $type = $this->request->getPost('type');
            $relatedId = $this->request->getPost('related_id');
            
            // Redirect back to the appropriate page
            if ($type === 'campaign') {
                return redirect()->to(base_url('campaigns/' . $relatedId))->with('success', 'تم إضافة تعليقك بنجاح!');
            } else {
                return redirect()->back()->with('success', 'تم إضافة تعليقك بنجاح!');
            }
        }

        return redirect()->back()->with('error', 'حدث خطأ أثناء إضافة التعليق');
    }
}

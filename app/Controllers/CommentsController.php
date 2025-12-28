<?php

namespace App\Controllers;

use App\Models\CommentModel;

class CommentsController extends BaseController
{
    protected $commentModel;

    public function __construct()
    {
        $this->commentModel = new CommentModel();
    }

    public function store()
    {
        if (!session()->get('isLoggedIn')) {
            return redirect()->back()->with('error', 'يجب عليك تسجيل الدخول لإضافة تعليق');
        }

        $rules = [
            'related_id' => 'required|integer',
            'type'       => 'required|in_list[campaign,volunteer]',
            'content'    => 'required|min_length[3]',
            'rating'     => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'user_id'    => session()->get('id'),
            'related_id' => $this->request->getPost('related_id'),
            'type'       => $this->request->getPost('type'),
            'content'    => $this->request->getPost('content'),
            'rating'     => $this->request->getPost('rating'),
            'status'     => 'approved' // Auto-approve for now
        ];

        if ($this->commentModel->save($data)) {
            return redirect()->back()->with('success', 'تم إضافة تعليقك بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء إضافة التعليق');
    }
}

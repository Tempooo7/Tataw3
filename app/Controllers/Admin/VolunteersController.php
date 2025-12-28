<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class VolunteersController extends BaseController
{
    protected $applicationModel;

    public function __construct()
    {
        $this->applicationModel = new \App\Models\VolunteerApplicationModel();
    }

    /**
     * List all volunteers
     */
    public function index()
    {
        $applicationModel = new \App\Models\VolunteerApplicationModel();
        
        $volunteers = $applicationModel->select('volunteer_applications.*, users.full_name, users.username, users.email, users.phone, volunteer_opportunities.title as campaign_title, volunteer_applications.birth_certificate')
                                     ->join('users', 'users.id = volunteer_applications.user_id')
                                     ->join('volunteer_opportunities', 'volunteer_opportunities.id = volunteer_applications.opportunity_id')
                                     ->orderBy('volunteer_applications.created_at', 'DESC')
                                     ->paginate(10);

        return view('admin/volunteers/index', [
            'volunteers' => $volunteers,
            'pager' => $applicationModel->pager
        ]);
    }

    /**
     * Show create form
     */
    /**
     * Show create form - Disabled
     */
    public function create()
    {
        return redirect()->to('/admin/volunteers')->with('error', 'تم تعطيل هذه الخاصية');
    }

    /**
     * Store new volunteer - Disabled
     */
    public function store()
    {
        return redirect()->to('/admin/volunteers')->with('error', 'تم تعطيل هذه الخاصية');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $application = $this->applicationModel->select('volunteer_applications.*, users.full_name, users.username, users.email, users.phone, volunteer_opportunities.title as campaign_title')
                                            ->join('users', 'users.id = volunteer_applications.user_id')
                                            ->join('volunteer_opportunities', 'volunteer_opportunities.id = volunteer_applications.opportunity_id')
                                            ->find($id);

        if (!$application) {
            return redirect()->to('/admin/volunteers')->with('error', 'الطلب غير موجود');
        }

        return view('admin/volunteers/form', [
            'application' => $application,
            'action' => 'edit'
        ]);
    }

    /**
     * Update volunteer
     */
    public function update($id)
    {
        $application = $this->applicationModel->find($id);

        if (!$application) {
            return redirect()->to('/admin/volunteers')->with('error', 'الطلب غير موجود');
        }

        $rules = [
            'status' => 'required|in_list[pending,approved,rejected,completed]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'status' => $this->request->getPost('status'),
        ];

        if ($this->applicationModel->update($id, $data)) {
            return redirect()->to('/admin/volunteers')->with('success', 'تم تحديث حالة الطلب بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تحديث الحالة');
    }

    /**
     * Delete volunteer
     */
    public function delete($id)
    {
        $application = $this->applicationModel->find($id);

        if (!$application) {
            return redirect()->to('/admin/volunteers')->with('error', 'الطلب غير موجود');
        }

        if ($this->applicationModel->delete($id)) {
            return redirect()->to('/admin/volunteers')->with('success', 'تم حذف الطلب بنجاح!');
        }

        return redirect()->to('/admin/volunteers')->with('error', 'حدث خطأ أثناء حذف الطلب');
    }

    /**
     * Export all volunteers
     */
    public function export()
    {
        $volunteers = $this->applicationModel->select('volunteer_applications.*, users.full_name, users.username, users.email, volunteer_opportunities.title as campaign_title')
                                     ->join('users', 'users.id = volunteer_applications.user_id')
                                     ->join('volunteer_opportunities', 'volunteer_opportunities.id = volunteer_applications.opportunity_id')
                                     ->orderBy('volunteer_applications.created_at', 'DESC')
                                     ->findAll();

        $filename = 'volunteers_applications_' . date('Ymd') . '.csv';

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: text/csv; charset=UTF-8");

        $file = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 compatibility
        fputs($file, "\xEF\xBB\xBF");

        $header = ['ID', 'الاسم', 'البريد الإلكتروني', 'الفرصة التطوعية', 'الحالة', 'تاريخ التسجيل'];
        fputcsv($file, $header);

        foreach ($volunteers as $volunteer) {
            $row = [
                $volunteer['id'],
                $volunteer['full_name'],
                $volunteer['email'],
                $volunteer['campaign_title'],
                $volunteer['status'],
                $volunteer['created_at']
            ];
            fputcsv($file, $row);
        }

        fclose($file);
        exit;
    }
}

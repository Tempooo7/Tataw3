<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\VolunteerOpportunityModel;

class VolunteerOpportunitiesController extends BaseController
{
    protected $opportunityModel;

    public function __construct()
    {
        $this->opportunityModel = new VolunteerOpportunityModel();
    }

    public function index()
    {
        $opportunities = $this->opportunityModel->select('volunteer_opportunities.*, 
            (SELECT COUNT(*) FROM volunteer_applications 
             WHERE volunteer_applications.opportunity_id = volunteer_opportunities.id 
             AND volunteer_applications.status IN ("approved", "completed")) as volunteers_registered')
            ->orderBy('created_at', 'DESC')
            ->paginate(10);

        return view('admin/opportunities/index', [
            'opportunities' => $opportunities,
            'pager' => $this->opportunityModel->pager
        ]);
    }

    public function create()
    {
        return view('admin/opportunities/form', [
            'opportunity' => null,
            'action' => 'create'
        ]);
    }

    public function store()
    {
        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'location' => 'required|min_length[3]',
            'volunteers_needed' => 'required|integer|greater_than[0]',
            'status' => 'required|in_list[open,closed,cancelled]',
            'category' => 'required|max_length[100]',
            'image' => 'uploaded[image]|max_size[image,10240]|is_image[image]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('image');
        $imageName = $file->getRandomName();
        $file->move('uploads/opportunities', $imageName);

        $data = [
            'user_id' => session()->get('user_id') ?? 1, // Fallback to admin ID 1 if session not set
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'location' => $this->request->getPost('location'),
            'volunteers_needed' => $this->request->getPost('volunteers_needed'),
            'status' => $this->request->getPost('status'),
            'category' => $this->request->getPost('category'),
            'image' => 'uploads/opportunities/' . $imageName,
        ];

        if ($this->opportunityModel->save($data)) {
            return redirect()->to('/admin/opportunities')->with('success', 'تم إضافة الفرصة التطوعية بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء إضافة الفرصة');
    }

    public function edit($id)
    {
        $opportunity = $this->opportunityModel->find($id);

        if (!$opportunity) {
            return redirect()->to('/admin/opportunities')->with('error', 'الفرصة غير موجودة');
        }

        return view('admin/opportunities/form', [
            'opportunity' => $opportunity,
            'action' => 'edit'
        ]);
    }

    public function update($id)
    {
        $opportunity = $this->opportunityModel->find($id);

        if (!$opportunity) {
            return redirect()->to('/admin/opportunities')->with('error', 'الفرصة غير موجودة');
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'location' => 'required|min_length[3]',
            'volunteers_needed' => 'required|integer|greater_than[0]',
            'status' => 'required|in_list[open,closed,cancelled]',
            'category' => 'required|max_length[100]',
        ];

        if ($this->request->getFile('image')->isValid()) {
            $rules['image'] = 'uploaded[image]|max_size[image,10240]|is_image[image]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'location' => $this->request->getPost('location'),
            'volunteers_needed' => $this->request->getPost('volunteers_needed'),
            'status' => $this->request->getPost('status'),
            'category' => $this->request->getPost('category'),
        ];

        if ($this->request->getFile('image')->isValid()) {
            $file = $this->request->getFile('image');
            $imageName = $file->getRandomName();
            $file->move('uploads/opportunities', $imageName);
            $data['image'] = 'uploads/opportunities/' . $imageName;
        }

        if ($this->opportunityModel->update($id, $data)) {
            return redirect()->to('/admin/opportunities')->with('success', 'تم تحديث الفرصة بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تحديث الفرصة');
    }

    public function delete($id)
    {
        $opportunity = $this->opportunityModel->find($id);

        if (!$opportunity) {
            return redirect()->to('/admin/opportunities')->with('error', 'الفرصة غير موجودة');
        }

        if ($this->opportunityModel->delete($id)) {
            return redirect()->to('/admin/opportunities')->with('success', 'تم حذف الفرصة بنجاح!');
        }

        return redirect()->to('/admin/opportunities')->with('error', 'حدث خطأ أثناء حذف الفرصة');
    }
}

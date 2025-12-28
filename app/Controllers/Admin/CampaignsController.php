<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CampaignModel;

class CampaignsController extends BaseController
{
    protected $campaignModel;

    public function __construct()
    {
        $this->campaignModel = new CampaignModel();
    }

    /**
     * List all campaigns
     */
    public function index()
    {
        $campaigns = $this->campaignModel->orderBy('created_at', 'DESC')
                                        ->paginate(10);

        return view('admin/campaigns/index', [
            'campaigns' => $campaigns,
            'pager' => $this->campaignModel->pager
        ]);
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('admin/campaigns/form', [
            'campaign' => null,
            'action' => 'create'
        ]);
    }

    /**
     * Store new campaign
     */
    public function store()
    {
        // Check if POST size exceeded limit (which results in empty POST)
        if (empty($this->request->getPost()) && $this->request->getMethod() === 'post' && $_SERVER['CONTENT_LENGTH'] > 0) {
            $maxPostSize = ini_get('post_max_size');
            return redirect()->back()->withInput()->with('error', "حجم الملف المرفق كبير جداً. الحد الأقصى المسموح به هو $maxPostSize.");
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'goal_amount' => 'required|decimal|greater_than[0]',
            'location' => 'required|min_length[3]',
            'category' => 'required|max_length[100]',
            'image' => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,10240]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Generate slug
        helper('text');
        $slug = url_title($this->request->getPost('title'), '-', true);
        
        // Handle image upload
        $imagePath = null;
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/campaigns', $newName);
            $imagePath = 'uploads/campaigns/' . $newName;
        }

        $data = [
            'user_id' => session()->get('id') ?? 1,
            'title' => $this->request->getPost('title'),
            'slug' => $slug,
            'description' => $this->request->getPost('description'),
            'goal_amount' => $this->request->getPost('goal_amount'),
            'location' => $this->request->getPost('location'),
            'category' => $this->request->getPost('category'),
            'status' => $this->request->getPost('status') ?? 'pending',
            'start_date' => $this->request->getPost('start_date') ?: null,
            'end_date' => $this->request->getPost('end_date') ?: null,
            'image' => $imagePath,
            'current_amount' => 0
        ];

        if ($this->campaignModel->save($data)) {
            return redirect()->to('/admin/campaigns')->with('success', 'تم إنشاء الحملة بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء إنشاء الحملة');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $campaign = $this->campaignModel->find($id);

        if (!$campaign) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        return view('admin/campaigns/form', [
            'campaign' => $campaign,
            'action' => 'edit'
        ]);
    }

    /**
     * Update campaign
     */
    public function update($id)
    {
        $campaign = $this->campaignModel->find($id);

        if (!$campaign) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Check if POST size exceeded limit (which results in empty POST)
        if (empty($this->request->getPost()) && $this->request->getMethod() === 'post' && $_SERVER['CONTENT_LENGTH'] > 0) {
            $maxPostSize = ini_get('post_max_size');
            return redirect()->back()->withInput()->with('error', "حجم الملف المرفق كبير جداً. الحد الأقصى المسموح به هو $maxPostSize.");
        }

        $rules = [
            'title' => 'required|min_length[3]|max_length[255]',
            'description' => 'required|min_length[10]',
            'goal_amount' => 'required|decimal|greater_than[0]',
            'location' => 'required|min_length[3]',
            'category' => 'required|max_length[100]',
            'image' => 'if_exist|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png]|max_size[image,10240]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Handle image upload
        $imagePath = $campaign['image'];
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Delete old image if exists
            if ($campaign['image'] && file_exists(FCPATH . $campaign['image'])) {
                unlink(FCPATH . $campaign['image']);
            }
            
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/campaigns', $newName);
            $imagePath = 'uploads/campaigns/' . $newName;
        }

        $data = [
            'title' => $this->request->getPost('title'),
            'description' => $this->request->getPost('description'),
            'goal_amount' => $this->request->getPost('goal_amount'),
            'location' => $this->request->getPost('location'),
            'category' => $this->request->getPost('category'),
            'status' => $this->request->getPost('status'),
            'start_date' => $this->request->getPost('start_date') ?: null,
            'end_date' => $this->request->getPost('end_date') ?: null,
            'image' => $imagePath
        ];

        if ($this->campaignModel->update($id, $data)) {
            return redirect()->to('/admin/campaigns')->with('success', 'تم تحديث الحملة بنجاح!');
        }

        return redirect()->back()->withInput()->with('error', 'حدث خطأ أثناء تحديث الحملة');
    }

    /**
     * Delete campaign (soft delete)
     */
    public function delete($id)
    {
        $campaign = $this->campaignModel->find($id);

        if (!$campaign) {
            return redirect()->to('/admin/campaigns')->with('error', 'الحملة غير موجودة');
        }

        if ($this->campaignModel->delete($id)) {
            return redirect()->to('/admin/campaigns')->with('success', 'تم حذف الحملة بنجاح!');
        }

        return redirect()->to('/admin/campaigns')->with('error', 'حدث خطأ أثناء حذف الحملة');
    }

    /**
     * Export donors for a specific campaign
     */
    public function exportDonors($campaignId)
    {
        $donationModel = new \App\Models\DonationModel();
        $donations = $donationModel->where('campaign_id', $campaignId)
                                 ->join('users', 'users.id = donations.user_id', 'left')
                                 ->select('donations.*, users.username, users.email')
                                 ->findAll();

        $filename = 'donors_campaign_' . $campaignId . '_' . date('Ymd') . '.csv';

        header("Content-Description: File Transfer");
        header("Content-Disposition: attachment; filename=$filename");
        header("Content-Type: text/csv; charset=UTF-8");

        $file = fopen('php://output', 'w');

        // Add BOM for Excel UTF-8 compatibility
        fputs($file, "\xEF\xBB\xBF");

        $header = ['ID', 'المتبرع', 'البريد الإلكتروني', 'المبلغ', 'تاريخ التبرع'];
        fputcsv($file, $header);

        foreach ($donations as $donation) {
            $row = [
                $donation['id'],
                $donation['username'] ?? 'فاعل خير',
                $donation['email'] ?? '-',
                $donation['amount'],
                $donation['created_at']
            ];
            fputcsv($file, $row);
        }

        fclose($file);
        exit;
    }
}

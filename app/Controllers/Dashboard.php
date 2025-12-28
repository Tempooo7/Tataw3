<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function index()
    {
        // For now, default to user dashboard
        return redirect()->to('/dashboard/user');
    }

    public function user()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $donationModel = new \App\Models\DonationModel();
        $userModel = new \App\Models\UserModel();
        
        // Get user data
        $user = $userModel->find($userId);

        // Redirect admin to admin dashboard
        if ($user['role'] === 'admin') {
            return redirect()->to('/dashboard/admin');
        }
        
        // Get user's total donations
        $totalDonations = $donationModel->where('user_id', $userId)
                                        ->selectSum('amount')
                                        ->first()['amount'] ?? 0;
        
        // Get user's donation count
        $donationCount = $donationModel->where('user_id', $userId)->countAllResults();
        
        // Get recent donations
        $recentDonations = $donationModel->select('donations.*, campaigns.title as campaign_title')
                                         ->join('campaigns', 'campaigns.id = donations.campaign_id', 'left')
                                         ->where('donations.user_id', $userId)
                                         ->orderBy('donations.created_at', 'DESC')
                                         ->orderBy('donations.created_at', 'DESC')
                                         ->findAll(5);

        // Get donations by category for chart
        // Get donations by category for chart
        $donationsByCategory = $donationModel->select('campaigns.category, SUM(donations.amount) as total')
                                             ->join('campaigns', 'campaigns.id = donations.campaign_id', 'left')
                                             ->where('donations.user_id', $userId)
                                             ->groupBy('campaigns.category')
                                             ->findAll();

        // Get volunteer opportunities participated in
        $applicationModel = new \App\Models\VolunteerApplicationModel();
        $volunteerCount = $applicationModel->where('user_id', $userId)
                                         ->whereIn('status', ['approved', 'completed'])
                                         ->countAllResults();

        return view('dashboard/user', [
            'user' => $user,
            'totalDonations' => $totalDonations,
            'donationCount' => $donationCount,
            'recentDonations' => $recentDonations,
            'volunteerCount' => $volunteerCount,
            'certificates' => 0, // Placeholder for now
            'donationsByCategory' => $donationsByCategory
        ]);
    }

    public function uploadAvatar()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $validationRule = [
            'avatar' => [
                'rules' => 'uploaded[avatar]|is_image[avatar]|mime_in[avatar,image/jpg,image/jpeg,image/png]|max_size[avatar,2048]',
                'errors' => [
                    'uploaded' => 'Please select an image',
                    'is_image' => 'File must be an image',
                    'mime_in' => 'Only JPG, JPEG, and PNG allowed',
                    'max_size' => 'Maximum file size is 2MB'
                ]
            ]
        ];

        if (!$this->validate($validationRule)) {
            return redirect()->back()->with('error', 'Invalid image file');
        }

        $file = $this->request->getFile('avatar');
        if ($file->isValid() && !$file->hasMoved()) {
            $newName = $userId . '_' . time() . '.' . $file->getExtension();
            $file->move(FCPATH . 'uploads/avatars', $newName);

            // Update user avatar in database
            $userModel = new \App\Models\UserModel();
            $userModel->update($userId, ['avatar' => 'uploads/avatars/' . $newName]);

            // Update session
            session()->set('avatar', 'uploads/avatars/' . $newName);

            return redirect()->back()->with('success', 'Profile picture updated successfully!');
        }

        return redirect()->back()->with('error', 'Failed to upload image');
    }

    public function myDonations()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $donationModel = new \App\Models\DonationModel();
        
        // Get all user's donations with campaign details
        $donations = $donationModel->select('donations.*, campaigns.title as campaign_title, campaigns.image as campaign_image')
                                   ->join('campaigns', 'campaigns.id = donations.campaign_id', 'left')
                                   ->where('donations.user_id', $userId)
                                   ->orderBy('donations.created_at', 'DESC')
                                   ->paginate(10);

        $totalDonations = $donationModel->where('user_id', $userId)
                                        ->selectSum('amount')
                                        ->first()['amount'] ?? 0;

        return view('dashboard/my_donations', [
            'donations' => $donations,
            'pager' => $donationModel->pager,
            'totalDonations' => $totalDonations
        ]);
    }

    public function volunteerOpportunities()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $campaignModel = new \App\Models\CampaignModel();
        
        // Get active campaigns that need volunteers
        $opportunities = $campaignModel->where('status', 'active')
                                       ->orderBy('created_at', 'DESC')
                                       ->paginate(12);

        return view('dashboard/volunteer_opportunities', [
            'opportunities' => $opportunities,
            'pager' => $campaignModel->pager
        ]);
    }

    public function settings()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);

        return view('dashboard/settings', [
            'user' => $user
        ]);
    }

    public function updateSettings()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $rules = [
            'full_name' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'phone' => 'permit_empty|min_length[10]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new \App\Models\UserModel();
        $data = [
            'full_name' => $this->request->getPost('full_name'),
            'email' => $this->request->getPost('email'),
            'phone' => $this->request->getPost('phone')
        ];

        $userModel->update($userId, $data);

        // Update session
        session()->set('full_name', $data['full_name']);
        session()->set('email', $data['email']);

        return redirect()->back()->with('success', 'تم تحديث البيانات بنجاح!');
    }

    public function updatePassword()
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login');
        }

        $passwordRules = [
            'current_password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'كلمة المرور الحالية مطلوبة'
                ]
            ],
            'new_password' => [
                'rules' => 'required|min_length[6]',
                'errors' => [
                    'required' => 'كلمة المرور الجديدة مطلوبة',
                    'min_length' => 'كلمة المرور يجب أن تكون 6 أحرف على الأقل'
                ]
            ],
            'confirm_password' => [
                'rules' => 'required|matches[new_password]',
                'errors' => [
                    'required' => 'تأكيد كلمة المرور مطلوب',
                    'matches' => 'كلمة المرور غير متطابقة'
                ]
            ]
        ];

        if (!$this->validate($passwordRules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $userModel = new \App\Models\UserModel();
        $user = $userModel->find($userId);
        
        if (!password_verify($this->request->getPost('current_password'), $user['password_hash'])) {
            return redirect()->back()->with('error', 'كلمة المرور الحالية غير صحيحة');
        }

        $userModel->update($userId, [
            'password_hash' => password_hash($this->request->getPost('new_password'), PASSWORD_DEFAULT)
        ]);

        return redirect()->back()->with('success', 'تم تحديث كلمة المرور بنجاح!');
    }

    public function admin()
    {
        $userModel = new \App\Models\UserModel();
        $campaignModel = new \App\Models\CampaignModel();
        $donationModel = new \App\Models\DonationModel();
        $storyModel = new \App\Models\StoryModel();

        // Optimize: Get all stats in fewer queries
        $totalDonations = $donationModel->selectSum('amount')->first()['amount'] ?? 0;
        
        $applicationModel = new \App\Models\VolunteerApplicationModel();
        $totalVolunteers = $applicationModel->whereIn('status', ['approved', 'completed'])
                                          ->select('user_id')
                                          ->distinct()
                                          ->countAllResults();

        $activeCampaignsCount = $campaignModel->where('status', 'active')->countAllResults();
        
        // Fetch active campaigns (limit to 4 for dashboard)
        $activeCampaigns = $campaignModel->where('status', 'active')
                                         ->orderBy('created_at', 'DESC')
                                         ->findAll(4);

        // Fetch recent stories
        $recentStories = $storyModel->orderBy('created_at', 'DESC')
                                    ->findAll(4);

        // Fetch campaigns that reached their goal
        $completedCampaigns = $campaignModel->where('current_amount >=', 'goal_amount', false)
                                            ->orderBy('updated_at', 'DESC')
                                            ->findAll(5); // Show up to 5 completed campaigns

        // Fetch volunteer opportunities that reached their goal
        $opportunityModel = new \App\Models\VolunteerOpportunityModel();
        $completedOpportunities = $opportunityModel
            ->select('volunteer_opportunities.*, 
                (SELECT COUNT(*) FROM volunteer_applications 
                 WHERE volunteer_applications.opportunity_id = volunteer_opportunities.id 
                 AND volunteer_applications.status IN ("approved", "completed")) as volunteers_registered')
            ->where('status', 'open')
            ->having('volunteers_registered >=', 'volunteers_needed', false)
            ->orderBy('updated_at', 'DESC')
            ->findAll(5);

        return view('dashboard/admin', [
            'totalDonations' => $totalDonations,
            'totalVolunteers' => $totalVolunteers,
            'activeCampaignsCount' => $activeCampaignsCount,
            'activeCampaigns' => $activeCampaigns,
            'recentStories' => $recentStories,
            'completedCampaigns' => $completedCampaigns,
            'completedOpportunities' => $completedOpportunities
        ]);
    }
}

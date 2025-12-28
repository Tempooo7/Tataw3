<?php

namespace App\Controllers;

use App\Models\CampaignModel;
use App\Models\DonationModel;

class Campaigns extends BaseController
{
    protected $campaignModel;

    public function __construct()
    {
        $this->campaignModel = new CampaignModel();
    }

    public function index()
    {
        // Get filter parameters
        $category = $this->request->getGet('category');
        $sortBy = $this->request->getGet('sort_by');

        // Base query - Only show active campaigns that haven't reached their goal and not expired
        $query = $this->campaignModel
            ->where('status', 'active')
            ->where('current_amount < goal_amount')
            ->groupStart()
                ->where('end_date IS NULL')
                ->orWhere('end_date >=', date('Y-m-d H:i:s'))
            ->groupEnd();

        // Apply filters
        if (!empty($category)) {
            $query = $query->where('category', $category);
        }

        // Apply sorting
        if ($sortBy === 'most_funded') {
            $query = $query->orderBy('current_amount', 'DESC');
        } else {
            $query = $query->orderBy('created_at', 'DESC');
        }

        // Get campaigns with pagination
        $campaigns = $query->paginate(6);

        return view('campaigns', [
            'campaigns' => $campaigns,
            'pager' => $this->campaignModel->pager
        ]);
    }

    public function show($id = null)
    {
        $campaign = $this->campaignModel->find($id);

        if (!$campaign) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Ensure image path is properly set
        if (empty($campaign['image']) || $campaign['image'] === null) {
            $campaign['image'] = 'https://via.placeholder.com/1200x600?text=No+Image';
        }

        $commentModel = new \App\Models\CommentModel();
        $comments = $commentModel->getComments($id, 'campaign');

        return view('campaign_details', [
            'campaign' => $campaign,
            'comments' => $comments
        ]);
    }

    public function donate($id = null)
    {
        $campaign = $this->campaignModel->find($id);

        if (!$campaign) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $previousDonations = [];
        if (session()->get('id')) {
            $donationModel = new DonationModel();
            $previousDonations = $donationModel->where('user_id', session()->get('id'))
                                             ->where('campaign_id', $id)
                                             ->orderBy('created_at', 'DESC')
                                             ->findAll();
        }

        return view('campaign_donation', [
            'campaign' => $campaign,
            'previousDonations' => $previousDonations
        ]);
    }

    public function submitDonation()
    {
        // Check if user is logged in
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'يجب تسجيل الدخول أولاً للتبرع');
        }

        // Validation
        $rules = [
            'campaign_id' => 'required|numeric',
            'amount' => 'required|numeric|greater_than[0]'
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'الرجاء إدخال مبلغ صحيح');
        }

        $campaignId = $this->request->getPost('campaign_id');
        $amount = $this->request->getPost('amount');

        // Check campaign and validate against goal
        $campaign = $this->campaignModel->find($campaignId);
        if (!$campaign) {
            return redirect()->back()->with('error', 'الحملة غير موجودة');
        }

        // Calculate remaining amount needed
        $remainingAmount = $campaign['goal_amount'] - $campaign['current_amount'];
        
        if ($remainingAmount <= 0) {
            return redirect()->back()->with('error', 'هذه الحملة وصلت لهدفها المالي بالفعل');
        }

        if ($amount > $remainingAmount) {
            return redirect()->back()->withInput()->with('error', "المبلغ المتبقي للحملة هو {$remainingAmount} د.ل فقط. لا يمكن التبرع بأكثر من ذلك.");
        }

        $donationModel = new DonationModel();

        // Create donation record
        $donationData = [
            'user_id' => $userId,
            'campaign_id' => $campaignId,
            'amount' => $amount,
            'status' => 'completed', // In real app, this would be 'pending' until payment confirmation
            'transaction_id' => 'TXN-' . time() . '-' . rand(1000, 9999)
        ];

        $donationModel->save($donationData);

        // Save Card if requested
        $saveCard = $this->request->getPost('save_card');
        if ($saveCard && $this->request->getPost('card_number')) {
            $savedCardModel = new \App\Models\SavedCardModel();
            
            // Check if card already exists for this user (simple check by number)
            $existingCard = $savedCardModel->where('user_id', $userId)
                                          ->where('card_number', $this->request->getPost('card_number'))
                                          ->first();
            
            if (!$existingCard) {
                $savedCardModel->save([
                    'user_id' => $userId,
                    'card_holder' => $this->request->getPost('card_holder'),
                    'card_number' => $this->request->getPost('card_number'), // Note: In production, encrypt this!
                    'expiry' => $this->request->getPost('expiry'),
                    'card_type' => 'visa' // Default or detect from number
                ]);
            }
        }

        // Update campaign current_amount
        $campaign = $this->campaignModel->find($campaignId);
        if ($campaign) {
            $newAmount = $campaign['current_amount'] + $amount;
            $this->campaignModel->update($campaignId, [
                'current_amount' => $newAmount
            ]);

            // Check if goal reached
            if ($newAmount >= $campaign['goal_amount']) {
                // TODO: Notify Admin when notifications table is created
                // $notificationModel = new \App\Models\NotificationModel();
                // $adminId = 1; 
                // $notificationModel->save([
                //     'user_id' => $adminId,
                //     'title' => 'اكتمل هدف الحملة!',
                //     'message' => "الحملة '{$campaign['title']}' وصلت إلى هدفها المالي ({$campaign['goal_amount']} د.ل).",
                //     'type' => 'campaign_goal',
                //     'related_id' => $campaignId
                // ]);
            }
        }

        return redirect()->to('/campaigns/' . $campaignId)->with('success', 'شكراً لك! تم تسجيل تبرعك بنجاح');
    }
}


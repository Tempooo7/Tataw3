<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index(): string
    {
        $campaignModel = new \App\Models\CampaignModel();
        $userModel = new \App\Models\UserModel();
        $donationModel = new \App\Models\DonationModel();
        $storyModel = new \App\Models\StoryModel();

        $applicationModel = new \App\Models\VolunteerApplicationModel();

        // Fetch Stats
        $stats = [
            'campaigns' => $campaignModel->countAllResults(),
            'volunteers' => $applicationModel->whereIn('status', ['approved', 'completed'])->select('user_id')->distinct()->countAllResults(),
            'donors' => $donationModel->select('user_id')->distinct()->countAllResults()
        ];

        // Fetch Featured Campaigns (Active, limit 3)
        $campaigns = $campaignModel->where('status', 'active')
                                   ->orderBy('created_at', 'DESC')
                                   ->findAll(3);

        // Fetch Stories (Published, limit 2)
        $stories = $storyModel->where('published_at IS NOT NULL')
                              ->where('published_at <=', date('Y-m-d H:i:s'))
                              ->orderBy('published_at', 'DESC')
                              ->findAll(2);

        return view('home', [
            'stats' => $stats,
            'campaigns' => $campaigns,
            'stories' => $stories
        ]);
    }

    public function about()
    {
        return view('about');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }
}

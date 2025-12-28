<?php

namespace App\Controllers;

use App\Models\VolunteerOpportunityModel;

class Volunteers extends BaseController
{
    protected $volunteerModel;

    public function __construct()
    {
        $this->volunteerModel = new VolunteerOpportunityModel();
    }

    public function index()
    {
        // Get filter parameters
        $category = $this->request->getGet('category');
        $city = $this->request->getGet('city');

        // Base query with volunteer count
        $query = $this->volunteerModel
            ->select('volunteer_opportunities.*, 
                (SELECT COUNT(*) FROM volunteer_applications 
                 WHERE volunteer_applications.opportunity_id = volunteer_opportunities.id 
                 AND volunteer_applications.status IN ("approved", "completed")) as volunteers_registered')
            ->where('status', 'open')
            ->groupStart()
                ->where('end_date IS NULL')
                ->orWhere('end_date >=', date('Y-m-d H:i:s'))
            ->groupEnd()
            ->orderBy('created_at', 'DESC');

        // Apply category filter
        if (!empty($category)) {
            $query->where('category', $category);
        }

        if (!empty($city)) {
            $query->where('location', $city);
        }

        // Fetch more results to account for filtering
        $allOpportunities = $query->paginate(20);
        
        // Filter out full opportunities in PHP (where volunteers_registered >= volunteers_needed)
        $opportunities = array_filter($allOpportunities, function($opp) {
            return $opp['volunteers_registered'] < $opp['volunteers_needed'];
        });
        
        // Re-index array and limit to 6
        $opportunities = array_slice(array_values($opportunities), 0, 6);

        // Transform data for view compatibility if needed
        foreach ($opportunities as &$opp) {
            $opp['org'] = 'جمعية تطوع'; // Placeholder as DB doesn't have org name yet
            $opp['type'] = 'عام'; // Placeholder
            $opp['status'] = $opp['status'] === 'open' ? 'متاح' : 'مكتمل';
        }

        return view('volunteers', [
            'opportunities' => $opportunities,
            'pager' => $this->volunteerModel->pager
        ]);
    }

    public function join($id)
    {
        $userId = session()->get('id');
        if (!$userId) {
            return redirect()->to('/login')->with('error', 'يجب عليك تسجيل الدخول أولاً');
        }

        $applicationModel = new \App\Models\VolunteerApplicationModel();

        // Check if already applied
        $exists = $applicationModel->where('user_id', $userId)
                                   ->where('opportunity_id', $id)
                                   ->first();

        if ($exists) {
            return redirect()->back()->with('error', 'لقد قمت بالتسجيل في هذه الفرصة مسبقاً');
        }

        // Handle File Upload
        $file = $this->request->getFile('birth_certificate');
        $filePath = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $validationRule = [
                'birth_certificate' => [
                    'label' => 'شهادة الميلاد',
                    'rules' => 'uploaded[birth_certificate]|max_size[birth_certificate,5120]|ext_in[birth_certificate,pdf,jpg,jpeg,png]',
                ],
            ];

            if (!$this->validate($validationRule)) {
                return redirect()->back()->withInput()->with('error', $this->validator->getErrors()['birth_certificate']);
            }

            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/certificates', $newName);
            $filePath = 'uploads/certificates/' . $newName;
        }

        $data = [
            'user_id' => $userId,
            'opportunity_id' => $id,
            'status' => 'pending',
            'birth_certificate' => $filePath
        ];

        if ($applicationModel->save($data)) {
            return redirect()->to('/volunteers')->with('success', 'تم تسجيل طلب انضمامك بنجاح! سنتواصل معك قريباً.');
        }

        return redirect()->back()->with('error', 'حدث خطأ أثناء تسجيل الطلب');
    }

    public function show($id)
    {
        $opportunity = $this->volunteerModel->find($id);

        if (!$opportunity) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Transform data for view compatibility
        $opportunity['org'] = 'جمعية تطوع'; // Placeholder
        $opportunity['type'] = 'عام'; // Placeholder
        $opportunity['status'] = $opportunity['status'] === 'open' ? 'متاح' : 'مكتمل';

        $commentModel = new \App\Models\CommentModel();
        $reviews = $commentModel->getComments($id, 'volunteer');

        // Get registered volunteers count
        $applicationModel = new \App\Models\VolunteerApplicationModel();
        $registeredCount = $applicationModel->where('opportunity_id', $id)
                                          ->whereIn('status', ['approved', 'pending']) // Count pending as well or just approved? Usually approved. Let's count both for "registered" interest.
                                          ->countAllResults();

        return view('volunteer_details', [
            'opportunity' => $opportunity,
            'reviews' => $reviews,
            'registeredCount' => $registeredCount
        ]);
    }
}

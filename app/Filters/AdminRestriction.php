<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminRestriction implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();
        
        // Check if user is logged in and is an admin
        if ($session->get('isLoggedIn') && $session->get('role') === 'admin') {
            $segments = $request->getUri()->getSegments();
            $firstSegment = !empty($segments) ? $segments[0] : '';

            // Allowed first segments
            $allowed = ['dashboard', 'admin', 'logout', 'fix-role'];
            
            if (!in_array($firstSegment, $allowed)) {
                return redirect()->to('/dashboard/admin');
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do nothing here
    }
}

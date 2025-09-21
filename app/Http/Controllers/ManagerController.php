<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Controller;

class ManagerController extends Controller
{
    public function dashboard()
    {
        return view('manager.dashboard');
    }

    public function team()
    {
        $teamMembers = [
            [
                'id' => 1,
                'name' => 'Sarah Johnson',
                'title' => 'Senior Sales Rep',
                'email' => 'sarah.johnson@company.com',
                'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=10b981&color=fff',
                'progress' => 95,
                'courses_completed' => 8,
                'courses_in_progress' => 1,
                'compliance_status' => 'compliant',
                'last_activity' => '2024-11-12 14:30:00'
            ],
            [
                'id' => 2,
                'name' => 'Mike Chen',
                'title' => 'Account Manager',
                'email' => 'mike.chen@company.com',
                'avatar' => 'https://ui-avatars.com/api/?name=Mike+Chen&background=3b82f6&color=fff',
                'progress' => 78,
                'courses_completed' => 6,
                'courses_in_progress' => 2,
                'compliance_status' => 'compliant',
                'last_activity' => '2024-11-12 09:15:00'
            ],
            [
                'id' => 3,
                'name' => 'Lisa Rodriguez',
                'title' => 'Sales Coordinator',
                'email' => 'lisa.rodriguez@company.com',
                'avatar' => 'https://ui-avatars.com/api/?name=Lisa+Rodriguez&background=8b5cf6&color=fff',
                'progress' => 92,
                'courses_completed' => 7,
                'courses_in_progress' => 1,
                'compliance_status' => 'compliant',
                'last_activity' => '2024-11-12 16:45:00'
            ],
            [
                'id' => 4,
                'name' => 'David Wilson',
                'title' => 'Junior Sales Rep',
                'email' => 'david.wilson@company.com',
                'avatar' => 'https://ui-avatars.com/api/?name=David+Wilson&background=f97316&color=fff',
                'progress' => 45,
                'courses_completed' => 3,
                'courses_in_progress' => 2,
                'compliance_status' => 'non-compliant',
                'last_activity' => '2024-11-11 10:20:00'
            ]
        ];

        return view('manager.team', compact('teamMembers'));
    }

    public function progress()
    {
        $progressData = [
            'team_overview' => [
                'total_members' => session('user.team_size', 12),
                'completion_rate' => 87,
                'active_learners' => session('user.team_size', 12) - 2,
                'certificates_earned' => 34
            ],
            'course_progress' => [
                [
                    'course' => 'Data Security Fundamentals',
                    'assigned' => 12,
                    'completed' => 8,
                    'in_progress' => 3,
                    'not_started' => 1,
                    'due_date' => '2024-11-15'
                ],
                [
                    'course' => 'Workplace Harassment Prevention',
                    'assigned' => 12,
                    'completed' => 10,
                    'in_progress' => 2,
                    'not_started' => 0,
                    'due_date' => '2024-11-22'
                ],
                [
                    'course' => 'Financial Compliance',
                    'assigned' => 8,
                    'completed' => 6,
                    'in_progress' => 1,
                    'not_started' => 1,
                    'due_date' => '2024-12-01'
                ]
            ]
        ];

        return view('manager.progress', compact('progressData'));
    }
}
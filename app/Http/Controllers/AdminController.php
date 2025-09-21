<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Controller;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard');
    }

    public function users()
    {
        $users = [
            [
                'id' => 1,
                'name' => 'Jessica Williams',
                'email' => 'jessica.williams@company.com',
                'role' => 'user',
                'department' => 'Sales',
                'employee_id' => 'EMP001',
                'hire_date' => '2023-03-15',
                'courses_completed' => 8,
                'courses_in_progress' => 3,
                'compliance_status' => 'compliant',
                'last_login' => '2024-11-12 09:30:00',
                'avatar' => 'https://ui-avatars.com/api/?name=Jessica+Williams&background=8b5cf6&color=fff'
            ],
            [
                'id' => 2,
                'name' => 'Robert Davis',
                'email' => 'robert.davis@company.com',
                'role' => 'user',
                'department' => 'Engineering',
                'employee_id' => 'EMP002',
                'hire_date' => '2022-11-08',
                'courses_completed' => 12,
                'courses_in_progress' => 2,
                'compliance_status' => 'compliant',
                'last_login' => '2024-11-12 14:15:00',
                'avatar' => 'https://ui-avatars.com/api/?name=Robert+Davis&background=8b5cf6&color=fff'
            ],
            [
                'id' => 3,
                'name' => 'Emily Rodriguez',
                'email' => 'emily.rodriguez@company.com',
                'role' => 'manager',
                'department' => 'Sales',
                'employee_id' => 'MGR001',
                'hire_date' => '2021-06-20',
                'courses_completed' => 15,
                'courses_in_progress' => 1,
                'compliance_status' => 'compliant',
                'last_login' => '2024-11-12 16:45:00',
                'avatar' => 'https://ui-avatars.com/api/?name=Emily+Rodriguez&background=10b981&color=fff'
            ],
            [
                'id' => 4,
                'name' => 'David Wilson',
                'email' => 'david.wilson@company.com',
                'role' => 'user',
                'department' => 'Sales',
                'employee_id' => 'EMP003',
                'hire_date' => '2024-01-10',
                'courses_completed' => 3,
                'courses_in_progress' => 4,
                'compliance_status' => 'non-compliant',
                'last_login' => '2024-11-11 10:20:00',
                'avatar' => 'https://ui-avatars.com/api/?name=David+Wilson&background=f97316&color=fff'
            ]
        ];

        return view('admin.users', compact('users'));
    }

    public function courses()
    {
        $courses = [
            [
                'id' => 1,
                'title' => 'Data Security Fundamentals',
                'description' => 'Comprehensive training on data protection and cybersecurity best practices',
                'category' => 'Security',
                'duration' => '2.5 hours',
                'modules' => 5,
                'enrolled_count' => 2341,
                'completion_rate' => 98,
                'status' => 'active',
                'created_at' => '2024-01-15',
                'instructor' => 'Dr. Sarah Johnson'
            ],
            [
                'id' => 2,
                'title' => 'Workplace Harassment Prevention',
                'description' => 'Essential training on creating a respectful workplace environment',
                'category' => 'HR Compliance',
                'duration' => '1.5 hours',
                'modules' => 4,
                'enrolled_count' => 1987,
                'completion_rate' => 95,
                'status' => 'active',
                'created_at' => '2024-02-01',
                'instructor' => 'Michael Chen'
            ],
            [
                'id' => 3,
                'title' => 'Financial Compliance',
                'description' => 'Understanding financial regulations and compliance requirements',
                'category' => 'Finance',
                'duration' => '3 hours',
                'modules' => 6,
                'enrolled_count' => 1654,
                'completion_rate' => 92,
                'status' => 'active',
                'created_at' => '2024-02-15',
                'instructor' => 'Lisa Rodriguez'
            ],
            [
                'id' => 4,
                'title' => 'Health & Safety Protocols',
                'description' => 'Comprehensive workplace safety and health guidelines',
                'category' => 'Safety',
                'duration' => '2 hours',
                'modules' => 4,
                'enrolled_count' => 1432,
                'completion_rate' => 89,
                'status' => 'active',
                'created_at' => '2024-03-01',
                'instructor' => 'David Thompson'
            ]
        ];

        return view('admin.courses', compact('courses'));
    }

    public function quizzes()
    {
        $quizzes = [
            [
                'id' => 1,
                'title' => 'Data Security Assessment',
                'course' => 'Data Security Fundamentals',
                'questions' => 25,
                'time_limit' => 30,
                'passing_score' => 80,
                'attempts_allowed' => 3,
                'total_attempts' => 2156,
                'pass_rate' => 94,
                'status' => 'active',
                'created_at' => '2024-01-15'
            ],
            [
                'id' => 2,
                'title' => 'Harassment Prevention Quiz',
                'course' => 'Workplace Harassment Prevention',
                'questions' => 15,
                'time_limit' => 20,
                'passing_score' => 85,
                'attempts_allowed' => 2,
                'total_attempts' => 1834,
                'pass_rate' => 96,
                'status' => 'active',
                'created_at' => '2024-02-01'
            ],
            [
                'id' => 3,
                'title' => 'Financial Compliance Test',
                'course' => 'Financial Compliance',
                'questions' => 30,
                'time_limit' => 45,
                'passing_score' => 75,
                'attempts_allowed' => 3,
                'total_attempts' => 1523,
                'pass_rate' => 91,
                'status' => 'active',
                'created_at' => '2024-02-15'
            ]
        ];

        return view('admin.quizzes', compact('quizzes'));
    }

    public function assignments()
    {
        $assignments = [
            [
                'id' => 1,
                'course' => 'Data Security Fundamentals',
                'assigned_to' => 'All Sales Department',
                'assigned_count' => 45,
                'completed_count' => 38,
                'due_date' => '2024-11-15',
                'status' => 'active',
                'priority' => 'high',
                'assigned_by' => 'Sarah Johnson',
                'created_at' => '2024-10-15'
            ],
            [
                'id' => 2,
                'course' => 'Workplace Harassment Prevention',
                'assigned_to' => 'New Employees',
                'assigned_count' => 23,
                'completed_count' => 18,
                'due_date' => '2024-11-22',
                'status' => 'active',
                'priority' => 'medium',
                'assigned_by' => 'Emily Rodriguez',
                'created_at' => '2024-10-22'
            ],
            [
                'id' => 3,
                'course' => 'Financial Compliance',
                'assigned_to' => 'Finance Team',
                'assigned_count' => 12,
                'completed_count' => 12,
                'due_date' => '2024-11-01',
                'status' => 'completed',
                'priority' => 'high',
                'assigned_by' => 'Michael Chen',
                'created_at' => '2024-09-15'
            ]
        ];

        return view('admin.assignments', compact('assignments'));
    }

    public function reports()
    {
        $reportData = [
            'overview' => [
                'total_users' => 2847,
                'active_courses' => 156,
                'completion_rate' => 89.2,
                'certificates_issued' => 1293
            ],
            'compliance' => [
                'compliant_users' => 2654,
                'non_compliant_users' => 193,
                'compliance_rate' => 93.2,
                'overdue_assignments' => 47
            ],
            'engagement' => [
                'daily_active_users' => 1250,
                'weekly_active_users' => 2100,
                'average_session_time' => '45 minutes',
                'course_completion_time' => '3.2 days'
            ],
            'recent_reports' => [
                [
                    'name' => 'Monthly Compliance Report',
                    'type' => 'PDF',
                    'generated_at' => '2024-11-01',
                    'size' => '2.4 MB'
                ],
                [
                    'name' => 'User Progress Export',
                    'type' => 'CSV',
                    'generated_at' => '2024-10-28',
                    'size' => '856 KB'
                ],
                [
                    'name' => 'Course Analytics',
                    'type' => 'PDF',
                    'generated_at' => '2024-10-25',
                    'size' => '1.8 MB'
                ]
            ]
        ];

        return view('admin.reports', compact('reportData'));
    }
}
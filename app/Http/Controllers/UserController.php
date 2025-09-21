<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Controller;

class UserController extends Controller
{
    public function dashboard()
    {
        return view('user.dashboard');
    }

    public function courses()
    {
        $courses = [
            [
                'id' => 1,
                'title' => 'Data Security Fundamentals',
                'description' => 'Learn essential cybersecurity practices',
                'progress' => 68,
                'status' => 'in_progress',
                'modules' => 5,
                'completed_modules' => 3,
                'duration' => '2.5 hours',
                'due_date' => '2024-11-15',
                'instructor' => 'Dr. Sarah Johnson'
            ],
            [
                'id' => 2,
                'title' => 'Workplace Harassment Prevention',
                'description' => 'Creating a respectful workplace environment',
                'progress' => 45,
                'status' => 'in_progress',
                'modules' => 4,
                'completed_modules' => 2,
                'duration' => '1.5 hours',
                'due_date' => '2024-11-22',
                'instructor' => 'Michael Chen'
            ],
            [
                'id' => 3,
                'title' => 'Financial Compliance',
                'description' => 'Understanding financial regulations',
                'progress' => 100,
                'status' => 'completed',
                'modules' => 6,
                'completed_modules' => 6,
                'duration' => '3 hours',
                'completed_date' => '2024-10-28',
                'instructor' => 'Lisa Rodriguez'
            ],
            [
                'id' => 4,
                'title' => 'Health & Safety Protocols',
                'description' => 'Workplace safety guidelines',
                'progress' => 0,
                'status' => 'not_started',
                'modules' => 4,
                'completed_modules' => 0,
                'duration' => '2 hours',
                'due_date' => '2024-12-15',
                'instructor' => 'David Thompson'
            ]
        ];

        return view('user.courses', compact('courses'));
    }

    public function progress()
    {
        $progressData = [
            'overview' => [
                'courses_completed' => 12,
                'courses_in_progress' => 4,
                'certificates_earned' => 8,
                'learning_streak' => 15,
                'total_hours' => 45.5
            ],
            'monthly_progress' => [
                'January' => 1, 'February' => 2, 'March' => 3, 'April' => 4,
                'May' => 6, 'June' => 7, 'July' => 8, 'August' => 10,
                'September' => 11, 'October' => 12, 'November' => 12
            ],
            'recent_achievements' => [
                [
                    'title' => 'Financial Compliance Certificate',
                    'earned_date' => '2024-10-28',
                    'type' => 'certificate'
                ],
                [
                    'title' => '15-Day Learning Streak',
                    'earned_date' => '2024-11-10',
                    'type' => 'achievement'
                ],
                [
                    'title' => 'Data Security Module 3 Complete',
                    'earned_date' => '2024-11-08',
                    'type' => 'completion'
                ]
            ]
        ];

        return view('user.progress', compact('progressData'));
    }
}
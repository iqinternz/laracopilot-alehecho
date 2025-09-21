<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Controller;

class AuthController extends Controller
{
    private $users = [
        // Admin Users
        [
            'email' => 'admin@company.com',
            'password' => 'admin123',
            'role' => 'admin',
            'name' => 'Sarah Johnson',
            'title' => 'Learning Administrator',
            'department' => 'Human Resources',
            'avatar' => 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=3b82f6&color=fff'
        ],
        [
            'email' => 'lms.admin@company.com',
            'password' => 'lms123',
            'role' => 'admin',
            'name' => 'Michael Chen',
            'title' => 'Compliance Director',
            'department' => 'Compliance',
            'avatar' => 'https://ui-avatars.com/api/?name=Michael+Chen&background=3b82f6&color=fff'
        ],
        
        // Manager Users
        [
            'email' => 'manager@company.com',
            'password' => 'manager123',
            'role' => 'manager',
            'name' => 'Emily Rodriguez',
            'title' => 'Team Manager',
            'department' => 'Sales',
            'team_size' => 12,
            'avatar' => 'https://ui-avatars.com/api/?name=Emily+Rodriguez&background=10b981&color=fff'
        ],
        [
            'email' => 'dept.head@company.com',
            'password' => 'dept123',
            'role' => 'manager',
            'name' => 'David Thompson',
            'title' => 'Department Head',
            'department' => 'Engineering',
            'team_size' => 25,
            'avatar' => 'https://ui-avatars.com/api/?name=David+Thompson&background=10b981&color=fff'
        ],
        
        // Regular Users
        [
            'email' => 'user@company.com',
            'password' => 'user123',
            'role' => 'user',
            'name' => 'Jessica Williams',
            'title' => 'Sales Representative',
            'department' => 'Sales',
            'employee_id' => 'EMP001',
            'hire_date' => '2023-03-15',
            'avatar' => 'https://ui-avatars.com/api/?name=Jessica+Williams&background=8b5cf6&color=fff'
        ],
        [
            'email' => 'employee@company.com',
            'password' => 'emp123',
            'role' => 'user',
            'name' => 'Robert Davis',
            'title' => 'Software Developer',
            'department' => 'Engineering',
            'employee_id' => 'EMP002',
            'hire_date' => '2022-11-08',
            'avatar' => 'https://ui-avatars.com/api/?name=Robert+Davis&background=8b5cf6&color=fff'
        ]
    ];

    public function showLogin()
    {
        return view('auth.login', ['users' => $this->users]);
    }

    public function login(Request $request)
    {
        $email = $request->input('email');
        $password = $request->input('password');

        foreach ($this->users as $user) {
            if ($user['email'] === $email && $user['password'] === $password) {
                session([
                    'user_logged_in' => true,
                    'user' => $user,
                    'user_role' => $user['role']
                ]);

                // Role-based redirect
                switch ($user['role']) {
                    case 'admin':
                        return redirect()->route('admin.dashboard');
                    case 'manager':
                        return redirect()->route('manager.dashboard');
                    case 'user':
                        return redirect()->route('user.dashboard');
                }
            }
        }

        return back()->with('error', 'Invalid credentials. Please check the demo accounts below.');
    }

    public function logout()
    {
        session()->flush();
        return redirect()->route('login')->with('success', 'Successfully logged out.');
    }
}
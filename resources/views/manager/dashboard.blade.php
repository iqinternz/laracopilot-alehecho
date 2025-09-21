@extends('layouts.manager')

@section('title', 'Manager Dashboard')
@section('page-title', 'Team Overview')
@section('page-description', 'Monitor your team\'s training progress and compliance status')

@section('content')
<div class="space-y-6">
    <!-- Team Performance Metrics -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Team Completion Rate -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Team Completion</p>
                    <p class="text-3xl font-bold text-slate-800">87%</p>
                    <p class="text-sm text-green-600 mt-1">↗ +5% this week</p>
                </div>
                <div class="w-14 h-14 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Active Learners -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Active Learners</p>
                    <p class="text-3xl font-bold text-slate-800">{{ session('user.team_size', 12) - 2 }}</p>
                    <p class="text-sm text-blue-600 mt-1">of {{ session('user.team_size', 12) }} team members</p>
                </div>
                <div class="w-14 h-14 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Certificates Earned -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Certificates</p>
                    <p class="text-3xl font-bold text-slate-800">34</p>
                    <p class="text-sm text-purple-600 mt-1">+7 this month</p>
                </div>
                <div class="w-14 h-14 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Compliance Status -->
        <div class="bg-white rounded-2xl p-6 shadow-lg border border-slate-100 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-600">Compliance</p>
                    <p class="text-3xl font-bold text-slate-800">94%</p>
                    <p class="text-sm text-orange-600 mt-1">2 pending</p>
                </div>
                <div class="w-14 h-14 bg-orange-100 rounded-xl flex items-center justify-center">
                    <svg class="w-7 h-7 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.031 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Progress Overview -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Team Progress Chart -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-xl font-semibold text-slate-800">Team Progress Trends</h3>
                <select class="text-sm border border-slate-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option>Last 30 days</option>
                    <option>Last 3 months</option>
                    <option>This year</option>
                </select>
            </div>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 300px; min-width: 600px;">
                    <canvas id="teamProgressChart" width="600" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Course Distribution -->
        <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
            <h3 class="text-xl font-semibold text-slate-800 mb-6">Course Distribution</h3>
            <div class="w-full overflow-x-auto">
                <div style="width: 600px; height: 300px; min-width: 600px;">
                    <canvas id="courseDistributionChart" width="600" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Team Members Progress -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold text-slate-800">Team Members Progress</h3>
            <div class="flex space-x-2">
                <button class="text-sm bg-green-100 text-green-600 px-4 py-2 rounded-lg hover:bg-green-200 transition-colors duration-200">All Members</button>
                <button class="text-sm text-slate-600 hover:text-slate-800 px-4 py-2 rounded-lg hover:bg-slate-100 transition-colors duration-200">Behind Schedule</button>
            </div>
        </div>

        <div class="space-y-4">
            <!-- Team Member 1 -->
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-green-50 to-teal-50 rounded-xl border border-green-100">
                <div class="flex items-center space-x-4">
                    <img src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=10b981&color=fff" alt="Sarah Johnson" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-semibold text-slate-800">Sarah Johnson</p>
                        <p class="text-sm text-slate-600">Senior Sales Rep</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-800">95% Complete</p>
                        <div class="w-32 h-2 bg-slate-200 rounded-full mt-1">
                            <div class="progress-bar h-2 bg-gradient-to-r from-green-500 to-teal-600 rounded-full" data-progress="95"></div>
                        </div>
                    </div>
                    <div class="flex space-x-1">
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full" title="In Progress"></span>
                        <span class="w-3 h-3 bg-slate-300 rounded-full" title="Not Started"></span>
                    </div>
                </div>
            </div>

            <!-- Team Member 2 -->
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-blue-50 to-indigo-50 rounded-xl border border-blue-100">
                <div class="flex items-center space-x-4">
                    <img src="https://ui-avatars.com/api/?name=Mike+Chen&background=3b82f6&color=fff" alt="Mike Chen" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-semibold text-slate-800">Mike Chen</p>
                        <p class="text-sm text-slate-600">Account Manager</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-800">78% Complete</p>
                        <div class="w-32 h-2 bg-slate-200 rounded-full mt-1">
                            <div class="progress-bar h-2 bg-gradient-to-r from-blue-500 to-indigo-600 rounded-full" data-progress="78"></div>
                        </div>
                    </div>
                    <div class="flex space-x-1">
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full" title="In Progress"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full" title="In Progress"></span>
                        <span class="w-3 h-3 bg-slate-300 rounded-full" title="Not Started"></span>
                    </div>
                </div>
            </div>

            <!-- Team Member 3 -->
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-purple-50 to-pink-50 rounded-xl border border-purple-100">
                <div class="flex items-center space-x-4">
                    <img src="https://ui-avatars.com/api/?name=Lisa+Rodriguez&background=8b5cf6&color=fff" alt="Lisa Rodriguez" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-semibold text-slate-800">Lisa Rodriguez</p>
                        <p class="text-sm text-slate-600">Sales Coordinator</p>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-800">92% Complete</p>
                        <div class="w-32 h-2 bg-slate-200 rounded-full mt-1">
                            <div class="progress-bar h-2 bg-gradient-to-r from-purple-500 to-pink-600 rounded-full" data-progress="92"></div>
                        </div>
                    </div>
                    <div class="flex space-x-1">
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full" title="In Progress"></span>
                    </div>
                </div>
            </div>

            <!-- Team Member 4 -->
            <div class="flex items-center justify-between p-4 bg-gradient-to-r from-orange-50 to-red-50 rounded-xl border border-orange-100">
                <div class="flex items-center space-x-4">
                    <img src="https://ui-avatars.com/api/?name=David+Wilson&background=f97316&color=fff" alt="David Wilson" class="w-12 h-12 rounded-full">
                    <div>
                        <p class="font-semibold text-slate-800">David Wilson</p>
                        <p class="text-sm text-slate-600">Junior Sales Rep</p>
                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 mt-1">
                            Behind Schedule
                        </span>
                    </div>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="text-right">
                        <p class="text-sm font-medium text-slate-800">45% Complete</p>
                        <div class="w-32 h-2 bg-slate-200 rounded-full mt-1">
                            <div class="progress-bar h-2 bg-gradient-to-r from-orange-500 to-red-600 rounded-full" data-progress="45"></div>
                        </div>
                    </div>
                    <div class="flex space-x-1">
                        <span class="w-3 h-3 bg-green-500 rounded-full" title="Completed"></span>
                        <span class="w-3 h-3 bg-yellow-400 rounded-full" title="In Progress"></span>
                        <span class="w-3 h-3 bg-slate-300 rounded-full" title="Not Started"></span>
                        <span class="w-3 h-3 bg-slate-300 rounded-full" title="Not Started"></span>
                        <span class="w-3 h-3 bg-slate-300 rounded-full" title="Not Started"></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-6 flex justify-end">
            <button class="bg-gradient-to-r from-green-600 to-teal-600 hover:from-green-700 hover:to-teal-700 text-white px-6 py-3 rounded-xl font-semibold transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                View Detailed Report
            </button>
        </div>
    </div>

    <!-- Upcoming Deadlines -->
    <div class="bg-white rounded-2xl shadow-lg border border-slate-100 p-6">
        <h3 class="text-xl font-semibold text-slate-800 mb-6">Upcoming Deadlines</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Data Security Training</h4>
                    <span class="text-xs bg-red-100 text-red-700 px-2 py-1 rounded-full">Urgent</span>
                </div>
                <p class="text-sm text-slate-600 mb-3">3 team members need to complete</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-red-600">Due: Nov 15</span>
                    <span class="text-sm text-slate-500">2 days left</span>
                </div>
            </div>

            <div class="bg-gradient-to-r from-yellow-50 to-orange-50 border border-yellow-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Harassment Prevention</h4>
                    <span class="text-xs bg-yellow-100 text-yellow-700 px-2 py-1 rounded-full">Warning</span>
                </div>
                <p class="text-sm text-slate-600 mb-3">1 team member needs to complete</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-yellow-600">Due: Nov 22</span>
                    <span class="text-sm text-slate-500">9 days left</span>
                </div>
            </div>

            <div class="bg-gradient-to-r from-green-50 to-teal-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center justify-between mb-2">
                    <h4 class="font-semibold text-slate-800">Financial Compliance</h4>
                    <span class="text-xs bg-green-100 text-green-700 px-2 py-1 rounded-full">On Track</span>
                </div>
                <p class="text-sm text-slate-600 mb-3">All team members on schedule</p>
                <div class="flex items-center justify-between">
                    <span class="text-sm font-medium text-green-600">Due: Dec 1</span>
                    <span class="text-sm text-slate-500">18 days left</span>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Team Progress Chart
    const progressCtx = document.getElementById('teamProgressChart').getContext('2d');
    new Chart(progressCtx, {
        type: 'line',
        data: {
            labels: ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
            datasets: [{
                label: 'Team Completion %',
                data: [65, 72, 81, 87],
                borderColor: 'rgb(16, 185, 129)',
                backgroundColor: 'rgba(16, 185, 129, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    grid: {
                        color: 'rgba(0, 0, 0, 0.05)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Course Distribution Chart
    const distributionCtx = document.getElementById('courseDistributionChart').getContext('2d');
    new Chart(distributionCtx, {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'In Progress', 'Not Started', 'Overdue'],
            datasets: [{
                data: [60, 25, 10, 5],
                backgroundColor: [
                    'rgb(16, 185, 129)',
                    'rgb(251, 191, 36)',
                    'rgb(148, 163, 184)',
                    'rgb(239, 68, 68)'
                ],
                borderWidth: 0
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true
                    }
                }
            }
        }
    });
</script>
@endsection
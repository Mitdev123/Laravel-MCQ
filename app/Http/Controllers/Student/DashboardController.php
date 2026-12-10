<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Exam;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Total available examinations
        $examCount = Exam::where('status', true)->count();

        // Total examinations attempted by this student
        $attemptCount = Auth::user()
            ->attempts()
            ->count();

        // Completed examinations
        $completedCount = Auth::user()
            ->attempts()
            ->where('status', 'submitted')
            ->count();

        // Available examinations
        $exams = Exam::with('subject')
            ->where('status', true)
            ->latest()
            ->take(5)
            ->get();

        return view('student.dashboard', compact(
            'examCount',
            'attemptCount',
            'completedCount',
            'exams'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total'     => Student::count(),
            'male'      => Student::where('gender', 'male')->count(),
            'female'    => Student::where('gender', 'female')->count(),
            'active'    => Student::where('status', 'active')->count(),
            'inactive'  => Student::where('status', 'inactive')->count(),
            'graduated' => Student::where('status', 'graduated')->count(),
            'suspended' => Student::where('status', 'suspended')->count(),
        ];

        $recentStudents = Student::latest()->take(5)->get();

        $genderChart = [
            'male'   => $stats['male'],
            'female' => $stats['female'],
            'other'  => Student::where('gender', 'other')->count(),
        ];

        $monthlyAdmissions = Student::selectRaw('MONTH(admission_date) as month, COUNT(*) as count')
            ->whereYear('admission_date', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('count', 'month')
            ->toArray();

        $admissionsData = [];
        for ($i = 1; $i <= 12; $i++) {
            $admissionsData[] = $monthlyAdmissions[$i] ?? 0;
        }

        return view('dashboard', compact('stats', 'recentStudents', 'genderChart', 'admissionsData'));
    }
}
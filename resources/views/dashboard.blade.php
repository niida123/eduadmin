@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="page-header">
    <h1 class="page-title">Dashboard Overview</h1>
    <p class="page-breadcrumb">Welcome back, {{ auth()->user()->name }} — here's what's happening today.</p>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card primary">
            <div class="stat-icon primary"><i class="bi bi-people-fill"></i></div>
            <div class="stat-value">{{ number_format($stats['total']) }}</div>
            <div class="stat-label">Total Students</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card accent">
            <div class="stat-icon accent"><i class="bi bi-gender-male"></i></div>
            <div class="stat-value">{{ number_format($stats['male']) }}</div>
            <div class="stat-label">Male Students</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card warning">
            <div class="stat-icon warning"><i class="bi bi-gender-female"></i></div>
            <div class="stat-value">{{ number_format($stats['female']) }}</div>
            <div class="stat-label">Female Students</div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card success">
            <div class="stat-icon success"><i class="bi bi-person-check-fill"></i></div>
            <div class="stat-value">{{ number_format($stats['active']) }}</div>
            <div class="stat-label">Active Students</div>
        </div>
    </div>
</div>

{{-- Charts Row --}}
<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="content-card h-100">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Monthly Admissions ({{ date('Y') }})</h2>
            </div>
            <div class="content-card-body">
                <canvas id="admissionsChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="content-card h-100">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Gender Distribution</h2>
            </div>
            <div class="content-card-body">
                <canvas id="genderChart" height="180"></canvas>
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <div class="d-flex align-items-center gap-1 fs-12px">
                        <span style="width:10px;height:10px;background:#4f46e5;border-radius:3px;display:inline-block;"></span>
                        <span style="font-size:.78rem;">Male ({{ $genderChart['male'] }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:10px;height:10px;background:#06b6d4;border-radius:3px;display:inline-block;"></span>
                        <span style="font-size:.78rem;">Female ({{ $genderChart['female'] }})</span>
                    </div>
                    <div class="d-flex align-items-center gap-1">
                        <span style="width:10px;height:10px;background:#f59e0b;border-radius:3px;display:inline-block;"></span>
                        <span style="font-size:.78rem;">Other ({{ $genderChart['other'] }})</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Status Summary + Recent Students --}}
<div class="row g-3">
    <div class="col-lg-4">
        <div class="content-card h-100">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-activity text-primary me-2"></i>Status Breakdown</h2>
            </div>
            <div class="content-card-body">
                @php
                    $statusItems = [
                        ['label' => 'Active',    'key' => 'active',    'color' => '#10b981', 'bg' => 'rgba(16,185,129,.1)'],
                        ['label' => 'Inactive',  'key' => 'inactive',  'color' => '#64748b', 'bg' => 'rgba(100,116,139,.1)'],
                        ['label' => 'Graduated', 'key' => 'graduated', 'color' => '#4f46e5', 'bg' => 'rgba(79,70,229,.1)'],
                        ['label' => 'Suspended', 'key' => 'suspended', 'color' => '#ef4444', 'bg' => 'rgba(239,68,68,.1)'],
                    ];
                    $total = max($stats['total'], 1);
                @endphp
                @foreach($statusItems as $item)
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <div style="display:flex;align-items:center;gap:.5rem;font-size:.8rem;font-weight:600;">
                                <span style="width:8px;height:8px;background:{{ $item['color'] }};border-radius:50%;display:inline-block;"></span>
                                {{ $item['label'] }}
                            </div>
                            <span style="font-size:.78rem;font-weight:700;color:{{ $item['color'] }};">{{ $stats[$item['key']] }}</span>
                        </div>
                        <div style="background:#f1f5f9;border-radius:99px;height:6px;overflow:hidden;">
                            <div style="height:100%;border-radius:99px;background:{{ $item['color'] }};width:{{ round($stats[$item['key']] / $total * 100) }}%;transition:width .8s;"></div>
                        </div>
                    </div>
                @endforeach
                <div class="mt-4 pt-3" style="border-top:1px solid #f1f5f9;">
                    <a href="{{ route('students.index') }}" class="btn btn-primary-custom btn-sm w-100">
                        <i class="bi bi-arrow-right-circle me-1"></i>View All Students
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="content-card h-100">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-clock-history text-primary me-2"></i>Recent Students</h2>
                <a href="{{ route('students.index') }}" class="btn btn-sm" style="border:1px solid #e2e8f0;border-radius:8px;font-size:.78rem;color:#64748b;">View All</a>
            </div>
            <div class="table-responsive">
                <table class="table custom-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>ID</th>
                            <th>Gender</th>
                            <th>Status</th>
                            <th>Admitted</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentStudents as $student)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    @if($student->profile_photo && file_exists(storage_path('app/public/'.$student->profile_photo)))
                                        <img src="{{ asset('storage/'.$student->profile_photo) }}" class="student-avatar" alt="">
                                    @else
                                        <div class="student-avatar-placeholder">{{ substr($student->full_name,0,1) }}</div>
                                    @endif
                                    <div>
                                        <div style="font-weight:600;font-size:.875rem;">{{ $student->full_name }}</div>
                                        <div style="font-size:.73rem;color:#64748b;">{{ $student->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td><span style="font-family:'Space Mono',monospace;font-size:.75rem;color:#4f46e5;">{{ $student->student_id }}</span></td>
                            <td><span class="text-capitalize" style="font-size:.8rem;">{{ $student->gender }}</span></td>
                            <td>
                                <span class="badge bg-{{ $student->status_badge }}-subtle text-{{ $student->status_badge }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </td>
                            <td style="font-size:.8rem;color:#64748b;">{{ $student->admission_date->format('M d, Y') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No students yet</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const admissionsData = @json($admissionsData);
const genderData     = @json($genderChart);

// Monthly admissions chart
new Chart(document.getElementById('admissionsChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'],
        datasets: [{
            label: 'Admissions',
            data: admissionsData,
            backgroundColor: 'rgba(79,70,229,.15)',
            borderColor: '#4f46e5',
            borderWidth: 2,
            borderRadius: 8,
            borderSkipped: false,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        plugins: { legend: { display: false } },
        scales: {
            y: { beginAtZero: true, ticks: { stepSize: 1, font: { size: 11 } }, grid: { color: '#f1f5f9' } },
            x: { ticks: { font: { size: 11 } }, grid: { display: false } }
        }
    }
});

// Gender doughnut
new Chart(document.getElementById('genderChart'), {
    type: 'doughnut',
    data: {
        labels: ['Male', 'Female', 'Other'],
        datasets: [{
            data: [genderData.male, genderData.female, genderData.other],
            backgroundColor: ['#4f46e5', '#06b6d4', '#f59e0b'],
            borderWidth: 0,
            hoverOffset: 8,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: true,
        cutout: '65%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
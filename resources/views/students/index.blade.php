@extends('layouts.app')

@section('title', 'Students')
@section('page-title', 'Student Management')

@section('content')
<div class="page-header d-flex align-items-start justify-content-between flex-wrap gap-3">
    <div>
        <h1 class="page-title">All Students</h1>
        <p class="page-breadcrumb">Dashboard / Students</p>
    </div>
    <a href="{{ route('students.create') }}" class="btn btn-primary-custom">
        <i class="bi bi-person-plus-fill me-2"></i>Add Student
    </a>
</div>

{{-- Mini stat row --}}
<div class="row g-2 mb-4">
    @foreach([
        ['label' => 'Total',    'val' => $stats['total'],  'icon' => 'people-fill',       'c' => '#4f46e5'],
        ['label' => 'Male',     'val' => $stats['male'],   'icon' => 'gender-male',        'c' => '#06b6d4'],
        ['label' => 'Female',   'val' => $stats['female'], 'icon' => 'gender-female',      'c' => '#f59e0b'],
        ['label' => 'Active',   'val' => $stats['active'], 'icon' => 'person-check-fill',  'c' => '#10b981'],
    ] as $s)
    <div class="col-6 col-md-3">
        <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:.85rem 1rem;display:flex;align-items:center;gap:.75rem;">
            <div style="width:36px;height:36px;background:{{ $s['c'] }}1a;border-radius:9px;display:flex;align-items:center;justify-content:center;color:{{ $s['c'] }};font-size:1rem;flex-shrink:0;">
                <i class="bi bi-{{ $s['icon'] }}"></i>
            </div>
            <div>
                <div style="font-size:1.15rem;font-weight:800;font-family:'Space Mono',monospace;line-height:1;">{{ $s['val'] }}</div>
                <div style="font-size:.72rem;color:#64748b;font-weight:500;">{{ $s['label'] }}</div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Filters --}}
<div class="content-card mb-3">
    <div class="content-card-body py-3">
        <form method="GET" action="{{ route('students.index') }}" id="filterForm">
            <div class="row g-2 align-items-end">
                <div class="col-md-5">
                    <div class="search-input-wrap">
                        <i class="bi bi-search"></i>
                        <input type="text" name="search" class="form-control" placeholder="Search by name, ID, email, phone…"
                               value="{{ request('search') }}" autocomplete="off">
                    </div>
                </div>
                <div class="col-md-2">
                    <select name="gender" class="form-select">
                        <option value="">All Genders</option>
                        <option value="male"   {{ request('gender')=='male'   ? 'selected':'' }}>Male</option>
                        <option value="female" {{ request('gender')=='female' ? 'selected':'' }}>Female</option>
                        <option value="other"  {{ request('gender')=='other'  ? 'selected':'' }}>Other</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">All Status</option>
                        <option value="active"    {{ request('status')=='active'    ? 'selected':'' }}>Active</option>
                        <option value="inactive"  {{ request('status')=='inactive'  ? 'selected':'' }}>Inactive</option>
                        <option value="graduated" {{ request('status')=='graduated' ? 'selected':'' }}>Graduated</option>
                        <option value="suspended" {{ request('status')=='suspended' ? 'selected':'' }}>Suspended</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary-custom flex-fill">
                        <i class="bi bi-funnel-fill me-1"></i>Filter
                    </button>
                    <a href="{{ route('students.index') }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;">
                        <i class="bi bi-x-lg"></i>
                    </a>
                    <a href="{{ route('students.export-pdf') }}" target="_blank" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#ef4444;" title="Export PDF">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- Table --}}
<div class="content-card">
    <div class="content-card-header">
        <h2 class="content-card-title"><i class="bi bi-table text-primary me-2"></i>Students List</h2>
        <span class="badge" style="background:rgba(79,70,229,.1);color:#4f46e5;font-size:.75rem;">{{ $students->total() }} records</span>
    </div>
    <div class="table-responsive">
        <table class="table custom-table" id="studentsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student</th>
                    <th>Student ID</th>
                    <th>Gender</th>
                    <th>Phone</th>
                    <th>Admission</th>
                    <th>Status</th>
                    <th style="text-align:right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $i => $student)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $students->firstItem() + $i }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            @if($student->profile_photo && file_exists(storage_path('app/public/'.$student->profile_photo)))
                                <img src="{{ asset('storage/'.$student->profile_photo) }}" class="student-avatar" alt="">
                            @else
                                <div class="student-avatar-placeholder">{{ substr($student->full_name,0,1) }}</div>
                            @endif
                            <div>
                                <div style="font-weight:600;font-size:.875rem;">{{ $student->full_name }}</div>
                                <div style="font-size:.72rem;color:#94a3b8;">{{ $student->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td>
                        <span style="font-family:'Space Mono',monospace;font-size:.75rem;background:rgba(79,70,229,.08);color:#4f46e5;padding:.2em .5em;border-radius:6px;">
                            {{ $student->student_id }}
                        </span>
                    </td>
                    <td>
                        @php $gIcon = $student->gender === 'male' ? 'gender-male' : ($student->gender === 'female' ? 'gender-female' : 'gender-ambiguous'); @endphp
                        <span class="d-flex align-items-center gap-1" style="font-size:.8rem;text-transform:capitalize;">
                            <i class="bi bi-{{ $gIcon }}"></i>{{ $student->gender }}
                        </span>
                    </td>
                    <td style="font-size:.8rem;">{{ $student->phone_number }}</td>
                    <td style="font-size:.8rem;color:#64748b;">{{ $student->admission_date->format('M d, Y') }}</td>
                    <td>
                        <span class="badge bg-{{ $student->status_badge }}-subtle text-{{ $student->status_badge }}" style="text-transform:capitalize;">
                            {{ $student->status }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route('students.show', $student) }}" class="btn btn-action view" title="View">
                                <i class="bi bi-eye-fill"></i>
                            </a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-action edit" title="Edit">
                                <i class="bi bi-pencil-fill"></i>
                            </a>
                            <form id="delete-{{ $student->id }}" method="POST" action="{{ route('students.destroy', $student) }}">
                                @csrf @method('DELETE')
                                <button type="button" class="btn btn-action delete" title="Delete" onclick="confirmDelete('delete-{{ $student->id }}')">
                                    <i class="bi bi-trash-fill"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8">
                        <div style="text-align:center;padding:3rem;color:#94a3b8;">
                            <i class="bi bi-people" style="font-size:3rem;display:block;margin-bottom:1rem;"></i>
                            <div style="font-weight:600;font-size:.95rem;margin-bottom:.35rem;">No students found</div>
                            <div style="font-size:.8rem;">Try adjusting your search or filter criteria</div>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($students->hasPages())
    <div style="padding:1rem 1.5rem;border-top:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.5rem;">
        <div style="font-size:.78rem;color:#64748b;">
            Showing {{ $students->firstItem() }}–{{ $students->lastItem() }} of {{ $students->total() }} students
        </div>
        {{ $students->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
// Live search (AJAX)
let searchTimeout;
const searchInput = document.querySelector('input[name="search"]');
const genderSelect = document.querySelector('select[name="gender"]');
const statusSelect = document.querySelector('select[name="status"]');

function liveFilter() {
    clearTimeout(searchTimeout);
    searchTimeout = setTimeout(() => {
        document.getElementById('filterForm').submit();
    }, 400);
}

searchInput?.addEventListener('input', liveFilter);
genderSelect?.addEventListener('change', () => document.getElementById('filterForm').submit());
statusSelect?.addEventListener('change', () => document.getElementById('filterForm').submit());
</script>
@endpush
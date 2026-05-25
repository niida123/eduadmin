@extends('layouts.app')

@section('title', 'Edit Student')
@section('page-title', 'Edit Student')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
    <a href="{{ route('students.index') }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;padding:.4rem .7rem;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title">Edit Student</h1>
        <p class="page-breadcrumb">Dashboard / Students / {{ $student->full_name }}</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="content-card">
            <div class="content-card-header">
                <div class="d-flex align-items-center gap-2">
                    @if($student->profile_photo && file_exists(storage_path('app/public/'.$student->profile_photo)))
                        <img src="{{ asset('storage/'.$student->profile_photo) }}" class="student-avatar" alt="">
                    @else
                        <div class="student-avatar-placeholder">{{ substr($student->full_name,0,1) }}</div>
                    @endif
                    <div>
                        <h2 class="content-card-title">{{ $student->full_name }}</h2>
                        <div style="font-size:.72rem;font-family:'Space Mono',monospace;color:#4f46e5;">{{ $student->student_id }}</div>
                    </div>
                </div>
                <span class="badge bg-{{ $student->status_badge }}-subtle text-{{ $student->status_badge }}">{{ ucfirst($student->status) }}</span>
            </div>
            <div class="content-card-body">
                <form method="POST" action="{{ route('students.update', $student) }}" enctype="multipart/form-data" novalidate>
                    @csrf @method('PUT')
                    @include('students._form')
                    <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid #f1f5f9;">
                        <a href="{{ route('students.show', $student) }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;padding:.6rem 1.2rem;">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-check2-circle me-2"></i>Update Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
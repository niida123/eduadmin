@extends('layouts.app')

@section('title', 'Add Student')
@section('page-title', 'Add Student')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
    <a href="{{ route('students.index') }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;padding:.4rem .7rem;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title">Add New Student</h1>
        <p class="page-breadcrumb">Dashboard / Students / Add</p>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="content-card">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-person-plus-fill text-primary me-2"></i>Student Information</h2>
                <span class="badge" style="background:rgba(79,70,229,.1);color:#4f46e5;font-size:.72rem;">All fields with * are required</span>
            </div>
            <div class="content-card-body">
                <form method="POST" action="{{ route('students.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @include('students._form')
                    <div class="d-flex gap-2 justify-content-end mt-4 pt-3" style="border-top:1px solid #f1f5f9;">
                        <a href="{{ route('students.index') }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;padding:.6rem 1.2rem;">
                            Cancel
                        </a>
                        <button type="submit" class="btn btn-primary-custom px-4">
                            <i class="bi bi-check2-circle me-2"></i>Save Student
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
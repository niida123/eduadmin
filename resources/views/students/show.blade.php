@extends('layouts.app')

@section('title', $student->full_name)
@section('page-title', 'Student Profile')

@section('content')
<div class="page-header d-flex align-items-center gap-3">
    <a href="{{ route('students.index') }}" class="btn" style="border:1px solid #e2e8f0;border-radius:10px;color:#64748b;padding:.4rem .7rem;">
        <i class="bi bi-arrow-left"></i>
    </a>
    <div>
        <h1 class="page-title">Student Profile</h1>
        <p class="page-breadcrumb">Dashboard / Students / {{ $student->full_name }}</p>
    </div>
</div>

<div class="row g-3">
    {{-- Profile card --}}
    <div class="col-lg-4">
        <div class="content-card">
            <div class="content-card-body text-center py-4">
                @if($student->profile_photo && file_exists(storage_path('app/public/'.$student->profile_photo)))
                    <img src="{{ asset('storage/'.$student->profile_photo) }}" class="detail-photo mb-3" alt="">
                @else
                    <div class="detail-photo-placeholder mb-3 mx-auto">{{ substr($student->full_name,0,1) }}</div>
                @endif

                <h3 style="font-size:1.15rem;font-weight:800;margin-bottom:.2rem;">{{ $student->full_name }}</h3>
                <div style="font-size:.78rem;font-family:'Space Mono',monospace;color:#4f46e5;margin-bottom:.75rem;">{{ $student->student_id }}</div>

                <span class="badge bg-{{ $student->status_badge }}-subtle text-{{ $student->status_badge }}" style="font-size:.78rem;padding:.35em .8em;">
                    {{ ucfirst($student->status) }}
                </span>

                <div class="mt-4 d-flex gap-2 justify-content-center">
                    <a href="{{ route('students.edit', $student) }}" class="btn btn-primary-custom btn-sm">
                        <i class="bi bi-pencil-fill me-1"></i>Edit
                    </a>
                    <form id="delete-{{ $student->id }}" method="POST" action="{{ route('students.destroy', $student) }}">
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-sm" style="border:1px solid #fecaca;background:#fff5f5;color:#ef4444;border-radius:10px;"
                                onclick="confirmDelete('delete-{{ $student->id }}')">
                            <i class="bi bi-trash-fill me-1"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Quick stats --}}
        <div class="content-card mt-3">
            <div class="content-card-header">
                <h2 class="content-card-title" style="font-size:.85rem;"><i class="bi bi-info-circle text-primary me-2"></i>Quick Info</h2>
            </div>
            <div class="content-card-body">
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-calendar3 me-1"></i>Age</span>
                    <span class="info-value">{{ $student->age }} years</span>
                </div>
                <div class="info-row">
                    <span class="info-label"><i class="bi bi-gender-ambiguous me-1"></i>Gender</span>
                    <span class="info-value text-capitalize">{{ $student->gender }}</span>
                </div>
                <div class="info-row" style="margin-bottom:0;">
                    <span class="info-label"><i class="bi bi-calendar-check me-1"></i>Admitted</span>
                    <span class="info-value">{{ $student->admission_date->format('M d, Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Details --}}
    <div class="col-lg-8">
        <div class="content-card">
            <div class="content-card-header">
                <h2 class="content-card-title"><i class="bi bi-person-lines-fill text-primary me-2"></i>Personal Information</h2>
            </div>
            <div class="content-card-body">
                <div class="row g-4">
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Full Name</div>
                            <div style="font-weight:700;font-size:.95rem;">{{ $student->full_name }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Student ID</div>
                            <div style="font-weight:700;font-size:.95rem;font-family:'Space Mono',monospace;color:#4f46e5;">{{ $student->student_id }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Email Address</div>
                            <div style="font-weight:600;font-size:.875rem;word-break:break-all;">{{ $student->email }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Phone Number</div>
                            <div style="font-weight:600;font-size:.875rem;">{{ $student->phone_number }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Date of Birth</div>
                            <div style="font-weight:600;font-size:.875rem;">{{ $student->date_of_birth->format('F d, Y') }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Admission Date</div>
                            <div style="font-weight:600;font-size:.875rem;">{{ $student->admission_date->format('F d, Y') }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div style="background:#f8fafc;border-radius:12px;padding:1rem;">
                            <div style="font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#94a3b8;margin-bottom:.4rem;">Address</div>
                            <div style="font-weight:600;font-size:.875rem;line-height:1.6;">{{ $student->address }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Timeline / meta --}}
        <div class="content-card mt-3">
            <div class="content-card-header">
                <h2 class="content-card-title" style="font-size:.85rem;"><i class="bi bi-clock-history text-primary me-2"></i>Record Activity</h2>
            </div>
            <div class="content-card-body">
                <div class="d-flex gap-4 flex-wrap">
                    <div>
                        <div style="font-size:.72rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Created</div>
                        <div style="font-size:.875rem;font-weight:600;margin-top:.2rem;">{{ $student->created_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                    <div>
                        <div style="font-size:.72rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.06em;">Last Updated</div>
                        <div style="font-size:.875rem;font-weight:600;margin-top:.2rem;">{{ $student->updated_at->format('M d, Y \a\t h:i A') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
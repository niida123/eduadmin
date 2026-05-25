{{-- Reusable student form fields --}}
@php $isEdit = isset($student); @endphp

<div class="row g-3">
    {{-- Photo upload --}}
    <div class="col-12">
        <div class="d-flex align-items-center gap-3">
            <div class="photo-preview-wrap" id="photoPreviewWrap">
                @if($isEdit && $student->profile_photo && file_exists(storage_path('app/public/'.$student->profile_photo)))
                    <img src="{{ asset('storage/'.$student->profile_photo) }}" id="photoPreview" alt="Preview">
                @else
                    <span class="photo-placeholder" id="photoPlaceholder"><i class="bi bi-person-bounding-box"></i></span>
                    <img id="photoPreview" style="display:none;width:100%;height:100%;object-fit:cover;" alt="">
                @endif
            </div>
            <div>
                <label class="form-label">Profile Photo</label>
                <input type="file" name="profile_photo" id="profile_photo" class="form-control @error('profile_photo') is-invalid @enderror"
                       accept="image/jpeg,image/png,image/gif">
                <div class="form-text" style="font-size:.75rem;">JPG, PNG or GIF, max 2MB.</div>
                @error('profile_photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>
    </div>

    {{-- Student ID --}}
    <div class="col-md-4">
        <label class="form-label">Student ID <span class="text-danger">*</span></label>
        <input type="text" name="student_id" class="form-control @error('student_id') is-invalid @enderror"
               value="{{ old('student_id', $isEdit ? $student->student_id : $studentId ?? '') }}"
               placeholder="STU-2024-0001" required>
        @error('student_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Full Name --}}
    <div class="col-md-8">
        <label class="form-label">Full Name <span class="text-danger">*</span></label>
        <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror"
               value="{{ old('full_name', $isEdit ? $student->full_name : '') }}"
               placeholder="e.g. Emma Johnson" required>
        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Gender --}}
    <div class="col-md-4">
        <label class="form-label">Gender <span class="text-danger">*</span></label>
        <select name="gender" class="form-select @error('gender') is-invalid @enderror" required>
            <option value="">— Select —</option>
            @foreach(['male','female','other'] as $g)
                <option value="{{ $g }}" {{ old('gender', $isEdit ? $student->gender : '') == $g ? 'selected' : '' }}>
                    {{ ucfirst($g) }}
                </option>
            @endforeach
        </select>
        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Date of Birth --}}
    <div class="col-md-4">
        <label class="form-label">Date of Birth <span class="text-danger">*</span></label>
        <input type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
               value="{{ old('date_of_birth', $isEdit ? $student->date_of_birth->format('Y-m-d') : '') }}"
               max="{{ date('Y-m-d') }}" required>
        @error('date_of_birth')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Status --}}
    <div class="col-md-4">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select name="status" class="form-select @error('status') is-invalid @enderror" required>
            @foreach(['active','inactive','graduated','suspended'] as $s)
                <option value="{{ $s }}" {{ old('status', $isEdit ? $student->status : 'active') == $s ? 'selected' : '' }}>
                    {{ ucfirst($s) }}
                </option>
            @endforeach
        </select>
        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Email --}}
    <div class="col-md-6">
        <label class="form-label">Email Address <span class="text-danger">*</span></label>
        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
               value="{{ old('email', $isEdit ? $student->email : '') }}"
               placeholder="student@example.com" required>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Phone --}}
    <div class="col-md-6">
        <label class="form-label">Phone Number <span class="text-danger">*</span></label>
        <input type="text" name="phone_number" class="form-control @error('phone_number') is-invalid @enderror"
               value="{{ old('phone_number', $isEdit ? $student->phone_number : '') }}"
               placeholder="+1 (555) 000-0000" required>
        @error('phone_number')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Admission Date --}}
    <div class="col-md-6">
        <label class="form-label">Admission Date <span class="text-danger">*</span></label>
        <input type="date" name="admission_date" class="form-control @error('admission_date') is-invalid @enderror"
               value="{{ old('admission_date', $isEdit ? $student->admission_date->format('Y-m-d') : date('Y-m-d')) }}"
               required>
        @error('admission_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    {{-- Address --}}
    <div class="col-12">
        <label class="form-label">Address <span class="text-danger">*</span></label>
        <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                  rows="3" placeholder="Full address…" required>{{ old('address', $isEdit ? $student->address : '') }}</textarea>
        @error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
</div>

@push('scripts')
<script>
document.getElementById('profile_photo')?.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function(ev) {
        const preview = document.getElementById('photoPreview');
        const placeholder = document.getElementById('photoPlaceholder');
        preview.src = ev.target.result;
        preview.style.display = 'block';
        if (placeholder) placeholder.style.display = 'none';
    };
    reader.readAsDataURL(file);
});
</script>
@endpush
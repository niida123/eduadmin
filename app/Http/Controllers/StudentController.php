<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::query();

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('gender')) {
            $query->filterGender($request->gender);
        }

        if ($request->filled('status')) {
            $query->filterStatus($request->status);
        }

        $students = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total'    => Student::count(),
            'male'     => Student::where('gender', 'male')->count(),
            'female'   => Student::where('gender', 'female')->count(),
            'active'   => Student::where('status', 'active')->count(),
        ];

        return view('students.index', compact('students', 'stats'));
    }

    public function create()
    {
        $studentId = Student::generateStudentId();
        return view('students.create', compact('studentId'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id'    => 'required|string|unique:students,student_id',
            'full_name'     => 'required|string|max:255',
            'gender'        => 'required|in:male,female,other',
            'date_of_birth' => 'required|date|before:today',
            'address'       => 'required|string',
            'phone_number'  => 'required|string|max:20',
            'email'         => 'required|email|unique:students,email',
            'admission_date'=> 'required|date',
            'status'        => 'required|in:active,inactive,graduated,suspended',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            $path = $request->file('profile_photo')->store('students', 'public');
            $validated['profile_photo'] = $path;
        }

        Student::create($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully!');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id'    => ['required', 'string', Rule::unique('students', 'student_id')->ignore($student->id)],
            'full_name'     => 'required|string|max:255',
            'gender'        => 'required|in:male,female,other',
            'date_of_birth' => 'required|date|before:today',
            'address'       => 'required|string',
            'phone_number'  => 'required|string|max:20',
            'email'         => ['required', 'email', Rule::unique('students', 'email')->ignore($student->id)],
            'admission_date'=> 'required|date',
            'status'        => 'required|in:active,inactive,graduated,suspended',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('profile_photo')) {
            // Delete old photo
            if ($student->profile_photo) {
                Storage::disk('public')->delete($student->profile_photo);
            }
            $path = $request->file('profile_photo')->store('students', 'public');
            $validated['profile_photo'] = $path;
        }

        $student->update($validated);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully!');
    }

    public function destroy(Student $student)
    {
        if ($student->profile_photo) {
            Storage::disk('public')->delete($student->profile_photo);
        }

        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully!');
    }

    public function exportPdf()
    {
        $students = Student::all();
        return view('students.export-pdf', compact('students'));
    }

    public function ajaxSearch(Request $request)
    {
        $search = $request->get('search', '');
        $gender = $request->get('gender', '');
        $status = $request->get('status', '');

        $query = Student::query();

        if ($search) {
            $query->search($search);
        }
        if ($gender) {
            $query->filterGender($gender);
        }
        if ($status) {
            $query->filterStatus($status);
        }

        $students = $query->latest()->paginate(10);

        return response()->json([
            'data' => $students->items(),
            'total' => $students->total(),
            'current_page' => $students->currentPage(),
            'last_page' => $students->lastPage(),
        ]);
    }
}
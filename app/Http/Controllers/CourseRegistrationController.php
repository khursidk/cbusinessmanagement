<?php

namespace App\Http\Controllers;

use App\Models\CourseRegistration;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CourseRegistrationConfirmation;
use Illuminate\Support\Str;

class CourseRegistrationController extends Controller
{
    /**
     * Display a listing of the resource (Admin)
     */
    public function index(Request $request)
    {
        $query = CourseRegistration::query();

        // Filter by status
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }

        // Filter by course
        if ($request->has('course') && $request->course != 'all') {
            $query->where('course', $request->course);
        }

        // Filter by branch
        if ($request->has('branch') && $request->branch != 'all') {
            $query->where('branch', $request->branch);
        }

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('student_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%")
                  ->orWhere('reference_number', 'like', "%{$search}%");
            });
        }

        $registrations = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.course-registrations.index', compact('registrations'));
    }

    /**
     * Show the form for creating a new resource (Frontend)
     */
    public function create()
    {
        return view('frontend.course-registration');
    }

    /**
     * Store a newly created resource (Frontend submission)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:20',
            'age_class' => 'required|string|max:50',
            'course' => 'required|string|max:255',
            'branch' => 'required|string|max:255',
            'additional_info' => 'nullable|string|max:1000'
        ]);

        // Create registration
        $registration = CourseRegistration::create($validated);

        // Send confirmation email
        try {
            Mail::to($registration->email)->send(new CourseRegistrationConfirmation($registration));
        } catch (\Exception $e) {
            \Log::error('Failed to send confirmation email: ' . $e->getMessage());
        }

        return redirect()->route('course-registration.success')
            ->with('registration', $registration);
    }

    /**
     * Display the specified resource (Admin)
     */
    public function show($id)
    {
        $registration = CourseRegistration::findOrFail($id);
        return view('admin.course-registrations.show', compact('registration'));
    }

    /**
     * Show the form for editing the specified resource (Admin)
     */
    public function edit($id)
    {
        $registration = CourseRegistration::findOrFail($id);
        return view('admin.course-registrations.edit', compact('registration'));
    }

    /**
     * Update the specified resource in storage (Admin)
     */
    public function update(Request $request, $id)
    {
        $registration = CourseRegistration::findOrFail($id);

        $validated = $request->validate([
            'student_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'mobile' => 'required|string|max:10|min:10',
            'course' => 'required|string|max:255',
            'branch' => 'required|string|max:255',
            'age_class' => 'required|string|max:50',
            'additional_info' => 'nullable|string|max:1000',
            'status' => 'required|in:pending,contacted,joined,cancelled,waiting_list'
        ]);

        $registration->update($validated);

        return redirect()->route('course-registrations.index')
            ->with('success', 'Registration updated successfully!');
    }

    /**
     * Remove the specified resource from storage (Admin)
     */
    public function destroy($id)
    {
        $registration = CourseRegistration::findOrFail($id);
        $registration->delete();

        return redirect()->route('course-registrations.index')
            ->with('success', 'Registration deleted successfully!');
    }

    /**
     * Update status via AJAX
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,contacted,joined,cancelled,waiting_list'
        ]);

        $registration = CourseRegistration::findOrFail($id);
        $oldStatus = $registration->status;
        $registration->update(['status' => $request->status]);

        // Send email if status changed to contacted or joined
        if (in_array($request->status, ['contacted', 'joined']) && $oldStatus != $request->status) {
            try {
                Mail::to($registration->email)->send(new CourseRegistrationStatusUpdate($registration));
            } catch (\Exception $e) {
                \Log::error('Failed to send status update email: ' . $e->getMessage());
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully!',
            'status' => $request->status,
            'status_color' => $registration->status_color
        ]);
    }

    /**
     * Export registrations as CSV
     */
    public function export(Request $request)
    {
        $registrations = CourseRegistration::all();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="course-registrations-' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($registrations) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Reference', 'Name', 'Email', 'Mobile', 'Course', 'Branch', 'Age/Class', 'Status', 'Date']);

            foreach ($registrations as $reg) {
                fputcsv($file, [
                    $reg->id,
                    $reg->reference_number,
                    $reg->student_name,
                    $reg->email,
                    $reg->mobile,
                    $reg->course,
                    $reg->branch,
                    $reg->age_class,
                    ucfirst($reg->status),
                    $reg->created_at->format('Y-m-d H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    
    public function success()
    {
        if (!session()->has('registration')) {
            return redirect()->route('course-registration.create');
        }

        $registration = session('registration');
        return view('frontend.course-registration-success', compact('registration'));
    }
}
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\ServiceRequestFormRequest;
use App\Models\ServiceRequest;
use Illuminate\Http\RedirectResponse;
class ServiceRequestController extends Controller
{
      
   // app/Http/Controllers/ServiceRequestController.php

public function index(Request $request)
{
    $query = ServiceRequest::latest();

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    if ($request->filled('service')) {
        $query->where('service', $request->service);
    }

    $requests  = $query->paginate(15);
    $services  = ServiceRequest::distinct()->pluck('service');
    $stats     = [
        'total'     => ServiceRequest::count(),
        'pending'   => ServiceRequest::where('status', 'pending')->count(),
        'in_review' => ServiceRequest::where('status', 'in_review')->count(),
        'resolved'  => ServiceRequest::where('status', 'resolved')->count(),
    ];

    return view('admin.service-requests.index', compact('requests', 'services', 'stats'));
}

    /**
     * Store a new service request from the form
     */
    public function store(ServiceRequestFormRequest $request): RedirectResponse
    {
        ServiceRequest::create($request->validated());

        return redirect()->back()->with('success', 'Your service request has been submitted successfully! We will get back to you shortly.');
    }

    /**
     * Show a single service request (admin use)
     */
    public function show(ServiceRequest $serviceRequest)
    {
        return view('admin.service-requests.show', compact('serviceRequest'));
    }

    /**
     * Update status (admin use)
     */
    public function updateStatus(ServiceRequest $serviceRequest, string $status): RedirectResponse
    {
        $serviceRequest->update(['status' => $status]);
        return redirect()->back()->with('success', 'Status updated successfully.');
    }

    /**
     * Delete a service request (admin use)
     */
    public function destroy(ServiceRequest $serviceRequest): RedirectResponse
    {
        $serviceRequest->delete();
        return redirect()->route('admin.service-requests.index')->with('success', 'Request deleted.');
    }
}

@extends('layout.admin')

@section('title', 'Registration Details')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Registration Details</h1>
        <div class="d-flex">
            <a href="{{ route('course-registrations.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('course-registrations.edit', $registration->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit"></i> Edit
            </a>
            <form action="{{ route('course-registrations.destroy', $registration->id) }}" 
                  method="POST" 
                  class="d-inline"
                  onsubmit="return confirm('Are you sure you want to delete this registration?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row">
        <!-- Left Column: Registration Details -->
        <div class="col-lg-8">
            <!-- Registration Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Registration Information</h6>
                    <span class="badge bg-{{ $registration->status_color }} fs-6">
                        {{ ucfirst($registration->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <!-- Student Information -->
                        <div class="col-md-6 mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-user me-2"></i>Student Details
                            </h5>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Full Name</label>
                                <p class="fs-5 fw-bold">{{ $registration->student_name }}</p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Email Address</label>
                                <p>
                                    <a href="mailto:{{ $registration->email }}" class="text-decoration-none">
                                        <i class="fas fa-envelope me-2"></i>{{ $registration->email }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Mobile Number</label>
                                <p>
                                    <a href="tel:{{ $registration->mobile }}" class="text-decoration-none">
                                        <i class="fas fa-phone me-2"></i>{{ $registration->mobile }}
                                    </a>
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Age / Class Grade</label>
                                <p class="fs-5">{{ $registration->age_class }}</p>
                            </div>
                        </div>

                        <!-- Course Information -->
                        <div class="col-md-6 mb-4">
                            <h5 class="border-bottom pb-2 mb-3">
                                <i class="fas fa-book me-2"></i>Course Details
                            </h5>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Course Selected</label>
                                <p class="fs-5 fw-bold">
                                    {{ App\Models\CourseRegistration::getCourseOptions()[$registration->course] ?? $registration->course }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Branch/Location</label>
                                <p class="fs-5">
                                    {{ App\Models\CourseRegistration::getBranchOptions()[$registration->branch] ?? $registration->branch }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Reference Number</label>
                                <p class="fs-5 text-primary fw-bold">
                                    <i class="fas fa-hashtag me-2"></i>{{ $registration->reference_number }}
                                </p>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small mb-1">Registration Date</label>
                                <p>
                                    <i class="fas fa-calendar me-2"></i>
                                    {{ $registration->created_at->format('F d, Y \a\t h:i A') }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Information -->
                    @if($registration->additional_info)
                        <div class="mt-4 pt-3 border-top">
                            <h5 class="mb-3">
                                <i class="fas fa-info-circle me-2"></i>Additional Information
                            </h5>
                            <div class="p-3 bg-light rounded">
                                {!! nl2br(e($registration->additional_info)) !!}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

             
        </div>

        <!-- Right Column: Timeline & Actions -->
        <div class="col-lg-4">
            <!-- Timeline Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Registration Timeline</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item mb-4">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold">Registration Submitted</h6>
                                <p class="text-muted small mb-1">
                                    {{ $registration->created_at->format('M d, Y h:i A') }}
                                </p>
                                <p class="small">Student registered for the course</p>
                            </div>
                        </div>
                        
                        <div class="timeline-item mb-4">
                            <div class="timeline-marker bg-{{ $registration->status_color }}"></div>
                            <div class="timeline-content">
                                <h6 class="fw-bold">Current Status: {{ ucfirst($registration->status) }}</h6>
                                <p class="text-muted small mb-1">
                                    {{ $registration->updated_at->format('M d, Y h:i A') }}
                                </p>
                                <p class="small">
                                    @switch($registration->status)
                                        @case('pending')
                                            Awaiting review by admin
                                            @break
                                        @case('contacted')
                                            Student has been contacted
                                            @break
                                        @case('joined')
                                            Student has joined the course
                                            @break
                                        @case('cancelled')
                                            Registration was cancelled
                                            @break
                                        @case('waiting_list')
                                            Student is on waiting list
                                            @break
                                    @endswitch
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Actions</h6>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="mailto:{{ $registration->email }}?subject=Regarding Your Course Registration (Ref: {{ $registration->reference_number }})&body=Dear {{ $registration->student_name }},%0D%0A%0D%0A"
                           class="btn btn-primary mb-2">
                            <i class="fas fa-envelope me-2"></i>Send Email
                        </a>
                        
                        <button type="button" class="btn btn-success mb-2" onclick="copyReferenceNumber()">
                            <i class="fas fa-copy me-2"></i>Copy Reference No.
                        </button>
                        
                        <a href="tel:{{ $registration->mobile }}" class="btn btn-info mb-2">
                            <i class="fas fa-phone me-2"></i>Make Call
                        </a>
                        
                        
                    </div>
                </div>
            </div>

            <!-- Statistics Card -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Quick Stats</h6>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary mb-1">
                                    {{ \App\Models\CourseRegistration::where('course', $registration->course)->count() }}
                                </h4>
                                <small class="text-muted">Same Course</small>
                            </div>
                        </div>
                        <div class="col-6 mb-3">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary mb-1">
                                    {{ \App\Models\CourseRegistration::where('branch', $registration->branch)->count() }}
                                </h4>
                                <small class="text-muted">Same Branch</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary mb-1">
                                    {{ \App\Models\CourseRegistration::whereDate('created_at', $registration->created_at->toDateString())->count() }}
                                </h4>
                                <small class="text-muted">Same Day</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-light rounded">
                                <h4 class="text-primary mb-1">
                                    {{ \App\Models\CourseRegistration::where('status', $registration->status)->count() }}
                                </h4>
                                <small class="text-muted">Same Status</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Send Message Modal -->
<div class="modal fade" id="sendMessageModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Send SMS to {{ $registration->student_name }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="smsForm">
                    <div class="mb-3">
                        <label class="form-label">Mobile Number</label>
                        <input type="text" class="form-control" value="{{ $registration->mobile }}" readonly>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message Template</label>
                        <select class="form-select" id="templateSelect">
                            <option value="">Select template</option>
                            <option value="welcome">Welcome Message</option>
                            <option value="payment">Payment Reminder</option>
                            <option value="class">Class Schedule</option>
                            <option value="custom">Custom Message</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Message</label>
                        <textarea class="form-control" rows="4" id="messageText" 
                                  placeholder="Type your message here..."></textarea>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="sendSMS()">
                    <i class="fas fa-paper-plane me-2"></i>Send SMS
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Include Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status form submission
    const statusForm = document.getElementById('statusForm');
    const statusSelect = document.getElementById('statusSelect');
    
    statusForm.addEventListener('submit', function(e) {
        e.preventDefault();
        
        axios.patch(this.action, { status: statusSelect.value })
            .then(response => {
                showAlert('Status updated successfully!', 'success');
                
                // Update badge color
                const badge = document.querySelector('.card-header .badge');
                const statusColors = {
                    'pending': 'warning',
                    'contacted': 'info',
                    'joined': 'success',
                    'cancelled': 'danger',
                    'waiting_list': 'secondary'
                };
                
                const newStatus = statusSelect.value;
                const newColor = statusColors[newStatus] || 'secondary';
                
                // Remove all color classes
                badge.classList.remove('bg-warning', 'bg-info', 'bg-success', 'bg-danger', 'bg-secondary');
                // Add new color class
                badge.classList.add('bg-' + newColor);
                // Update badge text
                badge.textContent = newStatus.charAt(0).toUpperCase() + newStatus.slice(1);
                
                // Update timeline status
                const timelineStatus = document.querySelector('.timeline-content h6');
                timelineStatus.textContent = 'Current Status: ' + badge.textContent;
                
                // Update status description
                const statusDesc = document.querySelector('.timeline-content p.small');
                const descriptions = {
                    'pending': 'Awaiting review by admin',
                    'contacted': 'Student has been contacted',
                    'joined': 'Student has joined the course',
                    'cancelled': 'Registration was cancelled',
                    'waiting_list': 'Student is on waiting list'
                };
                statusDesc.textContent = descriptions[newStatus] || '';
                
                // Update timeline marker color
                const timelineMarker = document.querySelector('.timeline-item:last-child .timeline-marker');
                timelineMarker.classList.remove('bg-warning', 'bg-info', 'bg-success', 'bg-danger', 'bg-secondary');
                timelineMarker.classList.add('bg-' + newColor);
                
            })
            .catch(error => {
                console.error('Error:', error);
                showAlert('Error updating status!', 'danger');
            });
    });
    
    // Template select change
    const templateSelect = document.getElementById('templateSelect');
    const messageText = document.getElementById('messageText');
    
    templateSelect.addEventListener('change', function() {
        const templates = {
            'welcome': `Dear ${$registration->student_name},\n\nWelcome to ${config('app.name')}! Your registration (Ref: ${$registration->reference_number}) has been confirmed. We'll contact you soon regarding the next steps.\n\nBest regards,\n${config('app.name')} Team`,
            'payment': `Dear ${$registration->student_name},\n\nThis is a reminder for the course fee payment for ${App\Models\CourseRegistration::getCourseOptions()[$registration->course] ?? $registration->course}. Please complete the payment at your earliest convenience.\n\nRef: ${$registration->reference_number}\n\n${config('app.name')}`,
            'class': `Dear ${$registration->student_name},\n\nYour class for ${App\Models\CourseRegistration::getCourseOptions()[$registration->course] ?? $registration->course} will start on [Date] at [Time] at ${App\Models\CourseRegistration::getBranchOptions()[$registration->branch] ?? $registration->branch}.\n\nRef: ${$registration->reference_number}\n\n${config('app.name')}`
        };
        
        if (templates[this.value]) {
            messageText.value = templates[this.value];
        } else if (this.value === 'custom') {
            messageText.value = '';
        }
    });
});

function copyReferenceNumber() {
    const refNumber = '{{ $registration->reference_number }}';
    navigator.clipboard.writeText(refNumber)
        .then(() => showAlert('Reference number copied to clipboard!', 'success'))
        .catch(err => showAlert('Failed to copy!', 'danger'));
}

function sendSMS() {
    const mobile = '{{ $registration->mobile }}';
    const message = document.getElementById('messageText').value;
    
    if (!message.trim()) {
        showAlert('Please enter a message!', 'warning');
        return;
    }
    
    // In a real application, you would call your SMS API here
    console.log('Sending SMS to:', mobile);
    console.log('Message:', message);
    
    showAlert('SMS sent successfully!', 'success');
    
    // Close modal
    const modal = bootstrap.Modal.getInstance(document.getElementById('sendMessageModal'));
    modal.hide();
    
    // Reset form
    document.getElementById('templateSelect').value = '';
    document.getElementById('messageText').value = '';
}

function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
    alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050; min-width: 300px;';
    alertDiv.innerHTML = `
        ${message}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    `;
    
    document.body.appendChild(alertDiv);
    
    setTimeout(() => {
        alertDiv.remove();
    }, 3000);
}
</script>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
}

.timeline-marker {
    position: absolute;
    left: -30px;
    top: 0;
    width: 20px;
    height: 20px;
    border-radius: 50%;
}

.timeline-content {
    padding-bottom: 20px;
}

.timeline-item:last-child .timeline-content {
    padding-bottom: 0;
}

.badge {
    font-size: 0.9em;
    padding: 0.5em 1em;
}

.card-header {
    background-color: #f8f9fc;
}

.form-label.text-muted {
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}
</style>
@endsection
@extends('layout.admin')

@section('title', 'Course Registrations')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Course Registrations</h1>
        <div class="d-flex">
             
            <span class="badge bg-primary me-3 align-self-center">
                Total: {{ $registrations->total() }}
            </span>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="all">All Status</option>
                        @foreach(App\Models\CourseRegistration::getStatusOptions() as $value => $label)
                            <option value="{{ $value }}" {{ request('status') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Course</label>
                    <select name="course" class="form-select">
                        <option value="all">All Courses</option>
                        @foreach(App\Models\CourseRegistration::getCourseOptions() as $value => $label)
                            <option value="{{ $value }}" {{ request('course') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Branch</label>
                    <select name="branch" class="form-select">
                        <option value="all">All Branches</option>
                        @foreach(App\Models\CourseRegistration::getBranchOptions() as $value => $label)
                            <option value="{{ $value }}" {{ request('branch') == $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Search</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" 
                               placeholder="Search..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                        @if(request()->hasAny(['status', 'course', 'branch', 'search']))
                            <a href="{{ route('course-registrations.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Registrations Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Registrations</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>Sl No</th>
                            <th>Ref No.</th>
                            <th>Name</th>
                            <th>Contact</th>
                            <th>Course</th>
                            <th>Branch</th>
                            <th>Age/Class</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($registrations as $registration)
                            <tr><td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $registration->reference_number }}</strong>
                                    @if($registration->created_at->diffInHours() < 24)
                                        <span class="badge bg-danger ms-1">NEW</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $registration->student_name }}</strong>
                                </td>
                                <td>
                                    <div><a href="mailto:{{ $registration->email }}">{{ $registration->email }}</a></div>
                                    <small>{{ $registration->mobile }}</small>
                                </td>
                                <td>
                                    {{ App\Models\CourseRegistration::getCourseOptions()[$registration->course] ?? $registration->course }}
                                </td>
                                <td>
                                    {{ App\Models\CourseRegistration::getBranchOptions()[$registration->branch] ?? $registration->branch }}
                                </td>
                                <td>{{ $registration->age_class }}</td>
                                <td>
                                    <form action="{{ route('course-registrations.update-status', $registration->id) }}" 
                                          method="POST" class="status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm status-select" 
                                                data-registration-id="{{ $registration->id }}"
                                                style="width: auto; min-width: 130px;">
                                            @foreach(App\Models\CourseRegistration::getStatusOptions() as $value => $label)
                                                <option value="{{ $value }}" 
                                                        {{ $registration->status == $value ? 'selected' : '' }}
                                                        class="text-{{ $registration->getStatusColorAttribute() }}">
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $registration->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('course-registrations.show', $registration->id) }}" 
                                           class="btn btn-info btn-sm" 
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('course-registrations.edit', $registration->id) }}" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('course-registrations.destroy', $registration->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Delete this registration?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No registrations found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $registrations->links() }}
            </div>
        </div>
    </div>
</div>

<!-- Include Axios -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status change handler
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const registrationId = this.getAttribute('data-registration-id');
            const newStatus = this.value;
            const form = this.closest('form');
            
            axios.patch(form.action, { status: newStatus })
                .then(response => {
                    // Update row styling
                    const row = this.closest('tr');
                    
                    // Show success message
                    showAlert('Status updated successfully!', 'success');
                })
                .catch(error => {
                    console.error('Error:', error);
                    showAlert('Error updating status!', 'danger');
                });
        });
    });
    
    function showAlert(message, type) {
        const alertDiv = document.createElement('div');
        alertDiv.className = `alert alert-${type} alert-dismissible fade show position-fixed`;
        alertDiv.style.cssText = 'top: 20px; right: 20px; z-index: 1050;';
        alertDiv.innerHTML = `
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        
        document.body.appendChild(alertDiv);
        
        setTimeout(() => {
            alertDiv.remove();
        }, 3000);
    }
});
</script>

<style>
.status-select {
    cursor: pointer;
    transition: all 0.3s;
}

.status-select:hover {
    transform: scale(1.05);
}

.status-select option {
    font-weight: bold;
}

.btn-group .btn {
    margin-right: 5px;
}

.badge {
    font-size: 0.7em;
    padding: 0.25em 0.6em;
}
</style>
@endsection
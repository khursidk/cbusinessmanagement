@extends('layout.admin')

@section('title', 'Edit Registration')

@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Edit Registration</h1>
        <div class="d-flex">
            <a href="{{ route('course-registrations.index') }}" class="btn btn-secondary me-2">
                <i class="fas fa-arrow-left"></i> Back to List
            </a>
            <a href="{{ route('course-registrations.show', $registration->id) }}" class="btn btn-info">
                <i class="fas fa-eye"></i> View Details
            </a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        Edit Registration #{{ $registration->reference_number }}
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('course-registrations.update', $registration->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Student Information -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Full Name *</label>
                                <input type="text" name="student_name" 
                                       class="form-control @error('student_name') is-invalid @enderror"
                                       value="{{ old('student_name', $registration->student_name) }}" required>
                                @error('student_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Email Address *</label>
                                <input type="email" name="email" 
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $registration->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Mobile Number *</label>
                                <input type="tel" name="mobile" 
                                       class="form-control @error('mobile') is-invalid @enderror"
                                       value="{{ old('mobile', $registration->mobile) }}" required>
                                @error('mobile')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Age / Class Grade *</label>
                                <input type="text" name="age_class" 
                                       class="form-control @error('age_class') is-invalid @enderror"
                                       value="{{ old('age_class', $registration->age_class) }}" required>
                                @error('age_class')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Course Selection -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Course *</label>
                                <select name="course" class="form-select @error('course') is-invalid @enderror" required>
                                    <option value="" disabled>Select a course</option>
                                    @foreach(App\Models\CourseRegistration::getCourseOptions() as $value => $label)
                                        <option value="{{ $value }}" 
                                                {{ old('course', $registration->course) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('course')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Branch *</label>
                                <select name="branch" class="form-select @error('branch') is-invalid @enderror" required>
                                    <option value="" disabled>Select a branch</option>
                                    @foreach(App\Models\CourseRegistration::getBranchOptions() as $value => $label)
                                        <option value="{{ $value }}" 
                                                {{ old('branch', $registration->branch) == $value ? 'selected' : '' }}>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('branch')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Status -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Status *</label>
                                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                                    @foreach(App\Models\CourseRegistration::getStatusOptions() as $value => $label)
                                        <option value="{{ $value }}" 
                                                {{ old('status', $registration->status) == $value ? 'selected' : '' }}
                                                class="text-{{ App\Models\CourseRegistration::find($registration->id)->getStatusColorAttribute() }}">
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Reference Number</label>
                                <input type="text" class="form-control" 
                                       value="{{ $registration->reference_number }}" readonly>
                                <small class="text-muted">Auto-generated, cannot be changed</small>
                            </div>

                            <!-- Additional Information -->
                            <div class="col-12 mb-4">
                                <label class="form-label">Additional Information</label>
                                <textarea name="additional_info" 
                                          class="form-control @error('additional_info') is-invalid @enderror"
                                          rows="4">{{ old('additional_info', $registration->additional_info) }}</textarea>
                                @error('additional_info')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- Timestamps (Readonly) -->
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Registration Date</label>
                                <input type="text" class="form-control" 
                                       value="{{ $registration->created_at->format('Y-m-d H:i:s') }}" readonly>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="form-label">Last Updated</label>
                                <input type="text" class="form-control" 
                                       value="{{ $registration->updated_at->format('Y-m-d H:i:s') }}" readonly>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <button type="reset" class="btn btn-secondary">
                                <i class="fas fa-redo me-2"></i>Reset
                            </button>
                            <div>
                                <a href="{{ route('course-registrations.show', $registration->id) }}" 
                                   class="btn btn-outline-secondary me-2">
                                    Cancel
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-2"></i>Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="card border-danger shadow">
                <div class="card-header bg-danger text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-exclamation-triangle me-2"></i>Danger Zone
                    </h6>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-4">
                        Once you delete a registration, there is no going back. Please be certain.
                    </p>
                    <form action="{{ route('course-registrations.destroy', $registration->id) }}" 
                          method="POST" 
                          onsubmit="return confirm('Are you absolutely sure? This action cannot be undone!')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash me-2"></i>Delete This Registration
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.form-label {
    font-weight: 500;
    color: #495057;
}

.card-header {
    background-color: #f8f9fc;
}

input[readonly], textarea[readonly] {
    background-color: #f8f9fa;
    cursor: not-allowed;
}

.border-danger {
    border-width: 2px;
}
</style>
@endsection
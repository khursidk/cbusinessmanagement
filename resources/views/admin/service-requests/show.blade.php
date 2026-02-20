@extends('layout.admin')

@section('title', 'Service Request Detail')

@section('content')
<div class="row gy-4">

    {{-- Left: Request Details --}}
    <div class="col-lg-8">
        <div class="card h-100 p-0 radius-12">
            <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center justify-content-between">
                <h6 class="text-lg fw-semibold mb-0">Request Details</h6>
                <a href="{{ route('admin.service-requests.index') }}" class="btn btn-sm btn-outline-secondary radius-8">
                    <iconify-icon icon="ep:arrow-left" class="me-1"></iconify-icon> Back
                </a>
            </div>
            <div class="card-body p-24">

                {{-- Name & Email --}}
                <div class="row gy-3 mb-24">
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Full Name</p>
                        <p class="fw-semibold text-primary-light mb-0">
                            {{ $serviceRequest->first_name }} {{ $serviceRequest->last_name }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Email Address</p>
                        <a href="mailto:{{ $serviceRequest->email }}" class="fw-semibold text-primary-600 mb-0">
                            {{ $serviceRequest->email }}
                        </a>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Phone Number</p>
                        <p class="fw-semibold text-primary-light mb-0">
                            {{ $serviceRequest->phone ?? '—' }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Requested Service</p>
                        <span class="bg-success-focus text-success-main px-16 py-6 rounded-pill fw-medium text-sm">
                            {{ $serviceRequest->service }}
                        </span>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Submitted On</p>
                        <p class="fw-semibold text-primary-light mb-0">
                            {{ $serviceRequest->created_at->format('d M Y, h:i A') }}
                        </p>
                    </div>
                    <div class="col-sm-6">
                        <p class="text-secondary-light text-sm mb-4">Current Status</p>
                        @if($serviceRequest->status === 'pending')
                            <span class="bg-warning-focus text-warning-main px-16 py-6 rounded-pill fw-medium text-sm">Pending</span>
                        @elseif($serviceRequest->status === 'in_review')
                            <span class="bg-info-focus text-info-main px-16 py-6 rounded-pill fw-medium text-sm">In Review</span>
                        @else
                            <span class="bg-success-focus text-success-main px-16 py-6 rounded-pill fw-medium text-sm">Resolved</span>
                        @endif
                    </div>
                </div>

                {{-- Message --}}
                <div>
                    <p class="text-secondary-light text-sm mb-8">Message</p>
                    <div class="bg-neutral-50 radius-8 p-16 border">
                        <p class="mb-0 text-primary-light">
                            {{ $serviceRequest->message ?? 'No message provided.' }}
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Right: Actions --}}
    <div class="col-lg-4">

        {{-- Update Status Card --}}
        <div class="card p-0 radius-12 mb-24">
            <div class="card-header border-bottom bg-base py-16 px-24">
                <h6 class="text-md fw-semibold mb-0">Update Status</h6>
            </div>
            <div class="card-body p-24 d-flex flex-column gap-12">
                <form action="{{ route('admin.service-requests.updateStatus', [$serviceRequest, 'pending']) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="btn w-100 {{ $serviceRequest->status === 'pending' ? 'btn-warning' : 'btn-outline-warning' }} radius-8">
                        <iconify-icon icon="solar:clock-circle-outline" class="me-1"></iconify-icon>
                        Mark as Pending
                    </button>
                </form>
                <form action="{{ route('admin.service-requests.updateStatus', [$serviceRequest, 'in_review']) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="btn w-100 {{ $serviceRequest->status === 'in_review' ? 'btn-info' : 'btn-outline-info' }} radius-8">
                        <iconify-icon icon="solar:eye-outline" class="me-1"></iconify-icon>
                        Mark as In Review
                    </button>
                </form>
                <form action="{{ route('admin.service-requests.updateStatus', [$serviceRequest, 'resolved']) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="btn w-100 {{ $serviceRequest->status === 'resolved' ? 'btn-success' : 'btn-outline-success' }} radius-8">
                        <iconify-icon icon="solar:check-circle-outline" class="me-1"></iconify-icon>
                        Mark as Resolved
                    </button>
                </form>
            </div>
        </div>

        {{-- Quick Contact Card --}}
        <div class="card p-0 radius-12 mb-24">
            <div class="card-header border-bottom bg-base py-16 px-24">
                <h6 class="text-md fw-semibold mb-0">Quick Contact</h6>
            </div>
            <div class="card-body p-24 d-flex flex-column gap-12">
                <a href="mailto:{{ $serviceRequest->email }}"
                   class="btn btn-outline-primary radius-8 w-100">
                    <iconify-icon icon="solar:letter-outline" class="me-1"></iconify-icon>
                    Send Email
                </a>
                @if($serviceRequest->phone)
                <a href="tel:{{ $serviceRequest->phone }}"
                   class="btn btn-outline-success radius-8 w-100">
                    <iconify-icon icon="solar:phone-outline" class="me-1"></iconify-icon>
                    Call Now
                </a>
                @endif
            </div>
        </div>

        {{-- Danger Zone --}}
        <div class="card p-0 radius-12 border border-danger-main">
            <div class="card-header border-bottom bg-base py-16 px-24">
                <h6 class="text-md fw-semibold mb-0 text-danger">Danger Zone</h6>
            </div>
            <div class="card-body p-24">
                <form action="{{ route('admin.service-requests.destroy', $serviceRequest) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to permanently delete this request?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-danger radius-8 w-100">
                        <iconify-icon icon="mingcute:delete-2-line" class="me-1"></iconify-icon>
                        Delete Request
                    </button>
                </form>
            </div>
        </div>

    </div>
</div>
@endsection
@extends('layout.admin')

@section('title', 'Service Requests')

@section('content')
<div class="card h-100 p-0 radius-12">
    <div class="card-header border-bottom bg-base py-16 px-24 d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center flex-wrap gap-3">
            <h6 class="text-lg fw-semibold mb-0">Service Requests</h6>
        </div>
        <div class="d-flex align-items-center flex-wrap gap-3">
            {{-- Status Filter --}}
            <form method="GET" action="{{ route('admin.service-requests.index') }}" class="d-flex gap-2">
                <select name="status" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="pending"   {{ request('status') == 'pending'   ? 'selected' : '' }}>Pending</option>
                    <option value="in_review" {{ request('status') == 'in_review' ? 'selected' : '' }}>In Review</option>
                    <option value="resolved"  {{ request('status') == 'resolved'  ? 'selected' : '' }}>Resolved</option>
                </select>
                <select name="service" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                    <option value="">All Services</option>
                    @foreach($services as $service)
                        <option value="{{ $service }}" {{ request('service') == $service ? 'selected' : '' }}>{{ $service }}</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    {{-- Stats Row --}}
    <div class="row g-0 border-bottom">
        <div class="col-4 border-end py-16 px-24 text-center">
            <p class="text-secondary-light text-sm mb-1">Total</p>
            <h5 class="fw-bold text-primary-600">{{ $stats['total'] }}</h5>
        </div>
        <div class="col-4 border-end py-16 px-24 text-center">
            <p class="text-secondary-light text-sm mb-1">Pending</p>
            <h5 class="fw-bold text-warning-600">{{ $stats['pending'] }}</h5>
        </div>
        <div class="col-4 py-16 px-24 text-center">
            <p class="text-secondary-light text-sm mb-1">Resolved</p>
            <h5 class="fw-bold text-success-600">{{ $stats['resolved'] }}</h5>
        </div>
    </div>

    <div class="card-body p-24">
        <div class="table-responsive scroll-sm">
            <table class="table bordered-table sm-table mb-0" id="serviceRequestTable">
                <thead>
                    <tr>
                        <th scope="col">#</th>
                        <th scope="col">Name</th>
                        <th scope="col">Email</th>
                        <th scope="col">Phone</th>
                        <th scope="col">Service</th>
                        <th scope="col">Status</th>
                        <th scope="col">Date</th>
                        <th scope="col" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $req)
                    <tr>
                        <td>{{ $loop->iteration + (($requests->currentPage() - 1) * $requests->perPage()) }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="w-32-px h-32-px rounded-circle bg-primary-100 d-flex align-items-center justify-content-center text-primary-600 fw-semibold text-sm">
                                    {{ strtoupper(substr($req->first_name, 0, 1)) }}
                                </div>
                                <span class="fw-medium">{{ $req->first_name }} {{ $req->last_name }}</span>
                            </div>
                        </td>
                        <td>{{ $req->email }}</td>
                        <td>{{ $req->phone ?? '—' }}</td>
                        <td>
                            <span class="bg-success-focus text-success-main px-12 py-4 rounded-pill fw-medium text-sm">
                                {{ $req->service }}
                            </span>
                        </td>
                        <td>
                            @if($req->status === 'pending')
                                <span class="bg-warning-focus text-warning-main px-12 py-4 rounded-pill fw-medium text-sm">Pending</span>
                            @elseif($req->status === 'in_review')
                                <span class="bg-info-focus text-info-main px-12 py-4 rounded-pill fw-medium text-sm">In Review</span>
                            @else
                                <span class="bg-success-focus text-success-main px-12 py-4 rounded-pill fw-medium text-sm">Resolved</span>
                            @endif
                        </td>
                        <td>{{ $req->created_at->format('d M Y') }}</td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <a href="{{ route('admin.service-requests.show', $req) }}"
                                   class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-flex align-items-center justify-content-center"
                                   title="View">
                                    <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                                </a>
                                <form action="{{ route('admin.service-requests.destroy', $req) }}" method="POST"
                                      onsubmit="return confirm('Delete this service request?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-flex align-items-center justify-content-center border-0"
                                        title="Delete">
                                        <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-40">
                            <iconify-icon icon="solar:inbox-out-line" class="text-4xl text-secondary-light mb-2 d-block"></iconify-icon>
                            <p class="text-secondary-light mb-0">No service requests found.</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mt-24">
            <span class="text-secondary-light text-sm">
                Showing {{ $requests->firstItem() ?? 0 }} to {{ $requests->lastItem() ?? 0 }} of {{ $requests->total() }} entries
            </span>
            {{ $requests->withQueryString()->links() }}

        </div>
    </div>
</div>
@endsection
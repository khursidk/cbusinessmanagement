@extends('layout.admin')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard-main-body">

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
        <h6 class="fw-semibold mb-0">Dashboard</h6>
        <ul class="d-flex align-items-center gap-2">
            <li class="fw-medium">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center gap-1 hover-text-primary">
                    <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                    Dashboard
                </a>
            </li>
        </ul>
    </div>

    <div class="row gy-4">
        <div class="col-xxl-8">
            <div class="row gy-4">

                {{-- Contact Messages Card --}}
                <div class="col-xxl-4 col-sm-6">
                    <div class="card p-3 shadow-2 radius-8 border input-form-light h-100 bg-gradient-end-2">
                        <div class="card-body p-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                                <div class="d-flex align-items-center gap-2">
                                    <span
                                        class="mb-0 w-48-px h-48-px bg-success-main flex-shrink-0 text-white d-flex justify-content-center align-items-center rounded-circle h6">
                                        <iconify-icon icon="mingcute:message-fill" class="icon"></iconify-icon>
                                    </span>
                                    <div>
                                        <span class="mb-2 fw-medium text-secondary-light text-sm">New Messages</span>
                                        <h6 class="fw-semibold">
                                            {{ \App\Models\ContactMessage::where('status', 'unread')->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm mb-0">Total messages: {{ \App\Models\ContactMessage::count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Service Requests Card --}}
                <div class="col-xxl-4 col-sm-6">
                    <div class="card p-3 shadow-2 radius-8 border input-form-light h-100 bg-gradient-end-1">
                        <div class="card-body p-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                                <div class="d-flex align-items-center gap-2">
                                    <span
                                        class="mb-0 w-48-px h-48-px bg-primary-600 flex-shrink-0 text-white d-flex justify-content-center align-items-center rounded-circle h6">
                                        <iconify-icon icon="solar:document-text-bold" class="icon"></iconify-icon>
                                    </span>
                                    <div>
                                        <span class="mb-2 fw-medium text-secondary-light text-sm">Pending
                                            Requests</span>
                                        <h6 class="fw-semibold">
                                            {{ \App\Models\ServiceRequest::where('status', 'pending')->count() }}</h6>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm mb-0">Total requests: {{ \App\Models\ServiceRequest::count() }}</p>
                        </div>
                    </div>
                </div>

                {{-- Total Admins Card --}}
                <div class="col-xxl-4 col-sm-6">
                    <div class="card p-3 shadow-2 radius-8 border input-form-light h-100 bg-gradient-end-3">
                        <div class="card-body p-0">
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-1 mb-8">
                                <div class="d-flex align-items-center gap-2">
                                    <span
                                        class="mb-0 w-48-px h-48-px bg-yellow text-white flex-shrink-0 d-flex justify-content-center align-items-center rounded-circle h6">
                                        <iconify-icon icon="mdi:account-group"></iconify-icon>
                                    </span>
                                    <div>
                                        <span class="mb-2 fw-medium text-secondary-light text-sm">Total Admin</span>
                                        <h6 class="fw-semibold">{{ \App\Models\User::count() }}</h6>
                                    </div>
                                </div>
                            </div>
                            <p class="text-sm mb-0">Admin users: {{ \App\Models\User::count() }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-sm-6">
                    <div class="card p-3 shadow-2 radius-8 border input-form-light h-100 bg-gradient-end-4">
                        <div class="card-body p-0">
                            <div class="d-flex align-items-center gap-2 mb-8">
                                <span
                                    class="w-48-px h-48-px bg-info-main flex-shrink-0 text-white d-flex justify-content-center align-items-center rounded-circle h6">
                                    <iconify-icon icon="solar:document-text-bold" class="icon"></iconify-icon>
                                </span>
                                <div>
                                    <span class="mb-2 fw-medium text-secondary-light text-sm">Published
                                        Blogs</span>
                                    <h6 class="fw-semibold">
                                        {{ \App\Models\Blog::where('status','published')->count() }}</h6>
                                </div>
                            </div>
                            <p class="text-sm mb-0">Total posts: {{ \App\Models\Blog::count() }}</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>.

        {{-- Quick Stats Sidebar --}}
        <div class="col-xxl-4">
            <div class="card p-3 shadow-2 radius-8 border input-form-light h-100">
                <div class="card-body p-0">
                    <h6 class="fw-semibold mb-20">Quick Stats</h6>
                    <div class="row gy-3">

                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <span
                                    class="w-36-px h-36-px bg-warning-100 flex-shrink-0 d-flex justify-content-center align-items-center rounded-circle">
                                    <iconify-icon icon="solar:clock-circle-outline" class="icon text-warning">
                                    </iconify-icon>
                                </span>
                                <div>
                                    <span class="d-block fw-medium text-secondary-light text-sm">Pending Requests</span>
                                    <h6 class="fw-semibold">
                                        {{ \App\Models\ServiceRequest::where('status', 'pending')->count() }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <span
                                    class="w-36-px h-36-px bg-info-100 flex-shrink-0 d-flex justify-content-center align-items-center rounded-circle">
                                    <iconify-icon icon="solar:eye-outline" class="icon text-info"></iconify-icon>
                                </span>
                                <div>
                                    <span class="d-block fw-medium text-secondary-light text-sm">In Review</span>
                                    <h6 class="fw-semibold">
                                        {{ \App\Models\ServiceRequest::where('status', 'in_review')->count() }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <span
                                    class="w-36-px h-36-px bg-success-100 flex-shrink-0 d-flex justify-content-center align-items-center rounded-circle">
                                    <iconify-icon icon="solar:check-circle-outline" class="icon text-success">
                                    </iconify-icon>
                                </span>
                                <div>
                                    <span class="d-block fw-medium text-secondary-light text-sm">Resolved</span>
                                    <h6 class="fw-semibold">
                                        {{ \App\Models\ServiceRequest::where('status', 'resolved')->count() }}</h6>
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="d-flex align-items-center gap-2">
                                <span
                                    class="w-36-px h-36-px bg-primary-100 flex-shrink-0 d-flex justify-content-center align-items-center rounded-circle">
                                    <iconify-icon icon="mingcute:mail-fill" class="icon text-primary"></iconify-icon>
                                </span>
                                <div>
                                    <span class="d-block fw-medium text-secondary-light text-sm">Today's Messages</span>
                                    <h6 class="fw-semibold">
                                        {{ \App\Models\ContactMessage::whereDate('created_at', today())->count() }}</h6>
                                </div>
                            </div>
                        </div>


                    </div>

                    {{-- Quick Actions --}}
                    <div class="mt-20 pt-20 border-top">
                        <h6 class="fw-semibold mb-12">Quick Actions</h6>
                        <div class="row gy-2">
                            <div class="col-6">
                                <a href="{{ route('contact-messages.index') }}"
                                    class="d-flex align-items-center gap-2 hover-text-primary text-decoration-none">
                                    <iconify-icon icon="mingcute:message-line" class="icon text-primary"></iconify-icon>
                                    <span class="fw-medium">View Messages</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('admin.service-requests.index') }}"
                                    class="d-flex align-items-center gap-2 hover-text-primary text-decoration-none">
                                    <iconify-icon icon="solar:document-text-outline" class="icon text-primary">
                                    </iconify-icon>
                                    <span class="fw-medium">View Requests</span>
                                </a>
                            </div>
                            <div class="col-6">
                                <a href="{{ route('users.index') }}"
                                    class="d-flex align-items-center gap-2 hover-text-primary text-decoration-none">
                                    <iconify-icon icon="mingcute:user-line" class="icon text-primary"></iconify-icon>
                                    <span class="fw-medium">Manage Users</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity Row --}}
    <div class="row mt-20">

        {{-- Recent Service Requests --}}
        <div class="col-xxl-8">
            <div class="card p-3 shadow-2 radius-8 border input-form-light h-100">
                <div class="card-body p-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-20">
                        <h6 class="fw-semibold mb-0">Recent Service Requests</h6>
                        <a href="{{ route('admin.service-requests.index') }}" class="btn btn-sm btn-primary">View
                            All</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary-light text-xs fw-medium">Name</th>
                                    <th class="text-uppercase text-secondary-light text-xs fw-medium">Service</th>
                                    <th class="text-uppercase text-secondary-light text-xs fw-medium">Status</th>
                                    <th class="text-uppercase text-secondary-light text-xs fw-medium">Date</th>
                                    <th class="text-uppercase text-secondary-light text-xs fw-medium">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                $recentRequests = \App\Models\ServiceRequest::latest()->take(5)->get();
                                @endphp

                                @forelse($recentRequests as $req)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div
                                                class="w-32-px h-32-px bg-primary-100 rounded-circle d-flex align-items-center justify-content-center fw-semibold text-primary text-sm">
                                                {{ strtoupper(substr($req->first_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <h6 class="fw-semibold mb-0">{{ $req->first_name }}
                                                    {{ $req->last_name }}</h6>
                                                <span class="text-secondary-light text-xs">{{ $req->email }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="fw-medium">{{ $req->service }}</span></td>
                                    <td>
                                        @php
                                        $colors = ['pending' => 'warning', 'in_review' => 'info', 'resolved' =>
                                        'success'];
                                        $color = $colors[$req->status] ?? 'secondary';
                                        @endphp
                                        <span
                                            class="badge bg-{{ $color }}-100 text-{{ $color }} px-2 py-1 rounded-pill">
                                            {{ ucfirst(str_replace('_', ' ', $req->status)) }}
                                        </span>
                                    </td>
                                    <td>
                                        <span
                                            class="text-secondary-light text-xs">{{ $req->created_at->format('M d, h:i A') }}</span>
                                    </td>
                                    <td>
                                        <a href="{{ route('admin.service-requests.show', $req->id) }}"
                                            class="btn btn-xs btn-light" title="View">
                                            <iconify-icon icon="mingcute:eye-line" class="icon"></iconify-icon>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-20">
                                        <iconify-icon icon="mingcute:inbox-line"
                                            class="icon text-3xl text-secondary-light mb-2 d-block"></iconify-icon>
                                        <p class="text-secondary-light mb-0">No service requests yet</p>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Recent Messages --}}
        <div class="col-xxl-4">
            <div class="card p-3 shadow-2 radius-8 border input-form-light h-100">
                <div class="card-body p-0">
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-20">
                        <h6 class="fw-semibold mb-0">Recent Messages</h6>
                        <a href="{{ route('contact-messages.index') }}" class="btn btn-sm btn-primary">View All</a>
                    </div>
                    <div class="messages-list">
                        @php
                        $recentMessages = \App\Models\ContactMessage::orderBy('created_at', 'desc')->take(4)->get();
                        @endphp

                        @forelse($recentMessages as $message)
                        <div class="d-flex align-items-start gap-3 mb-16 pb-16 border-bottom">
                            <div
                                class="w-48-px h-48-px bg-primary-100 rounded-circle flex-shrink-0 d-flex align-items-center justify-content-center">
                                <iconify-icon icon="mingcute:user-2-line" class="icon text-primary text-xl">
                                </iconify-icon>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center justify-content-between mb-1">
                                    <h6 class="fw-semibold mb-0">{{ $message->name }}</h6>
                                    <span
                                        class="text-secondary-light text-xs">{{ $message->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-secondary-light text-sm mb-2 line-clamp-2">{{ $message->message }}</p>
                                <div class="d-flex align-items-center gap-2">
                                    <span
                                        class="badge bg-{{ $message->status === 'unread' ? 'warning' : 'info' }}-100 text-{{ $message->status === 'unread' ? 'warning' : 'info' }} px-2 py-1 rounded-pill">
                                        {{ ucfirst($message->status) }}
                                    </span>
                                    <a href="mailto:{{ $message->email }}"
                                        class="text-primary text-xs fw-medium">Reply</a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-20">
                            <iconify-icon icon="mingcute:message-line"
                                class="icon text-3xl text-secondary-light mb-2 d-block"></iconify-icon>
                            <p class="text-secondary-light mb-0">No recent messages</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Access --}}
    <div class="row mt-20">
        <div class="col-12">
            <div class="card p-3 shadow-2 radius-8 border input-form-light">
                <div class="card-body p-0">
                    <h6 class="fw-semibold mb-16">Quick Access</h6>
                    <div class="row g-3">
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ route('users.index') }}"
                                class="card card-hover border-0 p-3 text-center text-decoration-none">
                                <div class="mb-3">
                                    <iconify-icon icon="mdi:account-group-outline" class="icon text-2xl text-primary">
                                    </iconify-icon>
                                </div>
                                <h6 class="fw-semibold mb-1">User Management</h6>
                                <p class="text-secondary-light text-sm mb-0">Manage admin users and permissions</p>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ route('contact-messages.index') }}"
                                class="card card-hover border-0 p-3 text-center text-decoration-none">
                                <div class="mb-3">
                                    <iconify-icon icon="mingcute:message-line" class="icon text-2xl text-warning">
                                    </iconify-icon>
                                </div>
                                <h6 class="fw-semibold mb-1">Contact Messages</h6>
                                <p class="text-secondary-light text-sm mb-0">View and manage contact inquiries</p>
                            </a>
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <a href="{{ route('admin.service-requests.index') }}"
                                class="card card-hover border-0 p-3 text-center text-decoration-none">
                                <div class="mb-3">
                                    <iconify-icon icon="solar:document-text-outline" class="icon text-2xl text-success">
                                    </iconify-icon>
                                </div>
                                <h6 class="fw-semibold mb-1">Service Requests</h6>
                                <p class="text-secondary-light text-sm mb-0">Manage incoming service requests</p>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
.dashboard-main-body {
    padding: 20px;
}

.mb-24 {
    margin-bottom: 24px;
}

.mb-20 {
    margin-bottom: 20px;
}

.mb-16 {
    margin-bottom: 16px;
}

.mb-12 {
    margin-bottom: 12px;
}

.mb-8 {
    margin-bottom: 8px;
}

.mt-20 {
    margin-top: 20px;
}

.pt-20 {
    padding-top: 20px;
}

.pb-16 {
    padding-bottom: 16px;
}

.w-48-px {
    width: 48px;
}

.h-48-px {
    height: 48px;
}

.w-36-px {
    width: 36px;
}

.h-36-px {
    height: 36px;
}

.w-32-px {
    width: 32px;
}

.h-32-px {
    height: 32px;
}

.bg-gradient-end-1 {
    background: linear-gradient(135deg, #f0f9ff 0%, #e6f7ff 100%);
}

.bg-gradient-end-2 {
    background: linear-gradient(135deg, #f0fff4 0%, #e6fffa 100%);
}

.bg-gradient-end-3 {
    background: linear-gradient(135deg, #fffaf0 0%, #fff7e6 100%);
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.card-hover {
    transition: all 0.3s ease;
}

.card-hover:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
}

.hover-text-primary:hover {
    color: #3b82f6 !important;
}

.text-xs {
    font-size: 12px;
}

.text-sm {
    font-size: 14px;
}

.text-lg {
    font-size: 18px;
}

.text-xl {
    font-size: 20px;
}

.text-2xl {
    font-size: 24px;
}

.text-3xl {
    font-size: 30px;
}

.bg-primary-100 {
    background-color: rgba(59, 130, 246, 0.1);
}

.bg-warning-100 {
    background-color: rgba(245, 158, 11, 0.1);
}

.bg-info-100 {
    background-color: rgba(6, 182, 212, 0.1);
}

.bg-success-100 {
    background-color: rgba(16, 185, 129, 0.1);
}

.bg-danger-100 {
    background-color: rgba(239, 68, 68, 0.1);
}

.btn-xs {
    padding: 2px 8px;
    font-size: 12px;
}

.btn-sm {
    padding: 4px 12px;
    font-size: 14px;
}
</style>
@endpush
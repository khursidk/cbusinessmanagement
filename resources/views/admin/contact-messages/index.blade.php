@extends('layout.admin')

@section('title', 'Contact Messages')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Contact Messages</h1>
        <div class="d-flex">
            <span class="badge bg-primary me-3">
                Total: {{ $messages->count() }}
            </span>
            <span class="badge bg-warning me-3">
                Unread: {{ $messages->where('status', 'unread')->count() }}
            </span>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">All Messages</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="table-light">
                        <tr>
                            <th>SL No</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Phone</th>
                            <th>Message</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($messages as $message)
                            <tr class="{{ $message->status === 'unread' ? 'table-warning' : '' }}">
                              <td>{{ $loop->iteration }}</td>

                                <td>
                                    <strong>{{ $message->name }}</strong>
                                    @if($message->status === 'unread')
                                        <span class="badge bg-danger ms-1">NEW</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                                </td>
                                <td>{{ $message->phone ?? 'N/A' }}</td>
                                <td>
                                    {{ Str::limit($message->message, 50) }}
                                    @if(strlen($message->message) > 50)
                                        <a href="#" data-bs-toggle="modal" data-bs-target="#messageModal{{ $message->id }}">Read more</a>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('contact-messages.update-status', $message->id) }}" method="POST" class="status-form">
                                        @csrf
                                        @method('PATCH')
                                        <select name="status" class="form-select form-select-sm status-select" 
                                                data-message-id="{{ $message->id }}"
                                                style="width: auto; min-width: 120px;">
                                            <option value="unread" {{ $message->status === 'unread' ? 'selected' : '' }} class="text-warning">Unread</option>
                                            <option value="read" {{ $message->status === 'read' ? 'selected' : '' }} class="text-info">Read</option>
                                            <option value="contacted" {{ $message->status === 'contacted' ? 'selected' : '' }} class="text-primary">Contacted</option>
                                            <option value="follow_up" {{ $message->status === 'follow_up' ? 'selected' : '' }} class="text-secondary">Follow Up</option>
                                            <option value="completed" {{ $message->status === 'completed' ? 'selected' : '' }} class="text-success">Completed</option>
                                            <option value="spam" {{ $message->status === 'spam' ? 'selected' : '' }} class="text-danger">Spam</option>
                                            <option value="archived" {{ $message->status === 'archived' ? 'selected' : '' }} class="text-muted">Archived</option>
                                        </select>
                                    </form>
                                </td>
                                <td>{{ $message->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('contact-messages.show', $message->id) }}" 
                                           class="btn btn-info btn-sm" 
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('contact-messages.edit', $message->id) }}" 
                                           class="btn btn-warning btn-sm" 
                                           title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <!-- <form action="{{ route('contact-messages.destroy', $message->id) }}" 
                                              method="POST" 
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this message?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form> -->
                                    </div>
                                </td>
                            </tr>
                            
                            <!-- Message Modal -->
                            <div class="modal fade" id="messageModal{{ $message->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Message from {{ $message->name }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            <p>{{ $message->message }}</p>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <a href="mailto:{{ $message->email }}" class="btn btn-primary">
                                                <i class="fas fa-reply"></i> Reply
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center">No messages found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Include Axios for AJAX requests -->
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status change handler
    const statusSelects = document.querySelectorAll('.status-select');
    
    statusSelects.forEach(select => {
        select.addEventListener('change', function() {
            const messageId = this.getAttribute('data-message-id');
            const newStatus = this.value;
            const form = this.closest('form');
            
            // Update via AJAX
            axios.patch(form.action, { status: newStatus })
                .then(response => {
                    // Update row styling based on new status
                    const row = this.closest('tr');
                    
                    // Remove all status classes
                    row.classList.remove('table-warning', 'table-info', 'table-primary', 
                                       'table-secondary', 'table-success', 'table-danger');
                    
                    // Add new class based on status
                    switch(newStatus) {
                        case 'unread':
                            row.classList.add('table-warning');
                            break;
                        case 'read':
                            row.classList.add('table-info');
                            break;
                        case 'contacted':
                            row.classList.add('table-primary');
                            break;
                        case 'follow_up':
                            row.classList.add('table-secondary');
                            break;
                        case 'completed':
                            row.classList.add('table-success');
                            break;
                        case 'spam':
                            row.classList.add('table-danger');
                            break;
                    }
                    
                    // Show success message
                    const alertDiv = document.createElement('div');
                    alertDiv.className = 'alert alert-success alert-dismissible fade show';
                    alertDiv.innerHTML = `
                        Status updated successfully!
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    `;
                    
                    // Remove existing alerts
                    const existingAlert = document.querySelector('.alert-success');
                    if (existingAlert) {
                        existingAlert.remove();
                    }
                    
                    document.querySelector('.container-fluid').insertBefore(alertDiv, 
                        document.querySelector('.card'));
                    
                })
                .catch(error => {
                    console.error('Error updating status:', error);
                    alert('Error updating status. Please try again.');
                });
        });
    });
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

.badge {
    font-size: 0.7em;
    padding: 0.25em 0.6em;
}

.btn-group .btn {
    margin-right: 5px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}
</style>
@endsection
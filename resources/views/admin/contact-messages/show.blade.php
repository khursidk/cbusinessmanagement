<div>
    <!-- Act only according to that maxim whereby you can, at the same time, will that it should become a universal law. - Immanuel Kant -->
</div>
@extends('layout.admin')

@section('title', 'View Message')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Message Details</h1>
        <div>
            <a href="{{ route('contact-messages.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Messages
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">Message from {{ $message->name }}</h6>
                    <span class="badge bg-{{ $message->status === 'unread' ? 'warning' : 'info' }}">
                        {{ ucfirst($message->status) }}
                    </span>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <h5 class="text-muted mb-3">Message Content:</h5>
                        <div class="p-3 bg-light rounded">
                            {{ $message->message }}
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Contact Information</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Name:</strong> {{ $message->name }}</p>
                                    <p><strong>Email:</strong> 
                                        <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                                    </p>
                                    <p><strong>Phone:</strong> 
                                        {{ $message->phone ?? 'Not provided' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="mb-0">Message Details</h6>
                                </div>
                                <div class="card-body">
                                    <p><strong>Status:</strong> 
                                        <span class="badge bg-{{ $message->status === 'unread' ? 'warning' : 'info' }}">
                                            {{ ucfirst($message->status) }}
                                        </span>
                                    </p>
                                    <p><strong>Received:</strong> 
                                        {{ $message->created_at->format('F d, Y \a\t h:i A') }}
                                    </p>
                                    <p><strong>Last Updated:</strong> 
                                        {{ $message->updated_at->format('F d, Y \a\t h:i A') }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="mailto:{{ $message->email }}?subject=Re: Your Inquiry&body=Dear {{ $message->name }},%0D%0A%0D%0A"
                               class="btn btn-primary me-2">
                                <i class="fas fa-reply"></i> Reply via Email
                            </a>
                            <a href="{{ route('contact-messages.edit', $message->id) }}" 
                               class="btn btn-warning me-2">
                                <i class="fas fa-edit"></i> Update Status
                            </a>
                        </div>
                        
                        <!-- <form action="{{ route('contact-messages.destroy', $message->id) }}" 
                              method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this message?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete Message
                            </button>
                        </form> -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
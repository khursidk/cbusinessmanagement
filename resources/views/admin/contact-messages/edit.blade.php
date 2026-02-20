@extends('layout.admin') 

@section('title', 'Edit Message Status') 

@section('content') 
<div class="container-fluid"> 
    <div class="d-sm-flex align-items-center justify-content-between mb-4"> 
        <h1 class="h3 mb-0 text-gray-800">Update Message Status</h1> 
        <div> 
            <a href="{{ route('contact-messages.index') }}" class="btn btn-secondary"> 
                <i class="fas fa-arrow-left"></i> Back to Messages 
            </a> 
        </div> 
    </div> 
    <div class="row"> 
        <div class="col-lg-6"> 
            <div class="card shadow mb-4"> 
                <div class="card-header py-3"> 
                    <h6 class="m-0 font-weight-bold text-primary">Update Status for Message #{{ $message->id }}</h6> 
                </div> 
                <div class="card-body"> 
                    <form action="{{ route('contact-messages.update', $message->id) }}" method="POST"> 
                        @csrf 
                        @method('PUT') 
                        <div class="mb-4"> 
                            <h6 class="text-muted">From: {{ $message->name }}</h6> 
                            <p class="mb-0"><strong>Email:</strong> {{ $message->email }}</p> 
                            @if($message->phone) 
                            <p class="mb-3"><strong>Phone:</strong> {{ $message->phone }}</p> 
                            @endif 
                            <div class="p-3 bg-light rounded mb-3"> 
                                <strong>Message:</strong><br> 
                                {{ $message->message }} 
                            </div> 
                        </div> 
                        <div class="mb-3"> 
                            <label for="status" class="form-label"><strong>Update Status *</strong></label> 
                            <select name="status" id="status" class="form-select" required> 
                                @foreach($statuses as $status) 
                                {{-- Corrected line below: removed one ')' at the end of the class attribute logic --}}
                                <option value="{{ $status }}" {{ $message->status === $status ? 'selected' : '' }} class="text-{{ $status === 'unread' ? 'warning' : ($status === 'read' ? 'info' : ($status === 'contacted' ? 'primary' : ($status === 'follow_up' ? 'secondary' : ($status === 'completed' ? 'success' : ($status === 'spam' ? 'danger' : 'muted'))))) }}"> 
                                    {{ ucfirst(str_replace('_', ' ', $status)) }} 
                                </option> 
                                @endforeach 
                            </select> 
                        </div> 
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end"> 
                            <a href="{{ route('contact-messages.index') }}" class="btn btn-secondary me-md-2"> Cancel </a> 
                            <button type="submit" class="btn btn-primary"> Update Status </button> 
                        </div> 
                    </form> 
                </div> 
            </div> 
        </div> 
    </div> 
</div> 
@endsection

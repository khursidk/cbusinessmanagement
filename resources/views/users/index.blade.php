@extends('layout.admin')

@section('title', 'All Users')

@section('content')
 
 
    
    <div class="card basic-data-table">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Admins</h5>
        <a href="{{ route('users.create') }}" class="btn btn-success btn-sm">
          <i class="fas fa-plus-circle me-1"></i> Create New Admin
        </a>
      </div>
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover bordered-table mb-0" id="usersTable" style="width:100%">
            <thead>
              <tr>
                <th>Sl No</th>
                <th>Profile</th>
                <th>Name</th>
                <th>Email</th>
                 <th>Created At</th>
                <!-- <th>Status</th> -->
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $user)
              <tr>
               <td>{{ $loop->iteration }}</td>

                <td>
                  <div class="d-flex align-items-center">
                    <div class="w-40-px h-40-px rounded-circle bg-primary-100 d-flex align-items-center justify-content-center flex-shrink-0">
                      <i class="fas fa-user text-primary"></i>
                    </div>
                  </div>
                </td>
                <td>
                  <h6 class="text-md mb-0 fw-medium">{{ $user->name }}</h6>
                </td>
                <td>{{ $user->email }}</td>
                 
                <td>{{ $user->created_at->format('M d, Y') }}</td>
                <!-- <td>
                  <span class="badge bg-success-100 text-success px-3 py-1 rounded-pill">
                    Active
                  </span>
                </td> -->
                <td>
                  <div class="d-flex gap-2">
                    <a href="{{ route('users.show', $user) }}" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center" title="View">
                      <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('users.edit', $user) }}" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center" title="Edit">
                      <i class="fas fa-edit"></i>
                    </a>
                    <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center border-0" 
                              title="Delete"
                              onclick="return confirm('Are you sure you want to delete this user?')">
                        <i class="fas fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
   

@push('styles')
<style>
.dashboard-main {
  padding: 20px;
}

.navbar-header {
  background: #fff;
  padding: 15px 20px;
  border-radius: 10px;
  margin-bottom: 20px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.navbar-search {
  position: relative;
  width: 300px;
}

.navbar-search input {
  width: 100%;
  padding: 8px 40px 8px 15px;
  border: 1px solid #e0e0e0;
  border-radius: 8px;
  font-size: 14px;
}

.navbar-search i {
  position: absolute;
  right: 15px;
  top: 50%;
  transform: translateY(-50%);
  color: #6c757d;
}

.w-40-px { width: 40px; }
.h-40-px { height: 40px; }
.w-32-px { width: 32px; }
.h-32-px { height: 32px; }

.bg-neutral-200 { background-color: #f8f9fa; }
.bg-primary-light { background-color: rgba(59, 130, 246, 0.1); }
.bg-success-focus { background-color: rgba(16, 185, 129, 0.1); }
.bg-danger-focus { background-color: rgba(239, 68, 68, 0.1); }
.bg-primary-100 { background-color: rgba(59, 130, 246, 0.1); }
.bg-success-100 { background-color: rgba(16, 185, 129, 0.1); }
.bg-info-100 { background-color: rgba(6, 182, 212, 0.1); }

.text-primary-600 { color: #2563eb; }
.text-success-main { color: #10b981; }
.text-danger-main { color: #ef4444; }
.text-primary-light { color: rgba(59, 130, 246, 0.8); }

.mb-24 { margin-bottom: 24px; }
.radius-8 { border-radius: 8px; }

.dropdown-menu {
  box-shadow: 0 10px 40px rgba(0,0,0,0.1);
  border: 1px solid #e0e0e0;
}

.to-top-list {
  list-style: none;
  padding: 0;
  margin: 0;
}

.hover-text-primary:hover {
  color: #3b82f6 !important;
}

.hover-text-danger:hover {
  color: #ef4444 !important;
}

.hover-bg-transparent:hover {
  background-color: transparent !important;
}

.btn-success {
  background-color: #10b981;
  border-color: #10b981;
}

.btn-success:hover {
  background-color: #0da271;
  border-color: #0da271;
}

.bordered-table {
  border: 1px solid #e0e0e0;
}

.bordered-table th {
  background-color: #f8f9fa;
  border-bottom: 2px solid #dee2e6;
  font-weight: 600;
  color: #495057;
}

.bordered-table td {
  vertical-align: middle;
}

.dataTables_wrapper {
  margin-top: 20px;
}

.dataTables_length select {
  padding: 5px 10px;
  border-radius: 5px;
  border: 1px solid #ced4da;
}

.dataTables_filter input {
  padding: 5px 10px;
  border-radius: 5px;
  border: 1px solid #ced4da;
}

.dataTables_paginate .paginate_button {
  padding: 5px 10px;
  margin: 0 2px;
  border-radius: 5px;
  border: 1px solid #dee2e6;
}

.dataTables_paginate .paginate_button.current {
  background: #3b82f6;
  color: white !important;
  border-color: #3b82f6;
}
</style>
@endpush

@push('scripts')
<!-- Include DataTables -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function() {
    // Initialize DataTable
    $('#usersTable').DataTable({
        "pageLength": 10,
        "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
        "order": [[0, 'desc']], // Sort by ID descending
        "language": {
            "search": "_INPUT_",
            "searchPlaceholder": "Search users...",
            "lengthMenu": "Show _MENU_ entries",
            "info": "Showing _START_ to _END_ of _TOTAL_ entries",
            "infoEmpty": "Showing 0 to 0 of 0 entries",
            "infoFiltered": "(filtered from _MAX_ total entries)",
            "zeroRecords": "No matching records found",
            "paginate": {
                "first": "First",
                "last": "Last",
                "next": "Next",
                "previous": "Previous"
            }
        },
        "dom": '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>' +
               '<"row"<"col-sm-12"tr>>' +
               '<"row"<"col-sm-12 col-md-5"i><"col-sm-12 col-md-7"p>>',
        "initComplete": function() {
            // Add custom class to search input
            $('.dataTables_filter input').addClass('form-control');
            $('.dataTables_length select').addClass('form-select');
        }
    });
    
    // Theme toggle functionality
    $('[data-theme-toggle]').click(function() {
        $('body').toggleClass('dark-mode');
        const icon = $(this).find('i');
        if ($('body').hasClass('dark-mode')) {
            icon.removeClass('fa-moon').addClass('fa-sun');
        } else {
            icon.removeClass('fa-sun').addClass('fa-moon');
        }
    });
    
    // Sidebar toggle functionality
    $('.sidebar-toggle').click(function() {
        $('.sidebar').toggleClass('collapsed');
        $(this).find('.non-active, .active').toggle();
    });
    
    // Mobile sidebar toggle
    $('.sidebar-mobile-toggle').click(function() {
        $('.sidebar').toggleClass('mobile-open');
    });
});
</script>
@endpush
@endsection

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Fonts & CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
    /* Main Layout Adjustments */
    .content-wrapper {
        margin-left: 20px; /* Keep sidebar width */
        padding: 20px;
        transition: all 0.3s;
    }
    
    /* Form Container Styling */
    .form-container {
        background: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 0 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
        max-width: 800px; /* Limit form width */
        margin-right: auto; /* Push form to left */
        margin-left: 0; /* Align to left edge */
    }
    
    /* Form Grid Layout */
    .form-row {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 15px;
        margin-bottom: 15px;
    }
    
    .form-group {
        margin-bottom: 0; /* Remove default margin */
    }
    
    /* File Input Styling */
    .custom-file {
        display: flex;
        align-items: center;
    }
    
    .custom-file-input {
        opacity: 0;
        position: absolute;
        z-index: -1;
    }
    
    .custom-file-label {
        padding: 0.375rem 0.75rem;
        border: 1px solid #ced4da;
        border-radius: 0.25rem;
        background-color: #f8f9fa;
        cursor: pointer;
    }
    
    /* Save Button Styling */
    .save-btn-container {
        display: flex;
        justify-content: flex-start; /* Align button to left */
        margin-top: 20px;
    }
    
    /* Table Styling */
    .team-image {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 50%;
    }
    
    .action-buttons {
        display: flex;
        gap: 5px;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
        
        .content-wrapper {
            margin-left: 0;
            padding: 15px;
        }
    }
</style>
    <title>Our Team</title>
</head>
<body>
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="document.getElementById('success-alert').remove()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif
    <div id="wrapper">
        @include('admin.sidebar')
        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid content-wrapper">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Team Management</h1>
                    
                    <!-- Add Team Member Form -->
                    <div class="form-container">
    <h4>Add New Team Member</h4>
    <form action="{{route('team.store')}}" method="POST" enctype="multipart/form-data">
        @csrf
        @Method('POST')
        <div class="form-row">
            <div class="form-group">
                <label for="name">Name</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <div class="form-group">
                <label for="contact">Contact</label>
                <input type="text" class="form-control" id="contact" name="contact" required>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="facebook_link">Facebook Link</label>
                <input type="url" class="form-control" id="facebook_link" name="facebook_link">
            </div>
            <div class="form-group">
                <label for="image">Image</label>
                <div class="custom-file">
                    <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                    <label class="custom-file-label" for="image">Choose file</label>
                </div>
            </div>
        </div>
        
        <div class="save-btn-container">
            <button type="submit" class="btn btn-primary">Save Team Member</button>
        </div>
    </form>
</div>
                    
                    <!-- Team Members Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">Team Members</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="teamTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Image</th>
                                            <th>Name</th>
                                            <th>Email</th>
                                            <th>Address</th>
                                            <th>Contact</th>
                                            <th>Facebook</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($teamMembers as $member)
                                        <tr>
                                            <td>
                                                @if($member->image)
                                                <img src="{{ asset('storage/'.$member->image) }}" class="team-image" alt="{{ $member->name }}">
                                                @else
                                                <div class="team-image bg-secondary text-white d-flex align-items-center justify-content-center">
                                                    <i class="fas fa-user"></i>
                                                </div>
                                                @endif
                                            </td>
                                            <td>{{ $member->name }}</td>
                                            <td>{{ $member->email }}</td>
                                            <td>{{ $member->address }}</td>
                                            <td>{{ $member->contact }}</td>
                                            <td>
                                                @if($member->facebook_link)
                                                <a href="{{ $member->facebook_link }}" target="_blank">View</a>
                                                @else
                                                N/A
                                                @endif
                                            </td>
                                            <td>
                                                <div class="action-buttons">
                                                    <a href="{{ route('team.edit', $member->id) }}" class="btn btn-sm btn-primary">
                                                        Edit<i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('team.destroy', $member->id) }}" method="POST" class="d-inline">
                                                        @csrf
                                                        
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this team member?')">
                                                            Delete<i class="fas fa-trash"></i>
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
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- Required Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#teamTable').DataTable({
                responsive: true
            });
        });
    </script>
</body>
</html>
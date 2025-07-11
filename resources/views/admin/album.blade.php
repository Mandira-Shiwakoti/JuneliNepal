<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <title>Album</title>
    <style>
        .album-cover {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }
        .action-buttons .btn {
            padding: 0.375rem 0.5rem;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        @include('admin.sidebar')

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-2 text-gray-800">Albums</h1>
                    
                    <!-- Add Album Button -->
                    <div class="mb-4">
                        <a href="" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add New Album
                        </a>
                    </div>

                    <!-- Albums Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Album List</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Album Cover</th>
                                            <th>Category</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($categories as $category)
                                        <tr>
                                            <!-- Album Cover (Latest Photo) -->
                                            <td class="align-middle">
                                                
                                                    <img src="{{asset('admin/storage/photos/{$category->latestPhoto->filename)}}" 
                                                         class="album-cover" 
                                                         alt="{{ $category->title }}">
                                                @else
                                                    <div class="album-cover bg-light d-flex align-items-center justify-content-center">
                                                        <i class="fas fa-images text-muted"></i>
                                                    </div>
                                                @endif
                                            </td>
                                            
                                            <!-- Category Name -->
                                            <td class="align-middle">
                                                <strong>{{ $category->title }}</strong>
                                                
                                            </td>
                                            
                                            <!-- Photos Count -->
                                            
                                            
                                            <!-- Action Buttons -->
                                            <td class="align-middle action-buttons">
                                                <div class="d-flex">
                                                    <!-- Edit Button -->
                                                    <a href="" 
                                                       class="btn btn-sm btn-primary mr-2" 
                                                       title="Edit Album">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <!-- Gallery Button -->
                                                    <a href="" 
                                                       class="btn btn-sm btn-success mr-2" 
                                                       title="View Gallery">
                                                        <i class="fas fa-images"></i>
                                                    </a>
                                                    
                                                    <!-- Delete Button -->
                                                    <form action="{{ route('categories.destroy', $category->id) }}" method="POST">
                                                        @csrf
                                                       
                                                        <button type="submit" 
                                                                class="btn btn-sm btn-danger" 
                                                                title="Delete Album"
                                                                onclick="return confirm('Are you sure you want to delete this album and all its photos?')">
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
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="vendor/jquery/jquery.min.js"></script>
    <!-- SB Admin 2 JS -->
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    <!-- Page level plugins -->
    <script src="{{ asset('admin/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
    
    <!-- Initialize DataTables -->
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [0, 3] } // Disable sorting for cover and actions columns
                ]
            });
        });
    </script>
</body>
</html>
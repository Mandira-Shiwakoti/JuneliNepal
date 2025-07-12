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
    <!-- Bootstrap Datepicker CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <style>
        .album-management {
            margin-top: 20px;
            padding: 0 15px;
        }
        .album-cover {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 4px;
        }
        .action-buttons {
            display: flex;
            gap: 8px;
        }
        .add-album-btn {
            margin-bottom: 20px;
        }
        .content-wrapper {
            padding: 20px;
        }
        .card-body {
            padding: 0;
        }
        .table-responsive {
            padding: 20px;
        }
        .btn-sm {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
        }
        .btn-label {
            margin-left: 5px;
        }
    </style>
    <title>Album Management</title>
</head>
<body>
    <div id="wrapper">
        @include('admin.sidebar')
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="album-management">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                <h6 class="m-0 font-weight-bold text-primary">Album Management</h6>
                                <!-- Add Album Button -->
                                <a href="{{ route('albums.storepage') }}" class="btn btn-primary btn-sm add-album-btn">
                                    <i class="fas fa-plus"></i> Add Album
                                </a>
                            </div>
                            <div class="card-body p-0">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th width="20%">Album Cover</th>
                                                <th width="25%">Album Title</th>
                                                <th width="20%">Date</th>
                                                <th width="20%">Actions</th>
                                                <th width="15%">Gallery</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($albums as $album)
                                            <tr>
                                                <!-- Album Cover Column -->
                                                <td class="text-center">
                                                    @if($album->image)
                                                        <img src="{{ asset('storage/' . $album->image) }}" 
                                                             alt="{{ $album->title }}"
                                                             class="album-cover img-thumbnail">
                                                    @else
                                                        <span class="text-muted">No cover image</span>
                                                    @endif
                                                </td>
                                                
                                                <!-- Album Title Column -->
                                                <td>{{ $album->title }}</td>
                                                
                                                <!-- Date Column -->
                                                <td>{{ $album->date->format('M d, Y') }}</td>
                                                
                                                <!-- Actions Column -->
                                                <td>
                                                    <div class="action-buttons">
                                                        <!-- Edit Button -->
                                                        <a href="" 
                                                           class="btn btn-sm btn-primary"
                                                           title="Edit Album">
                                                            <i class="fas fa-edit"></i>
                                                            <span class="btn-label">Edit</span>
                                                        </a>
                                                        
                                                        <!-- Delete Button -->
                                                        <form action="" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-danger"
                                                                    title="Delete Album"
                                                                    onclick="return confirm('Are you sure you want to delete this album?')">
                                                                <i class="fas fa-trash"></i>
                                                                <span class="btn-label">Delete</span>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                                
                                                <!-- Gallery Column -->
                                                <td>
                                                    <a href="" 
                                                       class="btn btn-sm btn-success"
                                                       title="View Gallery">
                                                        <i class="fas fa-images"></i>
                                                        <span class="btn-label">View</span>
                                                    </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Initialize DataTables -->
    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "columnDefs": [
                    { "orderable": false, "targets": [0, 3, 4] } // Disable sorting for cover, actions and gallery columns
                ]
            });
        });
    </script>
</body>
</html>
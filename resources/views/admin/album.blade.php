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
        /* Style for slider button */
        .btn-slider {
            background-color: #dc3545; /* Red color */
            color: white;
            border: none;
        }
        .btn-slider:hover {
            background-color: #c82333; /* Darker red on hover */
            color: white;
        }
        .btn-slider.active {
            background-color: #28a745; /* Green when active */
        }
    </style>
    <title>Album Management</title>
</head>
<body>
     @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="dismissAlert()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <script>
        function dismissAlert() {
            const alert = document.getElementById('success-alert');
            alert.remove();
            
            // Optional: Remove the success message from session storage
            @php
                session()->forget('success');
            @endphp
        }
    </script>
@endif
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
                                                <th width="15%">Album Cover</th>
                                                <th width="20%">Album Title</th>
                                                <th width="15%">Date</th>
                                                <th width="20%">Actions</th>
                                                <th width="15%">Gallery</th>
                                                <th width="15%">Slider</th> <!-- New column for slider button -->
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
                                                        <a href="{{route('albums.edit',$album->id)}}" 
                                                           class="btn btn-sm btn-primary"
                                                           title="Edit Album">
                                                            <i class="fas fa-edit"></i>
                                                            <span class="btn-label">Edit</span>
                                                        </a>
                                                        
                                                        <!-- Delete Button -->
                                                        <form action="{{route('albums.delete',$album->id)}}" method="POST" class="d-inline">
                                                            @csrf
                                                            @method('POST')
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
                                                    <a href="{{route('albums.photos.show',$album->id)}}" 
                                                       class="btn btn-sm btn-success"
                                                       title="View Gallery">
                                                        <i class="fas fa-images"></i>
                                                        <span class="btn-label">View</span>
                                                    </a>
                                                </td>
                                                
                                                <!-- Slider Column -->
                                                <td>
                                                    <button class="btn btn-sm btn-slider @if($album->slider) active @endif" 
                                                            onclick="toggleSlider({{ $album->id }}, this)"
                                                            title="Toggle Slider Status">
                                                        <i class="fas fa-sliders-h"></i>
                                                        <span class="btn-label">Slider</span>
                                                    </button>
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
                    { "orderable": false, "targets": [0, 3, 4, 5] } // Disable sorting for cover, actions, gallery and slider columns
                ]
            });
        });
        
        function toggleSlider(albumId, button) {
            if (confirm('Are you sure you want to change the slider status for this album?')) {
                // Send AJAX request to update slider status
                fetch(`/albums/${albumId}/toggle-slider`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        _method: 'PUT'
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Toggle button appearance
                        button.classList.toggle('active');
                        
                        // Show success message
                        alert('Slider status updated successfully!');
                    } else {
                        alert('Failed to update slider status.');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('An error occurred while updating slider status.');
                });
            }
        }
    </script>
</body> 
</html>
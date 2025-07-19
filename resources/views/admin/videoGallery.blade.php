<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Video Management</title>
    <!-- Fonts & CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            overflow-x: hidden;
        }
        
        /* Success alert positioning */
        #success-alert {
            position: fixed;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 9999;
            width: auto;
            max-width: 600px;
            min-width: 300px;
        }
        
        /* Full-screen table styling */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }
        
        #dataTable {
            width: 100% !important;
        }
        
        .video-thumbnail-container {
            position: relative;
            width: 200px;
            height: 120px;
            overflow: hidden;
            cursor: pointer;
            border-radius: 4px;
            margin: 0 auto;
        }
        
        .video-thumbnail {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }
        
        .video-thumbnail-container:hover .video-thumbnail {
            transform: scale(1.05);
        }
        
        .play-icon {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: white;
            font-size: 2rem;
            text-shadow: 0 0 10px rgba(0,0,0,0.5);
        }
        
        .date-column {
            width: 150px;
            text-align: center;
            vertical-align: middle;
        }
        
        .actions-column {
            width: 200px;
            text-align: center;
        }
        
        .no-thumbnail-placeholder {
            width: 100%;
            height: 100%;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #666;
        }
        
        /* Main content area adjustments */
        .container-fluid {
            padding: 20px !important;
            width: 100%;
        }
        
        .card {
            border: none;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
        
        .card-body {
            padding: 0;
        }
        
        table {
            margin-bottom: 0 !important;
        }
        
        thead {
            background-color: #f8f9fa;
        }
        
        th {
            padding: 12px 15px !important;
        }
        
        td {
            padding: 10px 15px !important;
            vertical-align: middle !important;
        }
    </style>
</head>
<body>

<!-- Success Alert - Positioned at top center -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="dismissAlert()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="d-flex" style="min-height: 100vh;">
    <!-- Sidebar -->
    <div id="wrapper">
        @include('admin.sidebar')
    </div>

    <!-- Main Content Area -->
    <div class="container-fluid p-4" style="flex: 1;">
        <h3 class="mb-4">Video Management</h3>

        <!-- Video Gallery Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Video Gallery</h6>
                <a href="{{route('videos.add')}}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Video
                </a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                            <tr>
                                <th>Thumbnail</th>
                                <th class="date-column">Date Added</th>
                                <th class="actions-column">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($videos as $video)
                            <tr>
                                <td>
                                    <div class="video-thumbnail-container" onclick="window.open('{{ $video->embed_url }}', '_blank')">
                                        @if($video->thumbnail_url)
                                            <img src="{{ $video->thumbnail_url }}" 
                                                 alt="Video thumbnail" 
                                                 class="video-thumbnail">
                                        @else
                                            <div class="no-thumbnail-placeholder">
                                                <i class="fas fa-video fa-2x"></i>
                                            </div>
                                        @endif
                                        <div class="play-icon">
                                            <i class="fas fa-play"></i>
                                        </div>
                                    </div>
                                </td>
                                <td class="date-column">
                                    {{ $video->created_at->format('M d, Y') }}
                                </td>
                                <td class="actions-column">
                                    <div class="d-flex gap-2 justify-content-center">
                                        <a href="{{route('videos.edit',$video->id)}}" class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>
                                        <form action="{{route('videos.delete',$video->id)}}" method="POST">
                                            @csrf
                                            @method('POST')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this video?')">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4">
                                    <h5>No videos found</h5>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
<script src="vendor/jquery/jquery.min.js"></script>

<script>
    function dismissAlert() {
        const alert = document.getElementById('success-alert');
        if (alert) {
            alert.remove();
        }
        
        // Optional: Remove the success message from session storage
        @php
            session()->forget('success');
        @endphp
    }
    
    // Auto-dismiss alert after 5 seconds
    setTimeout(() => {
        dismissAlert();
    }, 5000);
</script>

</body>
</html>
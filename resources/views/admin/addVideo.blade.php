<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Video</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <!-- Bootstrap Datepicker CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <!-- Custom styles -->
    <style>
        body {
            overflow-x: hidden;
        }
        #wrapper {
            display: flex;
            width: 100%;
        }
        #content-wrapper {
            width: 100%;
            padding: 20px;
        }
        .form-container {
            max-width: 800px;
            margin: 0 auto;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            margin-top: 15px;
            border-radius: 4px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        .datepicker {
            z-index: 9999 !important;
        }
    </style>
</head>
<body id="page-top">

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div id="wrapper">
    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <!-- Sidebar Brand -->
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-laugh-wink"></i>
            </div>
            <div class="sidebar-brand-text mx-3">SB Admin <sup>2</sup></div>
        </a>

        <!-- Divider -->
        <hr class="sidebar-divider my-0">

        <!-- Dashboard -->
        <li class="nav-item active">
            <a class="nav-link" href="index.html">
                <i class="fas fa-fw fa-tachometer-alt"></i>
                <span>Dashboard</span></a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Media</div>

        <!-- Media Links -->
        <li class="nav-item">
            <a class="nav-link" href="{{url('/photo-gallery')}}">
                <i class="fas fa-fw fa-image"></i>
                <span>Photo Gallery</span>
            </a>
        </li>
        <li class="nav-item active">
            <a class="nav-link" href="{{url('/video-gallery')}}">
                <i class="fas fa-fw fa-video"></i>
                <span>Video Gallery</span>
            </a>
        </li>

        <hr class="sidebar-divider">
        <div class="sidebar-heading">Administration</div>

        <!-- Settings -->
        <li class="nav-item">
            <a class="nav-link" href="#">
                <i class="fas fa-fw fa-cog"></i>
                <span>Settings</span>
            </a>
        </li>
    </ul>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <!-- Begin Page Content -->
            <div class="container-fluid">
                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Add New Video</h1>
                </div>

                <!-- Form Container -->
                <div class="card shadow mb-4 form-container">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Video Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{route('videos.store')}}" method="POST">
                            @csrf
                            
                            <!-- Hidden input for Nepali title -->
                            <input type="hidden" name="title_nepali" value="वीडियो">
                            
                            <div class="mb-3">
                                <label for="embed_url" class="form-label">YouTube URL</label>
                                <input type="url" class="form-control" id="embed_url" name="embed_url" 
                                       placeholder="https://www.youtube.com/watch?v=VIDEO_ID" required>
                                <small class="form-text text-muted">Enter the YouTube video URL</small>
                            </div>
                            
                            <div class="mb-3">
                                <label for="upload_date" class="form-label">Upload Date</label>
                                <div class="input-group date" id="datepicker">
                                    <input type="text" class="form-control" id="upload_date" name="upload_date" required>
                                    <span class="input-group-append">
                                        <span class="input-group-text bg-light d-block">
                                            <i class="fa fa-calendar"></i>
                                        </span>
                                    </span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div id="videoPreview" class="video-container"></div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Video
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<!-- jQuery -->
<script src="vendor/jquery/jquery.min.js"></script>
<!-- SB Admin 2 JS -->
<script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
<!-- Bootstrap Datepicker JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>

<!-- Video Preview Script -->
<script>
    document.getElementById('embed_url').addEventListener('input', function(e) {
        const url = e.target.value;
        const videoPreview = document.getElementById('videoPreview');
        
        if (url) {
            // Extract video ID from URL
            const videoId = extractVideoId(url);
            if (videoId) {
                videoPreview.innerHTML = `<iframe src="https://www.youtube.com/embed/${videoId}" frameborder="0" allowfullscreen></iframe>`;
            }
        } else {
            videoPreview.innerHTML = '';
        }
    });
    
    // Function to extract YouTube video ID from URL
    function extractVideoId(url) {
        const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
        const match = url.match(regExp);
        return (match && match[2].length === 11) ? match[2] : null;
    }
    
    // Initialize datepicker
    $(document).ready(function(){
        $('#datepicker').datepicker({
            format: 'yyyy-mm-dd',
            todayHighlight: true,
            autoclose: true
        });
        
        // Set default date to today
        $('#datepicker').datepicker('setDate', new Date());
    });
</script>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Video</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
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
        .video-preview-container {
            margin: 20px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 10px;
            background: #f8f9fa;
        }
        .video-container {
            position: relative;
            padding-bottom: 56.25%; /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
            margin-bottom: 15px;
        }
        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        .video-info {
            padding: 10px;
            background: white;
            border-radius: 4px;
        }
        .url-input-group {
            position: relative;
        }
        .url-input-group .btn {
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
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
    <!-- Sidebar (unchanged) -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <!-- Your existing sidebar content -->
    </ul>

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">
        <!-- Main Content -->
        <div id="content">
            <!-- Begin Page Content -->
            <div class="container-fluid">
                <!-- Page Heading -->
                <div class="d-sm-flex align-items-center justify-content-between mb-4">
                    <h1 class="h3 mb-0 text-gray-800">Edit Video</h1>
                </div>

                <!-- Form Container -->
                <div class="card shadow mb-4 form-container">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Video Details</h6>
                    </div>
                    <div class="card-body">
                        <form action="{{route('videos.update', $video->id)}}" method="POST">
                            @csrf
                            @method('PUT')
                            
                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title" value="{{ $video->title }}" required>
                            </div>
                            
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="3">{{ $video->description }}</textarea>
                            </div>
                            
                            <div class="mb-3">
                                <label for="youtube_url" class="form-label">YouTube URL</label>
                                <div class="url-input-group">
                                    <input type="url" class="form-control" id="youtube_url" name="youtube_url" 
                                           value="{{ $video->youtube_url }}" 
                                           placeholder="https://www.youtube.com/watch?v=..." required>
                                    <button type="button" class="btn btn-primary" id="previewBtn">
                                        <i class="fas fa-eye"></i> Preview
                                    </button>
                                </div>
                                <small class="form-text text-muted">Enter the full YouTube URL (e.g., https://www.youtube.com/watch?v=VIDEO_ID)</small>
                            </div>
                            
                            <!-- Video Preview Section -->
                            <div class="video-preview-container">
                                <h5>Video Preview</h5>
                                <div id="videoPreview" class="video-container">
                                    @if($video->youtube_url)
                                        @php
                                            $videoId = extractVideoId($video->youtube_url);
                                        @endphp
                                        @if($videoId)
                                            <iframe src="https://www.youtube.com/embed/{{ $videoId }}" 
                                                    frameborder="0" 
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                    allowfullscreen></iframe>
                                        @else
                                            <div class="d-flex align-items-center justify-content-center h-100">
                                                <p class="text-muted">Invalid YouTube URL</p>
                                            </div>
                                        @endif
                                    @else
                                        <div class="d-flex align-items-center justify-content-center h-100">
                                            <p class="text-muted">No video selected</p>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="video-info">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>Current Video:</strong>
                                            <span id="currentVideoId">
                                                @if(isset($videoId) && $videoId)
                                                    {{ $videoId }}
                                                @else
                                                    None
                                                @endif
                                            </span>
                                        </div>
                                        <div>
                                            <a href="{{ $video->youtube_url }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-external-link-alt"></i> Open in YouTube
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="d-flex justify-content-between mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Video
                                </button>
                                <a href="{{ route('videos.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Cancel
                                </a>
                            </div>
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

<!-- Enhanced Video Preview Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const youtubeUrlInput = document.getElementById('youtube_url');
        const previewBtn = document.getElementById('previewBtn');
        const videoPreview = document.getElementById('videoPreview');
        const currentVideoIdSpan = document.getElementById('currentVideoId');
        
        // Function to update video preview
        function updateVideoPreview(url) {
            const videoId = extractVideoId(url);
            
            if (videoId) {
                videoPreview.innerHTML = `
                    <iframe src="https://www.youtube.com/embed/${videoId}" 
                            frameborder="0" 
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                            allowfullscreen></iframe>
                `;
                currentVideoIdSpan.textContent = videoId;
            } else {
                videoPreview.innerHTML = `
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <p class="text-muted">Invalid YouTube URL</p>
                    </div>
                `;
                currentVideoIdSpan.textContent = 'None';
            }
        }
        
        // Preview button click handler
        previewBtn.addEventListener('click', function() {
            const url = youtubeUrlInput.value.trim();
            if (url) {
                updateVideoPreview(url);
            }
        });
        
        // Also update on Enter key in the URL field
        youtubeUrlInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const url = youtubeUrlInput.value.trim();
                if (url) {
                    updateVideoPreview(url);
                }
            }
        });
        
        // Function to extract YouTube video ID from URL
        function extractVideoId(url) {
            if (!url) return null;
            
            // Handle various YouTube URL formats
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|&v=)([^#&?]*).*/;
            const match = url.match(regExp);
            
            return (match && match[2].length === 11) ? match[2] : null;
        }
        
        // Initialize with current video if exists
        @if($video->youtube_url)
            updateVideoPreview("{{ $video->youtube_url }}");
        @endif
    });
</script>
</body>
</html>
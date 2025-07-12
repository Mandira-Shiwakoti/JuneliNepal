<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        .content-wrapper {
            margin-left: 250px;
            padding: 20px;
        }
        .photo-card {
            position: relative;
            margin-bottom: 20px;
            transition: transform 0.3s;
            border: 1px solid #eee;
            border-radius: 8px;
            overflow: hidden;
        }
        .photo-card:hover {
            transform: scale(1.03);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .photo-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }
        .photo-actions {
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .add-photos-btn {
            margin-bottom: 20px;
            margin-top:20px;
        }
        .gallery-title {
            margin-bottom: 30px;
            color: #2c3e50;
        }
        .photo-preview-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 15px;
        }
        .photo-input-group {
            margin-bottom: 15px;
            padding: 15px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            background: white;
        }
        .photo-meta {
            padding: 15px;
        }
        .photo-meta h6 {
            font-weight: 600;
            margin-bottom: 5px;
        }
        .photo-meta p {
            font-size: 0.9rem;
            color: #6c757d;
        }
    </style>
    <title>{{ $album->title }} Photos</title>
</head>
<body>

    <div id="wrapper">
        @include('admin.sidebar')
        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h1 class="h3 mb-0 text-gray-800 gallery-title">
                            <i class="fas fa-images"></i> Photos in Album: {{ $album->title }}
                        </h1>
                        <!-- Add Photos Button -->
                        <button class="btn btn-primary add-photos-btn" data-bs-toggle="modal" data-bs-target="#addPhotosModal">
                            <i class="fas fa-plus"></i> Add Photos
                        </button>
                    </div>

                    <!-- Photos Grid -->
                    <div class="row">
                        @forelse($photos as $photo)
                            <div class="col-md-4 col-lg-3 mb-4">
                                <div class="photo-card">
                                    <img src="{{ asset('storage/' . $photo->image) }}" 
                                         class="photo-img" 
                                         alt="{{ $photo->title }}">
                                    <div class="photo-actions">
                                        <form action="{{route('photos.delete',$photo->id)}}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Are you sure you want to delete this photo?')">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                    <div class="photo-meta">
                                        <h6>{{ $photo->title }}</h6>
                                        <p class="small">{{ $photo->description }}</p>
                                        <p class="small text-muted">
                                            <i class="far fa-calendar-alt"></i> {{ $photo->date->format('M d, Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle"></i> No photos in this album yet.
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <!-- Pagination -->
                    @if($photos->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $photos->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Add Photos Modal -->
    <div class="modal fade" id="addPhotosModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-plus-circle"></i> Add Photos to Album
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('albums.photos.store', $album->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- File Upload Section -->
                        <div class="mb-4 p-3 border rounded">
                            <label for="photos" class="form-label fw-bold">Select Photos</label>
                            <input class="form-control" type="file" id="photos-input" name="photos[]" multiple required>
                            <div class="form-text">Maximum 10 files allowed. Each file should be less than 5MB.</div>
                        </div>
                        
                        <!-- Common Metadata Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="photo-date" class="form-label fw-bold">Date for All Photos</label>
                                <input type="date" class="form-control" id="photo-date" name="date" value="{{ date('Y-m-d') }}">
                            </div>
                            <!-- <div class="col-md-6">
                                <label for="photo-category" class="form-label fw-bold">Category for All Photos</label>
                                <input type="text" class="form-control" id="photo-category" name="category" value="{{ $album->title }}">
                            </div> -->
                        </div>
                        
                        <!-- Photo Preview and Individual Metadata Section -->
                        <h5 class="mb-3 fw-bold">Photo Details</h5>
                        <div class="photo-preview-container" id="photo-preview-container">
                            <!-- Dynamic content will be inserted here by JavaScript -->
                            <div class="alert alert-info" id="no-photos-alert">
                                <i class="fas fa-info-circle"></i> No photos selected yet. Please choose photos above.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload"></i> Upload Photos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap & jQuery JS -->
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('photos-input').addEventListener('change', function(event) {
            const files = event.target.files;
            const previewContainer = document.getElementById('photo-preview-container');
            const noPhotosAlert = document.getElementById('no-photos-alert');
            
            // Clear previous previews
            previewContainer.innerHTML = '';
            
            if (files.length === 0) {
                previewContainer.appendChild(noPhotosAlert);
                return;
            }
            
            // Hide the "no photos" alert
            if (noPhotosAlert) noPhotosAlert.style.display = 'none';
            
            // Process each selected file
            Array.from(files).forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const photoGroup = document.createElement('div');
                    photoGroup.className = 'photo-input-group';
                    photoGroup.innerHTML = `
                        <div class="row align-items-center">
                            <div class="col-md-4">
                                <img src="${e.target.result}" class="img-thumbnail w-100" style="max-height: 150px;">
                                <p class="small text-muted mt-2 mb-0">${file.name}</p>
                            </div>
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <label class="form-label">Title</label>
                                    <input type="text" class="form-control" 
                                           name="photo_titles[]" 
                                           value="${file.name.split('.')[0]}" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label">Description</label>
                                    <textarea class="form-control" name="photo_descriptions[]" rows="2" placeholder="Enter photo description..."></textarea>
                                </div>
                                <input type="hidden" name="photo_files[]" value="${index}">
                            </div>
                        </div>
                    `;
                    previewContainer.appendChild(photoGroup);
                };
                reader.readAsDataURL(file);
            });
        });
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>
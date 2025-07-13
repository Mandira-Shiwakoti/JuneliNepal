<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $album->title }} Photos - Admin Panel</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    
    <!-- Custom Styles -->
    <style>
        .content-wrapper {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        
        .photo-table-img {
            width: 100px;
            height: 70px;
            object-fit: cover;
            border-radius: 4px;
            transition: transform 0.3s;
        }
        
        .photo-table-img:hover {
            transform: scale(1.1);
        }
        
        .add-photos-btn {
            margin-bottom: 20px;
            margin-top: 20px;
        }
        
        .gallery-title {
            margin-bottom: 30px;
            color: #2c3e50;
            font-weight: 600;
        }
        
        .photo-preview-container {
            max-height: 400px;
            overflow-y: auto;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            margin-top: 15px;
            border: 1px dashed #dee2e6;
        }
        
        .action-buttons .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin-right: 5px;
        }
        
        .table-responsive {
            background: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            padding: 20px;
        }
        
        .table th {
            border-top: none;
            font-weight: 600;
            color: #495057;
            background-color: #f8f9fa;
        }
        
        #current-photo-preview {
            max-width: 100%;
            border: 1px solid #dee2e6;
        }
        
        .loading-spinner {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }
        
        .spinner-border {
            width: 3rem;
            height: 3rem;
        }
    </style>
</head>
<body class="bg-light">
    <!-- Loading Spinner -->
    <div class="loading-spinner" id="loadingSpinner">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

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
                            <i class="fas fa-images me-2"></i> Photos in Album: {{ $album->title }}
                        </h1>
                        <!-- Add Photos Button -->
                        <button class="btn btn-primary add-photos-btn" data-bs-toggle="modal" data-bs-target="#addPhotosModal">
                            <i class="fas fa-plus me-2"></i> Add Photos
                        </button>
                    </div>

                    <!-- Photos Table -->
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="thead-light">
                                <tr>
                                    <th width="120">Photo</th>
                                    <th>Title</th>
                                    <th>Description</th>
                                    <th width="150">Date</th>
                                    <th width="120">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($photos as $photo)
                                    <tr>
                                        <td>
                                            <img src="{{ asset('storage/' . $photo->image) }}" 
                                                 class="photo-table-img" 
                                                 alt="{{ $photo->title }}"
                                                 data-bs-toggle="tooltip" 
                                                 data-bs-placement="top" 
                                                 title="Click to enlarge">
                                        </td>
                                        <td>{{ $photo->title }}</td>
                                        <td>{{ Str::limit($photo->description, 50) }}</td>
                                        <td>{{ $photo->date->format('M d, Y') }}</td>
                                        <td class="action-buttons">
                                            <button class="btn btn-sm btn-primary edit-photo-btn" 
                                                    data-id="{{ $photo->id }}"
                                                    data-title="{{ $photo->title }}"
                                                    data-description="{{ $photo->description }}"
                                                    data-date="{{ $photo->date->format('Y-m-d') }}"
                                                    data-image="{{ asset('storage/' . $photo->image) }}">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <form action="{{ route('albums.photos.delete', ['album' => $album->id, 'photo' => $photo->id]) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        onclick="return confirm('Are you sure you want to delete this photo?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <div class="alert alert-info">
                                                <i class="fas fa-info-circle me-2"></i> No photos in this album yet.
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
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
                        <i class="fas fa-plus-circle me-2"></i> Add Photos to Album
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="addPhotosForm" action="{{ route('albums.photos.store', $album->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <!-- File Upload Section -->
                        <div class="mb-4 p-3 border rounded">
                            <label for="photos" class="form-label fw-bold">Select Photos</label>
                            <input class="form-control" type="file" id="photos-input" name="photos[]" multiple required>
                            <div class="form-text">Maximum 10 files allowed. Each file should be less than 5MB. Supported formats: JPEG, PNG, GIF</div>
                        </div>
                        
                        <!-- Common Metadata Section -->
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label for="photo-date" class="form-label fw-bold">Date for All Photos</label>
                                <input type="date" class="form-control" id="photo-date" name="date" value="{{ date('Y-m-d') }}" required>
                            </div>
                        </div>
                        
                        <!-- Photo Preview and Individual Metadata Section -->
                        <h5 class="mb-3 fw-bold">Photo Details</h5>
                        <div class="photo-preview-container" id="photo-preview-container">
                            <div class="alert alert-info" id="no-photos-alert">
                                <i class="fas fa-info-circle me-2"></i> No photos selected yet. Please choose photos above.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="uploadPhotosBtn">
                            <i class="fas fa-upload me-2"></i> Upload Photos
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Photo Modal -->
    <div class="modal fade" id="editPhotoModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">
                        <i class="fas fa-edit me-2"></i> Edit Photo
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="editPhotoForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit-photo-title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit-photo-title" name="title" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-photo-description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit-photo-description" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="edit-photo-date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="edit-photo-date" name="date" required>
                        </div>
                        <div class="mb-3">
                            <label for="edit-photo-image" class="form-label">Change Photo (optional)</label>
                            <input class="form-control" type="file" id="edit-photo-image" name="image" accept="image/*">
                            <div class="form-text">Leave empty to keep current photo</div>
                            <div id="current-photo-container" class="mt-2">
                                <small>Current Photo:</small>
                                <img id="current-photo-preview" src="" class="img-thumbnail mt-1" style="max-height: 150px;">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i> Cancel
                        </button>
                        <button type="submit" class="btn btn-primary" id="saveChangesBtn">
                            <i class="fas fa-save me-2"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Image Preview Modal -->
    <div class="modal fade" id="imagePreviewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="previewModalTitle"></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img src="" id="previewModalImage" class="img-fluid" alt="Preview">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & jQuery JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Custom JavaScript -->
    <script>
        $(document).ready(function() {
            // Initialize tooltips
            $('[data-bs-toggle="tooltip"]').tooltip();
            
            // Show image in preview modal when clicked
            $(document).on('click', '.photo-table-img', function() {
                const imgSrc = $(this).attr('src');
                const imgAlt = $(this).attr('alt');
                
                $('#previewModalImage').attr('src', imgSrc);
                $('#previewModalTitle').text(imgAlt);
                $('#imagePreviewModal').modal('show');
            });
            
            // Photo upload preview functionality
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
                    if (!file.type.match('image.*')) {
                        return; // Skip non-image files
                    }
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const photoGroup = document.createElement('div');
                        photoGroup.className = 'photo-input-group mb-3';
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
                                               value="${file.name.replace(/\.[^/.]+$/, '')}" required>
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
            
            // Edit photo button click handler
            // Edit photo button click handler
$('.edit-photo-btn').click(function() {
    const photoId = $(this).data('id');
    const title = $(this).data('title');
    const description = $(this).data('description');
    const date = $(this).data('date');
    const imageUrl = $(this).data('image');
    
    // CORRECTED: Use the named route with all parameters
    $('#editPhotoForm').attr('action', 
    `/admin-home/photo-gallery/album/{{ $album->id }}/photo/${photoId}`
);
    
    // Populate form fields
    $('#edit-photo-title').val(title);
    $('#edit-photo-description').val(description);
    $('#edit-photo-date').val(date);
    $('#current-photo-preview').attr('src', imageUrl);
    
    // Show modal
    $('#editPhotoModal').modal('show');
});
            
            // Handle edit form submission
            $('#editPhotoForm').on('submit', function(e) {
                e.preventDefault();
                showLoading();
                
                const formData = new FormData(this);
                const url = $(this).attr('action');
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        hideLoading();
                        showAlert('success', 'Photo updated successfully!');
                        $('#editPhotoModal').modal('hide');
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        hideLoading();
                        let errorMessage = 'Error updating photo';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage += ': ' + xhr.responseJSON.message;
                        }
                        showAlert('danger', errorMessage);
                    }
                });
            });
            
            // Handle add photos form submission
            $('#addPhotosForm').on('submit', function(e) {
                e.preventDefault();
                showLoading();
                
                const formData = new FormData(this);
                const url = $(this).attr('action');
                
                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response) {
                        hideLoading();
                        showAlert('success', 'Photos uploaded successfully!');
                        $('#addPhotosModal').modal('hide');
                        setTimeout(() => location.reload(), 1500);
                    },
                    error: function(xhr) {
                        hideLoading();
                        let errorMessage = 'Error uploading photos';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage += ': ' + xhr.responseJSON.message;
                        }
                        showAlert('danger', errorMessage);
                    }
                });
            });
            
            // Helper functions
            function showLoading() {
                $('#loadingSpinner').css('display', 'flex');
                $('button[type="submit"]').prop('disabled', true);
            }
            
            function hideLoading() {
                $('#loadingSpinner').hide();
                $('button[type="submit"]').prop('disabled', false);
            }
            
            function showAlert(type, message) {
                const alertHtml = `
                    <div class="alert alert-${type} alert-dismissible fade show position-fixed top-0 end-0 m-3" style="z-index: 9999;">
                        ${message}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                `;
                $('body').append(alertHtml);
                setTimeout(() => $('.alert').alert('close'), 5000);
            }
        });
    </script>
</body>
</html>
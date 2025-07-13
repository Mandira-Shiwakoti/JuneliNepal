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
        .img-preview {
            max-width: 200px;
            max-height: 200px;
            margin-top: 10px;
            border-radius: 4px;
        }
        .card {
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }
    </style>
    <title>Edit Album</title>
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
                    <h1 class="h3 mb-4 text-gray-800">Edit Album</h1>

                    <!-- Edit Form Card -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Album Details</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{route('albums.update',$album->id)}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                
                                <!-- Title Field -->
                                <div class="form-group mb-4">
                                    <label for="title">Album Title</label>
                                    <input type="text" class="form-control" id="title" name="title" 
                                           value="{{ old('title', $album->title) }}" required>
                                </div>
                                
                                <!-- Description Field -->
                                <div class="form-group mb-4">
                                    <label for="description">Description</label>
                                    <textarea class="form-control" id="description" name="description" 
                                              rows="3">{{ old('description', $album->description) }}</textarea>
                                </div>
                                
                                <!-- Date Field -->
                                <div class="form-group mb-4">
                                    <label for="date">Date</label>
                                    <input type="date" class="form-control" id="date" name="date" 
                                           value="{{ old('date', $album->date->format('Y-m-d')) }}" required>
                                </div>
                                
                                <!-- Current Image -->
                                <div class="form-group mb-4">
                                    <label>Current Cover Image</label>
                                    <div>
                                        @if($album->image)
                                            <img src="{{ asset('storage/' . $album->image) }}" 
                                                 class="img-preview img-thumbnail" 
                                                 alt="Current cover">
                                        @else
                                            <p class="text-muted">No cover image set</p>
                                        @endif
                                    </div>
                                </div>
                                
                                <!-- New Image Upload -->
                                <div class="form-group mb-4">
                                    <label for="image">Change Cover Image (Optional)</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image" accept="image/*">
                                        <label class="custom-file-label" for="image">Choose new image...</label>
                                    </div>
                                    <small class="form-text text-muted">Leave blank to keep current image</small>
                                    <img id="imagePreview" class="img-preview img-thumbnail mt-2" style="display:none;" alt="New cover preview">
                                </div>
                                
                                <!-- Form Actions -->
                                <div class="form-group mt-5">
                                    <button type="submit" class="btn btn-primary mr-2">
                                        <i class="fas fa-save"></i> Update Album
                                    </button>
                                    <a href="\admin-home\photo-gallery" class="btn btn-secondary">
                                        <i class="fas fa-times"></i> Cancel
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    
    <!-- Image Preview Script -->
    <script>
        // Image preview functionality
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const preview = document.getElementById('imagePreview');
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                }
                reader.readAsDataURL(file);
                
                // Update file input label
                const label = document.querySelector('.custom-file-label');
                label.textContent = file.name;
            }
        });
    </script>
</body>
</html>
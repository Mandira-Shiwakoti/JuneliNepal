<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Photo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        .image-preview-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }
        .image-preview {
            max-height: 150px;
            max-width: 200px;
            object-fit: contain;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 5px;
        }
        .add-more-btn {
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        @include('admin.sidebar')
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Add New Photos</h1>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Photo Details</h6>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="mb-3">
                                    <label for="category_id" class="form-label">Category</label>
                                    <select class="form-control" id="category_id" name="category_id" required>
                                        <option value="">Select Category</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="date" class="form-label">Date</label>
                                    <input type="date" class="form-control" id="date" name="date" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="photos" class="form-label">Photos</label>
                                    <input type="file" class="form-control" id="photos" name="photos[]" multiple accept="image/*" required>
                                    <button type="button" class="btn btn-secondary btn-sm add-more-btn" id="addMorePhotos">
                                        <i class="fas fa-plus"></i> Add More Photos
                                    </button>
                                    <div class="image-preview-container" id="imagePreviewContainer"></div>
                                </div>
                                
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Save Photos
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/jquery/jquery.min.js"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    
    <script>
        // Image preview functionality
        document.getElementById('photos').addEventListener('change', function(e) {
            const container = document.getElementById('imagePreviewContainer');
            container.innerHTML = '';
            
            Array.from(this.files).forEach(file => {
                if (file.type.match('image.*')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const img = document.createElement('img');
                        img.src = e.target.result;
                        img.className = 'image-preview';
                        container.appendChild(img);
                    }
                    reader.readAsDataURL(file);
                }
            });
        });
        
        // Add more photos functionality
        document.getElementById('addMorePhotos').addEventListener('click', function() {
            const input = document.createElement('input');
            input.type = 'file';
            input.name = 'photos[]';
            input.multiple = true;
            input.accept = 'image/*';
            input.className = 'form-control mt-2';
            input.addEventListener('change', function(e) {
                const container = document.getElementById('imagePreviewContainer');
                Array.from(this.files).forEach(file => {
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'image-preview';
                            container.appendChild(img);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            });
            this.parentNode.insertBefore(input, this);
        });
        
        // Set default date to today
        document.getElementById('date').valueAsDate = new Date();
    </script>
</body>
</html>
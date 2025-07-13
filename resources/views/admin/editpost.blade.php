<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Edit Post</title>
    <style>
        /* Main Form Container */
        .form-container {
            background-color: #f8f9fc;
            padding: 2rem;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 2rem;
        }

        /* Form Labels */
        .form-label {
            font-weight: 600;
            color: #4e73df;
            margin-bottom: 0.5rem;
        }

        /* Input Fields */
        .form-control, .form-select {
            border: 1px solid #d1d3e2;
            border-radius: 0.35rem;
            padding: 0.75rem 1rem;
            transition: all 0.3s;
        }

        .form-control:focus, .form-select:focus {
            border-color: #bac8f3;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        /* Textarea */
        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        /* File Upload */
        .file-upload-container {
            border: 2px dashed #d1d3e2;
            border-radius: 0.35rem;
            padding: 1.5rem;
            text-align: center;
            background-color: #f8f9fc;
            transition: all 0.3s;
        }

        .file-upload-container:hover {
            border-color: #bac8f3;
        }

        /* Current File Link */
        .current-file {
            display: inline-block;
            margin-top: 0.5rem;
            color: #4e73df;
            font-weight: 600;
        }

        /* Checkbox */
        .form-check-input {
            width: 1.2em;
            height: 1.2em;
            margin-top: 0.2em;
        }

        .form-check-label {
            margin-left: 0.5rem;
            color: #5a5c69;
        }

        /* Action Buttons */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1.5rem;
            padding-top: 1.5rem;
            border-top: 1px solid #e3e6f0;
        }

        .btn-update {
            background-color: #4e73df;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            border-radius: 0.35rem;
        }

        .btn-update:hover {
            background-color: #2e59d9;
            color: white;
        }

        .btn-cancel {
            background-color: #e74a3b;
            border: none;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s;
            color: white;
            border-radius: 0.35rem;
        }

        .btn-cancel:hover {
            background-color: #be2617;
            color: white;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .row.mb-3 > div {
                margin-bottom: 1rem;
            }
            
            .form-container {
                padding: 1.5rem;
            }
            
            .form-actions {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn-update, .btn-cancel {
                width: 100%;
            }
        }
    </style>
</head>
<body>
    <div id="wrapper">
        @include('admin.sidebar')

        <!-- Main Content -->
        <div id="content" class="p-4">
            <div class="container-fluid">
                <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-container">
                        <h2 class="h4 mb-4 text-gray-800">Edit Post</h2>
                        
                        <div class="mb-3">
                            <label for="edit_title" class="form-label">Title</label>
                            <input type="text" class="form-control" id="edit_title" name="title" value="{{ $post->title }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_description" class="form-label">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="5" required>{{ $post->description }}</textarea>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_category_id" class="form-label">Category</label>
                                <select class="form-select" id="edit_category_id" name="category_id">
                                    <option value="">Select Category</option>
                                    @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ $post->category_id == $category->id ? 'selected' : '' }}>
                                        {{ $category->title }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="edit_new_category" class="form-label">Or Add New Category</label>
                                <input type="text" class="form-control" id="edit_new_category" name="new_category" placeholder="Enter new category">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="edit_date" class="form-label">Date</label>
                                <input type="datetime-local" class="form-control" id="edit_date" name="date" 
                                       value="{{ $post->date->format('Y-m-d\TH:i') }}" required>
                            </div>
                            <div class="col-md-6 d-flex align-items-end">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="edit_is_draft" name="is_draft" {{ $post->is_draft ? 'checked' : '' }}>
                                    <label class="form-check-label" for="edit_is_draft">Save as Draft</label>
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="edit_file" class="form-label">Upload New File</label>
                            <div class="file-upload-container">
                                <input class="form-control" type="file" id="edit_file" name="file">
                                @if($post->file_path)
                                <div>
                                    <small class="text-muted">Current file: </small>
                                    <a href="{{ Storage::url($post->file_path) }}" target="_blank" class="current-file">
                                        {{ $post->file_name }}
                                    </a>
                                </div>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Form Actions (Update/Cancel Buttons) -->
                        <div class="form-actions">
                            <a href="{{ route('admin.post') }}" class="btn-cancel">
                                <i class="fas fa-times-circle mr-1"></i> Cancel
                            </a>
                            <button type="submit" class="btn-update">
                                <i class="fas fa-save mr-1"></i> Update Post
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
</body>
</html>
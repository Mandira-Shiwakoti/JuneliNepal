<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>View Posts</title>
    <style>
        .filter-section {
            background-color: #f8f9fc;
            padding: 1rem;
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .filter-section .row {
            align-items: flex-end;
        }
        #resetFilter {
            margin-top: 0.5rem;
        }
        .form-section {
            background-color: #f8f9fc;
            padding: 1.5rem;
            border-radius: 0.35rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.1);
        }
        .edit-form-section {
            display: none;
            margin-top: 2rem;
        }
    </style>
</head>
<body>
    <div id="wrapper">
        @include('admin.sidebar')
        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid mt-4">
                    <!-- Filter Section -->
                    <div class="filter-section card shadow mb-4">
                        <div class="card-body">
                            <form id="filterForm">
                                <div class="row">
                                    <div class="col-md-5">
                                        <label for="filterCategory" class="form-label">Filter by Category</label>
                                        <select class="form-select" id="filterCategory" name="category">
                                            <option value="">All Categories</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-5">
                                        <label for="filterDate" class="form-label">Filter by Date</label>
                                        <input type="date" class="form-control" id="filterDate" name="date">
                                    </div>
                                    <div class="col-md-2">
                                        <button type="button" id="applyFilter" class="btn btn-primary w-100">
                                            <i class="fas fa-filter"></i> Apply
                                        </button>
                                        <button type="button" id="resetFilter" class="btn btn-secondary w-100 mt-2">
                                            <i class="fas fa-undo"></i> Reset
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Add Post Section -->
                    <div class="form-section card shadow mb-4" id="addPostSection">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Add New Post</h5>
                            <button class="btn btn-sm btn-secondary" id="hideAddForm">
                                <i class="fas fa-times"></i> Hide
                            </button>
                        </div>
                        <div class="card-body">
                            <form action="{{route('posts.store')}}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('POST')
                                <div class="mb-3">
                                    <label for="title" class="form-label">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="description" class="form-label">Description</label>
                                    <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="category_id" class="form-label">Category</label>
                                        <select class="form-select" id="category_id" name="category_id" style="color: black; background-color: white;">
                                            <option value="">Select Category</option>
                                            @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->title }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="new_category" class="form-label">Or Add New Category</label>
                                        <input type="text" class="form-control" id="new_category" name="new_category" placeholder="Enter new category">
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="date" class="form-label">Date</label>
                                        <input type="datetime-local" class="form-control" id="date" name="date" required>
                                    </div>
                                    <div class="col-md-6 d-flex align-items-end">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="is_draft" name="is_draft">
                                            <label class="form-check-label" for="is_draft">
                                                Save as Draft
                                            </label>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="file" class="form-label">Upload File</label>
                                    <input class="form-control" type="file" id="file" name="file">
                                    <small class="text-muted">Supported file types: PDF, DOC, JPG, PNG, etc. (Max 10MB)</small>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary me-2" id="cancelAdd">Cancel</button>
                                    <button type="submit" class="btn btn-primary">Save Post</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Edit Post Section -->
                    <div class="edit-form-section card shadow mb-4" id="editPostSection">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">Edit Post</h5>
                            <button class="btn btn-sm btn-secondary" id="hideEditForm">
                                <i class="fas fa-times"></i> Hide
                            </button>
                        </div>
                        <div class="card-body" id="editPostFormContainer">
                            <!-- Edit form will be loaded here -->
                        </div>
                    </div>

                    <!-- Posts Table Section -->
                    <div class="d-flex justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Posts</h1>
                        <button class="btn btn-primary" id="showAddForm">
                            <i class="fas fa-plus"></i> Add Post
                        </button>
                    </div>

                    <!-- Posts Table -->
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="postTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Description</th>
                                            <th>Category</th>
                                            <th>Date</th>
                                            <th>Draft</th>
                                            <th>File</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="postsTableBody">
                                        @foreach($posts as $item)
                                        <tr data-category="{{ $item->category_id }}" data-date="{{ $item->date->format('Y-m-d') }}">
                                            <td>{{ $item->title }}</td>
                                            <td>{{ Str::limit($item->description, 50) }}</td>
                                            <td>{{ $item->category->title ?? 'Uncategorized' }}</td>
                                            <td>{{ $item->date->format('d M Y') }}</td>
                                            <td class="text-center">
                                                <input type="checkbox" {{ $item->is_draft ? 'checked' : '' }} disabled>
                                            </td>
                                            <td>
                                                @if($item->file_path)
                                                <a href="{{ Storage::url($item->file_path) }}" target="_blank" class="btn btn-sm btn-info">
                                                    View File
                                                </a>
                                                @else
                                                No file
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{route('posts.edit',$item->id)}}">
                                                    <button class="btn btn-sm btn-warning" data-id="{{ $item->id }}">
                                                    <i class="fas fa-edit"></i> Edit
                                                </button>
                                                </a>
                                                <a href="{{route('posts.destroy',$item->id)}}">
                                                    <button class="btn btn-sm btn-danger" data-id="{{ $item->id }}">
                                                    <i class="fas fa-trash"></i> Delete
                                                </button>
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
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    
    <script>
    $(document).ready(function() {
        // Initially hide the add post form
        $('#addPostSection').hide();
        
        // Show add post form
        $('#showAddForm').click(function() {
            $('#addPostSection').show();
            $('#editPostSection').hide();
            $(this).hide();
            window.scrollTo(0, 0);
        });
        
        // Hide add post form
        $('#hideAddForm, #cancelAdd').click(function(e) {
            e.preventDefault();
            $('#addPostSection').hide();
            $('#showAddForm').show();
        });
        
        // Hide edit post form
        $('#hideEditForm').click(function() {
            $('#editPostSection').hide();
        });

        // Delete post confirmation
        $('.delete-post').click(function(e) {
            e.preventDefault();
            if(confirm('Are you sure you want to delete this post?')) {
                const postId = $(this).data('id');
                $.ajax({
                    url: `admin-home/post/${postId}/delete`,
                    type: 'DELETE',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(result) {
                        location.reload();
                    },
                    error: function(xhr) {
                        alert('Error deleting post');
                    }
                });
            }
        });
        
        // Edit post functionality
        $('.edit-post').click(function(e) {
            e.preventDefault();
            const postId = $(this).data('id');
            $.get(`admin-home/post/${postId}/edit`, function(data) {
                $('#editPostFormContainer').html(data);
                $('#editPostSection').show();
                $('#addPostSection').hide();
                $('#showAddForm').show();
                window.scrollTo(0, 0);
            });
        });

        // Filter functionality
        $('#applyFilter').click(function() {
            const categoryId = $('#filterCategory').val();
            const date = $('#filterDate').val();
            
            $('#postsTableBody tr').each(function() {
                const rowCategory = $(this).data('category');
                const rowDate = $(this).data('date');
                
                let showRow = true;
                
                // Apply category filter if selected
                if (categoryId && rowCategory != categoryId) {
                    showRow = false;
                }
                
                // Apply date filter if selected
                if (date && rowDate != date) {
                    showRow = false;
                }
                
                // Toggle row visibility
                $(this).toggle(showRow);
            });
        });

        // Reset filters
        $('#resetFilter').click(function() {
            $('#filterCategory').val('');
            $('#filterDate').val('');
            $('#postsTableBody tr').show();
        });

        // Initialize date picker with today's date
        $('#filterDate').val(new Date().toISOString().split('T')[0]);
    });
    </script>
</body>
</html>
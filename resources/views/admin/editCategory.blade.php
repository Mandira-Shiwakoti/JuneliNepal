<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Category</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        .category-edit {
            margin-top: 20px;
            padding: 0 15px;
            max-width: 600px;
        }
        .form-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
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
                        <h1 class="h3 mb-0 text-gray-800">Edit Category</h1>
                        <a href="/admin-home/photo-gallery" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Categories
                        </a>
                    </div>

                    <div class="category-edit">
                        <div class="card shadow mb-4">
                            <div class="card-header py-3">
                                <h6 class="m-0 font-weight-bold text-primary">Category Details</h6>
                            </div>
                            <div class="card-body">
                                <form action="{{route('categories.update',$category->id)}}" method="POST">
                                    @csrf
                                    @method('POST')
                                    
                                    <!-- Category Dropdown -->
                                    <div class="mb-3">
                                        <label for="category_id" class="form-label">Select Category</label>
                                        <select class="form-control" id="category_id" name="category_id" required>
                                            <option value="">-- Select Category --</option>
                                            @foreach($categories as $cat)
                                                <option value="{{ $cat->id }}" {{ $cat->id == $category->id ? 'selected' : '' }}>
                                                    {{ $cat->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <label for="title" class="form-label">Category Name</label>
                                        <input type="text" 
                                               class="form-control" 
                                               id="title" 
                                               name="title" 
                                               value="{{ old('title', $category->title) }}" 
                                               required>
                                    </div>
                                    
                                  
                                    
                                    <div class="form-actions">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Save Changes
                                        </button>
                                        <a href="/admin-home/photo-gallery" class="btn btn-secondary">
                                            Cancel
                                        </a>
                                    </div>
                                </form>
                            </div>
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

    <script>
        // Automatically redirect when category is changed from dropdown
        document.getElementById('category_id').addEventListener('change', function() {
            if(this.value) {
                window.location.href = "/admin-home/photo-gallery/category-edit/" + this.value;
            }
        });
    </script>
</body>
</html>
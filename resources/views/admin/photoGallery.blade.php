<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Photo Management</title>
    <!-- Fonts & CSS -->
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="d-flex" style="min-height: 100vh;">
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="dismissAlert()">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

    <script>
        function dismissAlert() {
            const alert = document.getElementById('success-alert');
            alert.remove();
            
            // Optional: Remove the success message from session storage
            @php
                session()->forget('success');
            @endphp
        }
    </script>
@endif
    <!-- Sidebar (unchanged) -->
    @include('admin.sidebar')

    <!-- Main Content Area -->
    <div class="container-fluid p-4" style="flex: 1;">
        <h3 class="mb-4">Photo Management</h3>

        <!-- Photo Gallery Table -->
        <div class="card shadow mb-4">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold text-primary">Photo Gallery</h6>
                <a href="{{route('photos.add')}}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add Photo
                </a>
            </div>
            <div class="card-body">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif
    
    <div class="table-responsive">
        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Title</th>
                    <th>Uploaded</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($photos as $photo)
                <tr>
                    
                    <td>
                        <img src="{{ asset('storage/' . $photo->image) }}" 
                             class="img-thumbnail" 
                             style="width: 100px; height: auto; object-fit: cover;"
                             alt="{{ $photo->title }}">
                    </td>
                    <td>{{ $photo->title }}</td>
                    <td>{{ $photo->created_at->format('Y-m-d') }}</td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{route('photos.edit',$photo->id)}}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <form action="{{route('photos.delete',$photo->id)}}" method="POST">
                                @csrf
                                @method('POST')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this photo?')">
                                    <i class="fas fa-trash"></i> Delete
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4">
                        <h5>No photos found</h5>
                        <a href="" class="btn btn-primary mt-2">
                            <i class="fas fa-plus"></i> Add Your First Photo
                        </a>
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

</body>
</html>
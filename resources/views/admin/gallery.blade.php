<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $category->name }} Gallery</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SB Admin 2 CSS -->
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
</head>
<body class="bg-gradient-primary">
    <div id="wrapper">
        @include('admin.sidebar')
        
        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">
            <!-- Main Content -->
            <div id="content">
                <!-- Begin Page Content -->
                <div class="container-fluid mt-4">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">{{ $category->name }} Gallery</h1>

                    <!-- Photos Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3 d-flex justify-content-between align-items-center">
                            <h6 class="m-0 font-weight-bold text-primary">All Photos</h6>
                            <a href="/admin-home/photo-gallery" class="btn btn-sm btn-primary">
                                <i class="fas fa-arrow-left"></i> Back to Albums
                            </a>
                        </div>
                        <div class="card-body">
                            @if($photos->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th width="50%">Photo</th>
                                            <th width="25%">Upload Date</th>
                                            <th width="25%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($photos as $photo)
                                        <tr>
                                            <td>
                                                @php
                                                    // The path is already stored as 'photos/filename.jpg' in database
                                                    $storagePath = 'storage/' . $photo->image;
                                                    $fullPath = public_path($storagePath);
                                                @endphp
                                                
                                                @if(file_exists($fullPath))
                                                <img src="{{ asset($storagePath) }}" 
                                                     alt="Gallery Photo" 
                                                     class="img-thumbnail" 
                                                     style="max-width: 300px; max-height: 200px;">
                                                @else
                                                <div class="text-danger">
                                                    <i class="fas fa-exclamation-triangle"></i> Image not found
                                                    <div class="text-muted small mt-1">
                                                        Expected path: {{ $storagePath }}<br>
                                                        Full system path: {{ $fullPath }}<br>
                                                        Database path: {{ $photo->path }}
                                                    </div>
                                                </div>
                                                @endif
                                            </td>
                                            <td>{{ $photo->created_at->format('M d, Y') }}</td>
                                            <td>
                                                <form action="{{route('photos.delete',$photo->id)}}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('POST')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @else
                            <div class="alert alert-info">
                                No photos found in this category.
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Core plugin JavaScript-->
    <script src="{{ asset('admin/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <!-- Custom scripts for all pages-->
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
</body>
</html>
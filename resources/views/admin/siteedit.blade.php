<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <title>Edit Site</title>
    <style>
        .logo-preview {
            max-width: 150px;
            max-height: 150px;
            margin: 10px 0;
        }
    </style>
</head>
<body id="page-top">
    <div id="wrapper">
        @include('admin.sidebar')
        
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <div class="container-fluid">
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Edit Site</h1>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    @endif

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Edit Site Details</h6>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="{{ route('site.update', $site->id) }}" enctype="multipart/form-data">
                                @csrf
                                @method('POST')

                                <div class="form-group row">
                                    <label for="sitename" class="col-md-2 col-form-label">Site Name</label>
                                    <div class="col-md-10">
                                        <input type="text" class="form-control" id="sitename" name="sitename" value="{{ old('sitename', $site->sitename) }}" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="site_link" class="col-md-2 col-form-label">Site Link</label>
                                    <div class="col-md-10">
                                        <input type="url" class="form-control" id="site_link" name="site_link" value="{{ old('site_link', $site->site_link) }}" required>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="site_logo" class="col-md-2 col-form-label">Site Logo</label>
                                    <div class="col-md-10">
                                        <input type="file" class="form-control-file" id="site_logo" name="site_logo" accept="image/*">
                                        <small class="form-text text-muted">Leave blank to keep current logo</small>
                                        @if($site->site_logo)
                                            <img src="{{ Storage::url($site->site_logo) }}" alt="Current Logo" class="logo-preview">
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="email" class="col-md-2 col-form-label">Email</label>
                                    <div class="col-md-10">
                                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $site->email) }}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="phone_number" class="col-md-2 col-form-label">Phone Number</label>
                                    <div class="col-md-10">
                                        <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $site->phone_number) }}">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-md-10 offset-md-2">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-save"></i> Update Site
                                        </button>
                                        <a href="{{ route('site.manage') }}" class="btn btn-secondary">
                                            <i class="fas fa-times"></i> Cancel
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('admin/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        // Preview image before upload
        document.getElementById('site_logo').addEventListener('change', function(e) {
            const preview = document.querySelector('.logo-preview');
            const file = e.target.files[0];
            const reader = new FileReader();
            
            reader.onload = function() {
                preview.src = reader.result;
            }
            
            if (file) {
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>
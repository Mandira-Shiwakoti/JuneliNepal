<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="{{asset('admin/css/sb-admin-2.min.css')}}" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="{{asset('admin/vendor/datatables/dataTables.bootstrap4.min.css')}}" rel="stylesheet">
</head>
<body id="page-top">
       @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" id="success-alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close" onclick="dismissAlert()">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif
    <!-- Page Wrapper -->
    <div id="wrapper">
       

        <!-- Sidebar -->
        @include('admin.sidebar')
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Welcome Page Configuration</h1>

                    <div class="row">
                        <div class="col-lg-12">
                            <!-- Basic Card Example -->
                            <div class="card shadow mb-4">
                                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                                    <h6 class="m-0 font-weight-bold text-primary">Welcome Content</h6>
                                    <button class="btn btn-primary" data-toggle="modal" data-target="#addWelcomeModal">
                                        <i class="fas fa-plus"></i> Add New
                                    </button>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Title</th>
                                                    <th>Description</th>
                                                    <th>Image</th>
                                                    <th>Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($welcomeContents as $content)
                                                <tr>
                                                    <td>{{ $content->id }}</td>
                                                    <td>{{ $content->title }}</td>
                                                    <td>{{ Str::limit($content->description, 100) }}</td>
                                                    <td>
                                                        @if($content->image)
                                                            <img src="{{ asset('storage/' . $content->image) }}" width="50" height="50">
                                                        @else
                                                            No Image
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <button class="btn btn-sm btn-primary edit-btn" 
                                                                data-id="{{ $content->id }}"
                                                                data-title="{{ $content->title }}"
                                                                data-description="{{ $content->description }}"
                                                                data-image="{{ $content->image }}"
                                                                data-toggle="modal" 
                                                                data-target="#editWelcomeModal">
                                                            <i class="fas fa-edit"></i> Edit
                                                        </button>
                                                        <form action="{{ url('/admin-home/welcome/delete/' . $content->id) }}" method="POST" style="display:inline;">
                                                            @csrf
                                                           
                                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2023</span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Add Welcome Modal -->
    <div class="modal fade" id="addWelcomeModal" tabindex="-1" role="dialog" aria-labelledby="addWelcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addWelcomeModalLabel">Add Welcome Content</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form action="{{ url('/admin-home/welcome/store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="add_title">Title</label>
                            <input type="text" class="form-control" id="add_title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="add_description">Description</label>
                            <textarea class="form-control" id="add_description" name="description" rows="5" required></textarea>
                        </div>
                        <div class="form-group">
                            <label for="add_file">Upload Image</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="add_file" name="file">
                                <label class="custom-file-label" for="add_file">Choose file</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Welcome Modal -->
    <div class="modal fade" id="editWelcomeModal" tabindex="-1" role="dialog" aria-labelledby="editWelcomeModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editWelcomeModalLabel">Edit Welcome Content</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form id="editWelcomeForm" method="POST" enctype="multipart/form-data">
                    @csrf
                   
                    <div class="modal-body">
                        <div class="form-group">
                            <label for="edit_title">Title</label>
                            <input type="text" class="form-control" id="edit_title" name="title" required>
                        </div>
                        <div class="form-group">
                            <label for="edit_description">Description</label>
                            <textarea class="form-control" id="edit_description" name="description" rows="5" required></textarea>
                        </div>
                        <div class="form-group">
                            <label>Current Image</label>
                            <div id="current_image_container">
                                <img id="current_image" src="" width="100" class="mb-2">
                                <p id="no_image" class="text-muted">No image available</p>
                            </div>
                            <label for="edit_file">Upload New Image</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="edit_file" name="file">
                                <label class="custom-file-label" for="edit_file">Choose file</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Bootstrap core JavaScript-->
    <script src="{{asset('admin/vendor/jquery/jquery.min.js')}}"></script>
    <script src="{{asset('admin/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{asset('admin/vendor/jquery-easing/jquery.easing.min.js')}}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{asset('admin/js/sb-admin-2.min.js')}}"></script>

    <!-- Page level plugins -->
    <script src="{{asset('admin/vendor/chart.js/Chart.min.js')}}"></script>
    <script src="{{asset('admin/vendor/datatables/jquery.dataTables.min.js')}}"></script>
    <script src="{{asset('admin/vendor/datatables/dataTables.bootstrap4.min.js')}}"></script>

    <!-- Page level custom scripts -->
    <script src="{{asset('admin/js/demo/chart-area-demo.js')}}"></script>
    <script src="{{asset('admin/js/demo/chart-pie-demo.js')}}"></script>
    <script src="{{asset('admin/js/demo/datatables-demo.js')}}"></script>

    <script>
        // File input label update
        $(".custom-file-input").on("change", function() {
            var fileName = $(this).val().split("\\").pop();
            $(this).siblings(".custom-file-label").addClass("selected").html(fileName);
        });

        // Edit button click handler
        $(document).on('click', '.edit-btn', function() {
            var id = $(this).data('id');
            var title = $(this).data('title');
            var description = $(this).data('description');
            var image = $(this).data('image');
            
            $('#edit_title').val(title);
            $('#edit_description').val(description);
            
            // Set form action
            $('#editWelcomeForm').attr('action', '/admin-home/welcome/update/' + id);
            
            // Handle image display
            if (image) {
                $('#current_image').attr('src', '{{ asset("storage") }}/' + image);
                $('#current_image').show();
                $('#no_image').hide();
            } else {
                $('#current_image').hide();
                $('#no_image').show();
            }
        });

        // Initialize DataTable
        $(document).ready(function() {
            $('#dataTable').DataTable();
        });

        function dismissAlert() {
            const alert = document.getElementById('success-alert');
            alert.remove();
            
            // Optional: Remove the success message from session storage
            @php
                session()->forget('success');
            @endphp
        }
    </script>

</body>
</html>
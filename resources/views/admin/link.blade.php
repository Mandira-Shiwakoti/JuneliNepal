<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet">
    <link href="{{ asset('admin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Link Management</title>
    <style>
        /* Main wrapper styling */
        #wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }
        
        /* Content area styling */
        #content-wrapper {
            flex: 1;
            padding: 20px;
            transition: all 0.3s;
            width: 100%;
        }
        
        /* Sidebar and content layout for larger screens */
        @media (min-width: 768px) {
            #wrapper {
                flex-direction: row;
            }
            #content-wrapper {
                margin-left: 250px;
                width: calc(100% - 250px);
            }
        }
        
        /* Form container styling */
        .form-container {
            background: #fff;
            padding: 20px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        
        /* Table and card adjustments */
        .card, .form-container {
            margin-bottom: 20px;
        }
        
        /* Table responsive behavior */
        .table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        /* Action buttons styling */
        .action-btns {
            white-space: nowrap;
        }
        .action-btns .btn {
            padding: 0.25rem 0.5rem;
            font-size: 0.875rem;
            margin-bottom: 5px;
        }
        
        /* Stack form inputs on small screens */
        @media (max-width: 576px) {
            .form-row > .form-group {
                width: 100%;
                margin-bottom: 15px;
            }
            .form-row {
                flex-direction: column;
            }
        }
        
        /* Adjust table display on small screens */
        @media (max-width: 768px) {
            #dataTable thead {
                display: none;
            }
            #dataTable tr {
                display: block;
                margin-bottom: 15px;
                border: 1px solid #ddd;
            }
            #dataTable td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 8px 10px;
                border-bottom: 1px solid #eee;
                text-align: right;
            }
            #dataTable td:before {
                content: attr(data-label);
                font-weight: bold;
                margin-right: auto;
                padding-right: 10px;
                text-align: left;
            }
            #dataTable td.action-btns {
                display: block;
                text-align: center;
            }
            #dataTable td.action-btns form {
                display: inline-block;
                margin: 0 5px;
            }
        }
        
        /* Page heading adjustments */
        .page-heading {
            font-size: 1.5rem;
            margin-bottom: 1rem;
        }
        
        @media (min-width: 768px) {
            .page-heading {
                font-size: 1.75rem;
            }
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
                <div class="container-fluid">
                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800 page-heading">Link Management</h1>
                    
                    <!-- Add Link Form -->
                    <div class="form-container">
                        <form action="{{ route('links.store') }}" method="POST">
                            @csrf
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="title">Title</label>
                                    <input type="text" class="form-control" id="title" name="title" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="link">Link URL</label>
                                    <input type="url" class="form-control" id="link" name="link" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-2"></i> Save Link
                            </button>
                        </form>
                    </div>
                    
                    <!-- Links Table -->
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Saved Links</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th width="5%">#</th>
                                            <th width="30%">Title</th>
                                            <th width="50%">Link</th>
                                            <th width="15%">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($links as $link)
                                        <tr>
                                            <td data-label="#">{{ $loop->iteration }}</td>
                                            <td data-label="Title">{{ $link->title }}</td>
                                            <td data-label="Link">
                                                <a href="{{ $link->link }}" target="_blank">
                                                    {{ Str::limit($link->link, 50) }}
                                                </a>
                                            </td>
                                            <td class="action-btns" data-label="Actions">
                                                <!-- Edit Button -->
                                                <form action="{{ route('links.edit', $link->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-primary">
                                                        <i class="fas fa-edit"></i> Edit
                                                    </button>
                                                </form>
                                                <!-- Delete Button -->
                                                <form action="{{ route('links.destroy', $link->id) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this link?')">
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
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->
        </div>
        <!-- End of Content Wrapper -->
    </div>

    <!-- Required Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/sb-admin-2.min.js') }}"></script>
    
    <script>
        // Auto-close success alerts after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
        
        // Make table rows more responsive
        $(document).ready(function() {
            function adjustTable() {
                if ($(window).width() < 768) {
                    $('table#dataTable').addClass('responsive-table');
                } else {
                    $('table#dataTable').removeClass('responsive-table');
                }
            }
            
            // Run on load and resize
            adjustTable();
            $(window).resize(adjustTable);
        });
    </script>
</body>
</html>
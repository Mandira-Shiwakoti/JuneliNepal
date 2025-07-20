<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.html">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">
            @auth
                {{ auth()->user()->name }}
            @endauth
        </div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item active">
        <a class="nav-link" href="/admin-home">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Content
    </div>

    <!-- Nav Item - Photo Gallery -->
    <li class="nav-item">
        <a class="nav-link" href="/admin-home/photo-gallery">
            <i class="fas fa-fw fa-image"></i>
            <span>Photo Gallery</span></a>
    </li>
    
    <!-- Nav Item - Video Gallery -->
    <li class="nav-item">
        <a class="nav-link" href="/admin-home/video-gallery">
            <i class="fas fa-fw fa-video"></i>
            <span>Video Gallery</span></a>
    </li>
    
    <!-- Nav Item - Post -->
    <li class="nav-item">
        <a class="nav-link" href="{{route('admin.post')}}">
            <i class="fas fa-fw fa-newspaper"></i>
            <span>Post</span></a>
    </li>

    <!-- Nav Item - Category -->
    <li class="nav-item">
        <a class="nav-link" href="/admin-home/category">
            <i class="fas fa-fw fa-list"></i>
            <span>Category</span></a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Pages
    </div>

    <!-- Pages Dropdown Menu -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages" 
           aria-expanded="true" aria-controls="collapsePages">
            <i class="fas fa-fw fa-file"></i>
            <span>Pages</span>
        </a>
        <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Page Management:</h6>
                <a class="collapse-item" href="/admin-home/welcome">
                    <i class="fas fa-fw fa-home mr-2"></i>Welcome
                </a>
                <a class="collapse-item" href="/admin-home/aboutus">
                    <i class="fas fa-fw fa-info-circle mr-2"></i>About Us
                </a>
                <a class="collapse-item" href="/admin-home/our-team">
                    <i class="fas fa-fw fa-users mr-2"></i>Our Team
                </a>
                <a class="collapse-item" href="/admin-home/important-link">
                    <i class="fas fa-fw fa-link mr-2"></i>Important Link
                </a>
            </div>
        </div>
    </li>

    @auth
        @if(auth()->user()->role === 'master')
            <!-- Settings Dropdown Menu - Only shown for master admin -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSettings"
                    aria-expanded="true" aria-controls="collapseSettings">
                    <i class="fas fa-fw fa-cog"></i>
                    <span>Settings</span>
                </a>
                <div id="collapseSettings" class="collapse" aria-labelledby="headingSettings" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Settings Options:</h6>
                        <a class="collapse-item" href="{{route('profile.edit')}}">User Settings</a>
                        <a class="collapse-item" href="{{route('users.manage')}}">Manage Users</a>
                        <a class="collapse-item" href="{{route('site.manage')}}">Site settings</a>
                    </div>
                </div>
            </li>
        @endif
    @endauth

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
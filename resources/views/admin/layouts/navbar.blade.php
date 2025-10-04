<nav class="navbar navbar-expand navbar-light navbar-bg">
    <div class="d-flex align-items-center">
        <!-- Sidebar Toggle -->
        <a class="sidebar-toggle js-sidebar-toggle">
            <i class="hamburger align-self-center"></i>
        </a>

        <a h href="{{ url('admin') }}" class="btn btn-primary me-2 d-flex align-items-center">
            <i data-feather="home" class="me-1"></i> <!-- home icon for dashboard -->
            <span class="d-none d-md-inline">داشبورد</span>
        </a>

    </div>

    <div class="navbar-collapse collapse">
        <ul class="navbar-nav navbar-align">
            <li class="nav-item dropdown">
                <a class="nav-icon dropdown-toggle d-inline-block d-sm-none" href="#" data-bs-toggle="dropdown">
                    <i class="align-middle" data-feather="settings"></i>
                </a>
                <a class="nav-link dropdown-toggle d-none d-sm-inline-block" href="#" data-bs-toggle="dropdown">
                    <span class="text-dark"> مدیریت </span>
                </a>
                <div class="dropdown-menu dropdown-menu-end">
                    <a class="dropdown-item" href="{{ route('admin.dashboard') }}">پنل مدیریت</a>
                    <a class="dropdown-item" href="{{ route('logout.perform') }}"> خروج </a>
                </div>
            </li>
        </ul>
    </div>
</nav>

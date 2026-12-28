<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'WorkTrack')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,600;12..96,700;12..96,800&family=Manrope:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>
    <div class="dashboard">
        <aside class="sidebar" id="sidebar">
            <div class="brand">
                <div class="brand-top">
                    <h3>WorkTrack</h3>

                    <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar"
                        aria-expanded="true">
                        <i class="bi bi-layout-sidebar-inset"></i>
                    </button>
                </div>

                <small class="brand-subtitle">Employee Management</small>
            </div>

            <div class="sidebar-menu">
                <p class="menu-heading">MAIN MENU</p>

                <a href="{{ route('dashboard') }}"
                    class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" title="Dashboard">
                    <i class="bi bi-grid"></i>
                    <span class="menu-text">Dashboard</span>
                </a>

                <a href="{{ route('departments.index') }}"
                    class="menu-link {{ request()->routeIs('departments.*') ? 'active' : '' }}" title="Departments">
                    <i class="bi bi-diagram-3"></i>
                    <span class="menu-text">Departments</span>
                </a>

                <a href="{{ route('employees.index') }}"
                    class="menu-link {{ request()->routeIs('employees.index', 'employees.create', 'employees.edit','employees.show') ? 'active' : '' }}"
                    title="Employees">

                    <i class="bi bi-people"></i>
                    <span class="menu-text">Employees</span>
                </a>

                @if(auth()->user()->hasRole('admin') || auth()->user()->hasRole('hr'))
                    <a href="{{ route('employees.trash') }}"
                        class="menu-link {{ request()->routeIs('employees.trash') ? 'active' : '' }}" title="Trash">

                        <i class="bi bi-trash"></i>
                        <span class="menu-text">Trash</span>
                    </a>
                @endif

                <p class="menu-heading account-heading">ACCOUNT</p>


                <div class="menu-link user-role-info" title="Logged-in user">
                    <i class="bi bi-person-circle"></i>
                    <span class="menu-text">
                        {{ auth()->user()->name }}
                        <small class="d-block">
                            {{ ucfirst(auth()->user()->role) }}
                        </small>
                    </span>
                </div>

                <button type="button" class="menu-link logout-link" data-bs-toggle="modal" data-bs-target="#logoutModal"
                    title="Logout">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="menu-text">Logout</span>
                </button>
            </div>

            <div class="sidebar-footer">
                <small class="menu-text">Helly's WorkTrack</small>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <button type="button" class="mobile-sidebar-toggle" id="mobileSidebarToggle"><i
                        class="bi bi-list"></i></button>
                <div>
                    <small>WORKSPACE / MANAGEMENT</small>
                    <h4>@yield('header-title', 'WorkTrack')</h4>
                </div>

                @yield('header-action')
            </header>

            <section class="content-area">
                @yield('content')
            </section>

        </main>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js">
    </script>

    <div class="modal fade" id="logoutModal">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="logoutModalLabel">Confirm Logout</h5>
                        <small>WorkTrack Account</small>
                    </div>

                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center">
                    <i class="bi bi-box-arrow-right" style="font-size: 38px; color:#A47750;"></i>
                    <h5 class="mt-3">Are you sure?</h5>

                    <p class="text-muted mb-0">
                        Do you really want to log out of WorkTrack?
                    </p>
                </div>


                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-cancel" data-bs-dismiss="modal">Cancel</button>

                    <form action="{{route('logout')}}" method="POST">
                        @csrf

                        <button type="submit" class="btn btn-save">
                            Yes, Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        const dashboard = document.querySelector('.dashboard');
        const sidebar = document.querySelector('.sidebar');

        document.getElementById('sidebarToggle').onclick = () => {
            dashboard.classList.toggle('sidebar-collapsed');
        }

        document.getElementById('mobileSidebarToggle').onclick = () => {
            sidebar.classList.toggle('mobile-show');
        }
    </script>

</body>

</html>
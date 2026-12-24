<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'WorkTrack')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>

<body>
    <div class="dashboard">
        <aside class="sidebar">
            <div class="brand">
                <h3>WorkTrack</h3>
                <small>Employee Management</small>
            </div>

            <div class="sidebar-menu">
                <p class="menu-heading">MAIN MENU</p>

                <a href="{{ route('dashboard') }}"
                    class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <span>⊞</span> Dashboard
                </a>

                <a href="{{ route('departments.index') }}"
                    class="menu-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                    <span>❖</span> Departments
                </a>

                <a href="{{ route('employees.index')}}"
                    class="menu-link {{ request()->routeIs('employees.*') ? 'active' : '' }}">
                    <span>✪</span> Employees
                </a>

                <p class="menu-heading account-heading">ACCOUNT</p>

                <button type="button" class="menu-link logout-link" data-bs-toggle="modal"
                    data-bs-target="#logoutModal">

                    <span>↪</span> Logout
                </button>
                
            </div>

            <div class="sidebar-footer">
                <small>Helly's WorkTrack</small>
            </div>
        </aside>
        <main class="main-content">
            <header class="top-header">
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
</body>

</html>
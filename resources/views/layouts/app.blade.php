<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'GST Invoice App')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://rsms.me/inter/inter.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        :root { --brand: #2563EB; --muted: #6B7280; }
        body { font-family: 'Inter', ui-sans-serif, system-ui; }
        .sidebar { min-width: 230px; max-width: 270px; }
        .brand { color: var(--brand); font-weight: 700; }
        .card-soft { border-radius: 12px; box-shadow: 0 6px 18px rgba(15,23,42,0.06); }
        .table th, .table td { vertical-align: middle; }
        input, select, textarea { border: 1px solid #000 !important; border-radius: 4px; padding: 0.35rem 0.5rem; box-sizing: border-box;}
    </style>
    @yield('styles')
    @stack('head')
</head>
<body class="bg-gray-50 text-gray-800">

    <div id="app" class="min-h-screen flex ">
        <!-- Sidebar -->
        <aside class="sidebar bg-gray-200 border-r p-4 hidden md:block position-fixed h-100">
            <div href="{{ route('dashboard') }}" class="d-flex align-items-center mb-6">
                <img src="{{ asset('public/assets/img/logo.png') }}" class="me-2" width="46" height="46" alt="logo">
                <span class="brand">MENU</span>
            </div>

            <nav class="nav flex-column">
                <a href="{{ route('dashboard') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-speedometer2 me-2"></i> <span>Dashboard</span>
                </a>
                <a href="{{ route('invoices.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-receipt me-2"></i> <span>Invoices</span>
                </a>
                <a href="{{ route('customers.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-people me-2"></i> <span>Customers</span>
                </a>
                <a href="{{ route('sellers.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-shop me-2"></i> <span>Sellers</span>
                </a>
                <a href="{{ route('products.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-shop me-2"></i> <span>Product</span>
                </a>
                <a href="{{ route('expencess.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-shop me-2"></i> <span>Expencess</span>
                </a>
                <a href="{{ route('courier_details.index') }}" class="nav-link d-flex align-items-center py-2 rounded hover:bg-gray-100">
                    <i class="bi bi-shop me-2"></i> <span>Courier Details</span>
                </a>
            </nav>

            <div class="mt-6">
                <button class="btn btn-outline-primary w-100"><a href="{{ route('invoices.create') }}">Create Invoice</a></button>
            </div>
        </aside>

        <!-- Main area -->
        <div class="flex-1 ms-250 " style="margin-left:230px; width:70%;">
            <!-- Top Navbar -->
            <header class="bg-gray-200 border-b p-3 d-flex justify-content-center align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <!-- Mobile toggle -->
                    <button id="sidebarToggle" class="btn btn-link d-md-none">
                        <i class="bi bi-list"></i>
                    </button>
                    <h1 class="bg-gray-250 p-3 text-2xl">GST INVOICE APP</h1>

                    {{-- <h4 class="mb-0 fw-semibold">@yield('page_title', 'Dashboard')</h4> --}}
                </div>
                {{-- <div class="d-flex align-items-center gap-3"><h1>GST INVOICE APP</h1></div> --}}
                {{-- <div class="d-flex align-items-center gap-3">
                    <form class="d-none d-md-flex align-items-center" action="#">
                        <input class="form-control form-control-sm" placeholder="Search invoices, customers...">
                    </form>

                    <button class="btn btn-ghost" title="Notifications">
                        <i class="bi bi-bell"></i>
                    </button>

                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            <img src="{{ asset('public/assets/img/user.png') }}" width="36" height="36" class="rounded-circle me-2" alt="user">
                            <strong>{{ Auth::check() ? Auth::user()->name : 'Guest' }}</strong>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#">Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <button class="dropdown-item" type="submit">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div> --}}
            </header>

            <main class="p-4">
                <!-- Breadcrumb + quick actions -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            <li class="breadcrumb-item active" aria-current="page">@yield('page_title', 'Dashboard')</li>
                        </ol>
                    </nav>

                    
                </div>

                <!-- Page content -->
                @yield('content')

                <footer class="text-center text-muted mt-8">
                    <small>© {{ date('Y') }} GST Invoice App </small>
                </footer>
            </main>
        </div>
    </div>

    <script>
        // simple sidebar toggle for mobile
        document.getElementById('sidebarToggle')?.addEventListener('click', function(){
            const aside = document.querySelector('aside.sidebar');
            aside.classList.toggle('d-none');
        });

        document.addEventListener("DOMContentLoaded", function() {
            @if(!session()->has('guest_token') && !Auth::check())
                var guestModal = new bootstrap.Modal(document.getElementById('guestAccessModal'));
                guestModal.show();
            @endif

            // Auto logout in 10 mins (600000 ms)
            setTimeout(function(){
                fetch("{{ route('guest.logout') }}").then(()=>location.reload());
            }, 600000);
        });
    </script>
    @if(session('guest_expires_at'))
    <script>
        // Function to check if guest session expired
        function checkGuestSession() {
            const expiry = {{ session('guest_expires_at') }};
            const now = Math.floor(Date.now() / 1000);

            if (now >= expiry) {
            // Prevent multiple alerts
                if (!window.sessionExpiredAlertShown) {
                    window.sessionExpiredAlertShown = true;

                    alert("⚠️ Your guest session has expired. Please log in again.");

                    // Optional: clear any local storage or tokens
                    localStorage.clear();

                    // Redirect to login page (update URL as needed)
                    window.location.href = "{{ route('login') }}";
                }
            }
        }

        // Check immediately and every 30 seconds
        checkGuestSession();
        setInterval(checkGuestSession, 30000);
    </script>
    @endif

     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS + icons -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
   
@yield('scripts')
</body>
</html>

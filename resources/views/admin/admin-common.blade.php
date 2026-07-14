<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Renuka Hydraulics')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Google Font: Source Sans Pro -->
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('assets/plugins/login-plugins/fontawesome-free/css/all.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('assets/css/login-css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/login-css/custom.css') }}">
    <link rel="icon" href="{{ url('assets/imgs/r-logo.png') }}">

    <!-- Add this in your Blade <head> or before closing </body> -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> --}}

</head>

<style>
    html,
    body {
        height: 100%;
        margin: 0;
        /*overflow-x: auto !important;
  overflow-y: hidden !important;*/
    }

    body {
        white-space: nowrap !important;
    }

    .nav-sidebar .nav-item .nav-link {
        position: relative;
    }

    .nav-sidebar .nav-item .nav-link .right {
        position: absolute;
        right: -175px;
        top: 0%;

        margin: 0;
    }

    .nav-sidebar .nav-icon {
        margin-right: 10px;
    }
</style>


<body class="hold-transition sidebar-mini sidebar-collapse ">
    <!-- Site wrapper -->
    <div class="wrapper">
        <!-- Navbar -->
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <!-- Right navbar links -->
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i
                            class="fas fa-bars"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    {{ auth()->user()->user_role === 'admin' ? 'Admin' : $currentStore->name ?? '' }}
                </li>
            </ul>

            <ul class="navbar-nav ml-auto">
                <li class="nav-item">

                </li>

                <li class="nav-item">
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item dropdown">

                    <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right p-3">
                        <h4 class="h4 mb-0"><strong>{{ Auth::user()->name ?? '' }}</strong></h4>
                        <div class="mb-3">{{ Auth::user()->email ?? '' }}</div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('profile.update') }}" class="dropdown-item">
                            <i class="fas fa-user-cog mr-2"></i> Edit Profile
                        </a>
                        <div class="dropdown-divider"></div>
                        {{-- <a href="{{ route('admin.change-password')}}" class="dropdown-item">
                        <i class="fas fa-key mr-2"></i> Change Password
                    </a> --}}

                        <div class="dropdown-divider"></div>
                        <a href="{{ route('logout') }}" class="dropdown-item text-danger">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </a>
                    </div>
                </li>
            </ul>
        </nav>
        <!-- /.navbar -->

        <!-- Main Sidebar Container -->
        <aside class="main-sidebar sidebar-dark-primary elevation-4 ">
            <!-- Brand Logo -->
            <a href="#" class="brand-link">
                <img src="{{ url('assets/imgs/r-logo.png') }}" alt="AdminLTE Logo" class="brand-image"
                    style="opacity: 1">
                <span class="brand-text font-weight-light">RENUKA HYDRAULICS</span>
            </a>
            <!-- Sidebar -->
            <div class="sidebar">
                <!-- Sidebar user (optional) -->
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">

                        <li class="nav-item">
                            <a href="dashboard" class="nav-link">
                                <i class="nav-icon fas fa-tachometer-alt text-success"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Dashboard</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('parts.available') }}" class="nav-link">
                                <i class="nav-icon fas fa-search text-orange"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">Parts
                                    Availability</p>
                            </a>
                        </li>

                        <!-- Inventory Menu -->
                        @if (Auth::user() && Auth::user()->user_role === 'admin')
                            <li class="nav-item has-treeview menu-close">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-cogs text-warning"></i>
                                    <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                        Management
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">

                                    <li class="nav-item">
                                        <a href="{{ route('parts.index') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Add New Part Number</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('commonParts.showCommonParts') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Add Com. Part + Model</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('models.index') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Add Models</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('catalog-groups.index') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Add Catalog Group</p>
                                        </a>
                                    </li>




                                </ul>
                            </li>
                        @endif


                        <!-- Management Menu -->
                        <li class="nav-item has-treeview menu-close">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-boxes text-primary"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Inventory
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ route('part-search.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-file-alt text-white" style="font-size: 12px;"></i>
                                        <p>Inventory</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('product-search.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-list-alt text-white" style="font-size: 12px;"></i>
                                        <p>Product Search</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('brand.list') }}" class="nav-link">
                                        <i class="nav-icon fas fa-list-alt text-white" style="font-size: 12px;"></i>
                                        <p>Brands List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('partdetails.index') }}" class="nav-link">
                                        <i class="fas fa-tags nav-icon text-white" style="font-size: 12px;"></i>
                                        <p>Part Details</p>
                                    </a>
                                </li>


                                <li class="nav-item">
                                    <a href="{{ route('models.list') }}" class="nav-link">
                                        <i class="fas fa-tags nav-icon text-white" style="font-size: 12px;"></i>
                                        <p>Models List</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('catalog.index') }}" class="nav-link">
                                        <i class="fas fa-tags nav-icon text-white" style="font-size: 12px;"></i>
                                        <p>Search Catalog</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        @if (Auth::user() && Auth::user()->user_role === 'admin')
                            <li class="nav-item has-treeview menu-close">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-file text-warning"></i>
                                    <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                        Reports
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">

                                    <li class="nav-item">
                                        <a href="{{ route('sales.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Sales Report</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('purchases.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Purchase Report</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('payment.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Ledger History</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('transport.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Transport List</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('ledgers.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Ledger List</p>
                                        </a>
                                    </li>

                                    <li class="nav-item">
                                        <a href="{{ route('bank-details.list') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-white" style="font-size: 12px;"></i>
                                            <p>Bank List</p>
                                        </a>
                                    </li>


                                </ul>
                            </li>
                        @endif

                        <!-- Vouchers -->
                        <li class="nav-item has-treeview menu-close">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-calculator text-orange"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Vouchers
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ route('sales.create') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Sales</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('purchases.create') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Purchase</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('payment.voucher.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Custom Payment</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('transport.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Add Transport</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('ledgers.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Add Ledger</p>
                                    </a>
                                </li>

                                <li class="nav-item">
                                    <a href="{{ route('bank-details.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                        <p>Add Bank Details</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <li class="nav-item has-treeview menu-close">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-window-restore text-orange"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Model Category
                                    <i class="right fas fa-angle-left"></i>
                                </p>


                            </a>



                            <ul class="nav nav-treeview">

                                <li class="nav-item">
                                    <a href="{{ route('modelcat.index') }}" class="nav-link">
                                        <i class="nav-icon fas fa-window-restore text-white"
                                            style="font-size: 12px;"></i>
                                        <p>Model Category List</p>
                                    </a>

                                </li>


                                <li class="nav-item">
                                    @if (request()->routeIs('modelcat.index'))
                                        <div class="col-md-12">
                                            {{-- <a class="nav-link">
                                                <i class="nav-icon fas fa-search text-white"
                                                    style="font-size: 12px;"></i>
                                                <p>Filter by Brand</p>
                                            </a> --}}

                                            <div class="filter-box mb-3">

                                                <input type="text" id="brandSearch" class="form-control mb-2"
                                                    placeholder="Search brands...">


                                                <div id="brandFilters" class="">
                                                    @foreach ($brands as $brand)
                                                        <div class="brand-filter-item">
                                                            <input type="checkbox"
                                                                class="brand-filter-checkbox brandCheckbox"
                                                                value="{{ $brand }}"
                                                                id="brand_{{ Str::slug($brand) }}">
                                                            <label for="brand_{{ Str::slug($brand) }}"
                                                                class="brand-filter-label">
                                                                {{ $brand }}
                                                            </label>
                                                        </div>
                                                    @endforeach
                                                </div>
                                                <script>
                                                    document.getElementById('brandSearch').addEventListener('keyup', function() {
                                                        let searchValue = this.value.toLowerCase();
                                                        let items = document.querySelectorAll('#brandFilters .brand-filter-item');

                                                        items.forEach(item => {
                                                            let label = item.querySelector('label').textContent.toLowerCase();
                                                            item.style.display = label.includes(searchValue) ? 'flex' : 'none';
                                                        });
                                                    });
                                                </script>


                                            </div>
                                        </div>
                                    @endif
                                </li>

                            </ul>
                        </li>


                        <!-- Stock Entries Management -->
                        <li class="nav-item has-treeview menu-close" style="display: none;">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-database text-warning"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Stock Management
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if (Auth::user() && Auth::user()->user_role === 'admin')
                                    <li class="nav-item">
                                        <a href="{{ route('transactions.create') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Part In/Out</p>
                                        </a>
                                    </li>
                                @endif

                                <li class="nav-item">
                                    <a href="{{ route('stock.report') }}" class="nav-link">
                                        <i class="fas fa-money-check nav-icon text-white"
                                            style="font-size: 12px;"></i>
                                        <p>Part In/Out Entries</p>
                                    </a>
                                </li>

                            </ul>
                        </li>

                        <!-- Stock Entries Management -->
                        <li class="nav-item has-treeview menu-close">
                            <a href="#" class="nav-link">
                                <i class="nav-icon fas fa-link text-warning"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                    Store Management
                                    <i class="right fas fa-angle-left"></i>
                                </p>
                            </a>
                            <ul class="nav nav-treeview">
                                @if (Auth::user() && Auth::user()->user_role === 'admin')
                                    <li class="nav-item">
                                        <a href="{{ route('create.user') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Create/Edit User</p>
                                        </a>
                                    </li>
                                @endif

                            </ul>
                        </li>

                        @if (Auth::user() && Auth::user()->user_role === 'admin')
                            <!-- Stock Entries Management -->
                            <li class="nav-item has-treeview menu-close">
                                <a href="#" class="nav-link">
                                    <i class="nav-icon fas fa-database text-warning"></i>
                                    <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                        Stock Transfer
                                        <i class="right fas fa-angle-left"></i>
                                    </p>
                                </a>
                                <ul class="nav nav-treeview">
                                    <li class="nav-item">
                                        <a href="{{ route('stock.transfer') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Stock Transfer</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('stock.transfer.history') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-warning" style="font-size: 12px;"></i>
                                            <p>Stock Transfer History</p>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('opening.stock') }}" class="nav-link">
                                            <i class="nav-icon fas fa-plus text-white" style="font-size: 12px;"></i>
                                            <p>Opening Stock Entry</p>
                                        </a>
                                    </li>

                                    <li>
                                        <a href="{{ route('opening.stock.history') }}" class="nav-link">
                                            <i class="nav-icon fas fa-file text-warning" style="font-size: 12px;"></i>
                                            <p>Opening Stock History</p>
                                        </a>
                                    </li>

                                </ul>
                            </li>
                        @endif

                        <li class="nav-item">
                            @if (Auth::user() && Auth::user()->user_role === 'admin')
                                <a href="{{ route('profile.update') }}" class="nav-link">
                                    <i class="fas fa-user nav-icon text-pink"></i>
                                    <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">
                                        Profile
                                    </p>
                                </a>
                            @endif
                        </li>

                        <li class="nav-item">
                            <a href="{{ route('logout') }}" class="nav-link">
                                <i class="nav-icon fas fa-lock text-red"></i>
                                <p style="font-size: 0.9rem; letter-spacing: 1.0px; color: white !important;">Logout
                                </p>
                            </a>
                        </li>

                    </ul>
                </nav>

            </div>

            <!-- /.sidebar -->
        </aside>

        @yield('content')

        <!-- jQuery -->
        <script src="{{ asset('assets/plugins/login-plugins/jquery/jquery.min.js') }}"></script>
        <!-- Bootstrap 4 -->
        <script src="{{ asset('assets/plugins/login-plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
        <!-- AdminLTE App -->
        <script src="{{ asset('assets/js/login-js/adminlte.min.js') }}"></script>
        <!-- AdminLTE for demo purposes -->
        <script src="{{ asset('assets/js/login-js/demo.js') }}"></script>

        <!-- Include Passcode Protection Script -->
        <script src="{{ asset('assets/js/login-js/access-code.js') }}"></script>

        <!-- Select2 JS -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

</body>

</html>

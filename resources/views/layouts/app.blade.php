@php
    $permissions = \App\Models\MenuPermission::where('role', Auth::user()->role)->pluck('can_access', 'menu_name')->toArray();
    
    // Helper function to check permission
    $canAccess = function($menu) use ($permissions) {
        return isset($permissions[$menu]) && $permissions[$menu];
    };
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
  <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">
  <title>@yield('title', 'UKK - To Do List')</title>

  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
  <link rel="stylesheet" href="{{ asset('assets/plugins/datatables/datatables.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/select2.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/bootstrap-datetimepicker.min.css') }}">
  <link rel="stylesheet" type="text/css" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
<div class="main-wrapper">

  <div class="header">
    <div class="header-left">
      <a href="{{ url('/') }}" class="logo">
        <img src="{{ asset('assets/img/logo-icon.png') }}" width="40" height="40" alt="">
        <span>Sewa Toys</span>
      </a>
    </div>

    <div class="left-right-menu">
      <a id="toggle_btn" class="left-chev" href="javascript:void(0);"><i class="fas fa-chevron-left"></i></a>
    </div>

    <a id="mobile_btn" class="mobile_btn float-left" href="#sidebar"><i class="fas fa-bars"></i></a>

    <div class="header-nav-blk">
      <h4>@yield('header_title', 'To-Do List')</h4>
      <span>@yield('header_subtitle', 'UKK')</span>
    </div>
  </div>

  <div class="sidebar" id="sidebar">
    <div class="sidebar-inner slimscroll">
      <div id="sidebar-menu" class="sidebar-menu">
        <ul>
            <!-- Dynamic Menu Based on Permissions -->
            @if(Auth::check())
                
                @if($canAccess('dashboard'))
                <li class="{{ Request::routeIs('*.dashboard') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.dashboard') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-01.svg') }}" alt="img">
                        <span>Dashboard</span>
                    </a>
                </li>
                @endif

                @if($canAccess('notifications'))
                <li class="{{ Request::routeIs('*.notifications') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.notifications') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-03.svg') }}" alt="img">
                        <span>Notifikasi</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->role === 'super_admin')
                <li class="{{ Request::routeIs('super_admin.access_control.index') ? 'active' : '' }}">
                    <a href="{{ route('super_admin.access_control.index') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-02.svg') }}" alt="img">
                        <span>Hak Akses Menu</span>
                    </a>
                </li>
                @endif

                @if($canAccess('users'))
                <li class="{{ Request::routeIs('*.users*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'super_admin' ? 'super_admin.users' : 'users') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-05.svg') }}" alt="img">
                        <span>Kelola User</span>
                    </a>
                </li>
                @endif

                @if($canAccess('categories'))
                <li class="{{ Request::routeIs('*.categories*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.categories') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-04.svg') }}" alt="img">
                        <span>Kelola Kategori</span>
                    </a>
                </li>
                @endif

                @if($canAccess('toys'))
                <li class="{{ Request::routeIs('*.toys*') || Request::routeIs('*.catalog') || Request::routeIs('*.rent') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'user' ? 'user.catalog' : Auth::user()->role . '.toys') }}">
                         <img src="{{ asset('assets/img/icon/menu-icon-08.svg') }}" alt="img">
                        <span>{{ Auth::user()->role == 'user' ? 'Katalog Mainan' : 'Kelola Mainan' }}</span>
                    </a>
                </li>
                @endif

                @if($canAccess('packages'))
                <li class="{{ Request::routeIs('*.packages*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'user' ? 'user.packages.catalog' : Auth::user()->role . '.packages') }}">
                        <i class="fas fa-box fa-lg" style="margin-right: 10px; color: #67748e;"></i>
                        <span>{{ Auth::user()->role == 'user' ? 'Paket Sewa' : 'Kelola Paket' }}</span>
                    </a>
                </li>
                @endif

                @if(Auth::user()->role == 'user' && $canAccess('orders'))
                <li class="{{ Request::routeIs('user.cart') ? 'active' : '' }}">
                    <a href="{{ route('user.cart') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-07.svg') }}" alt="img">
                        <span>Keranjang</span>
                    </a>
                </li>
                <li class="{{ Request::routeIs('user.history') ? 'active' : '' }}">
                    <a href="{{ route('user.history') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-11.svg') }}" alt="img">
                        <span>Riwayat Sewa</span>
                    </a>
                </li>
                @endif

                @if($canAccess('payments'))
                <li class="{{ Request::routeIs('*.payments*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.payments') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-06.svg') }}" alt="img">
                        <span>Pembayaran</span>
                    </a>
                </li>
                @endif

                @if($canAccess('orders'))
                <li class="{{ Request::routeIs('*.orders*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.orders') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-09.svg') }}" alt="img">
                        <span>Orders</span>
                    </a>
                </li>
                @endif

                @if($canAccess('shipping'))
                <li class="{{ Request::routeIs('*.shippings*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'admin' ? 'admin.shippings' : 'super_admin.shippings') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-10.svg') }}" alt="img">
                        <span>Pengiriman</span>
                    </a>
                </li>
                @endif

                @if($canAccess('transactions'))
                <li class="{{ Request::routeIs('*.transactions*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'user' ? 'user.history' : Auth::user()->role . '.transactions') }}">
                        <img src="{{ asset('assets/img/icon/menu-icon-12.svg') }}" alt="img">
                        <span>Transaksi</span>
                    </a>
                </li>
                @endif

                @if($canAccess('reports'))
                <li class="{{ Request::routeIs('*.reports*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role == 'admin' ? 'admin.reports.finance' : 'super_admin.reports.finance') }}">
                        <i class="fas fa-chart-bar fa-lg" style="margin-right: 10px; color: #67748e;"></i>
                        <span>Laporan</span>
                    </a>
                </li>
                @endif

                @if($canAccess('logs'))
                <li class="{{ Request::routeIs('*.logs*') ? 'active' : '' }}">
                    <a href="{{ route(Auth::user()->role . '.logs') }}">
                        <i class="fas fa-clipboard-list fa-lg" style="margin-right: 10px; color: #67748e;"></i>
                        <span>Log Aktivitas</span>
                    </a>
                </li>
                @endif
            @endif
        </ul>

        <div class="logout-btn">
          <form action="{{ route('logout') }}" method="POST" id="logout-form">
            @csrf
            <a href="#" onclick="document.getElementById('logout-form').submit();" class="btn btn-primary">
              <img src="{{ asset('assets/img/icon/lock-out.svg') }}" class="me-2" alt="">Logout
            </a>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="page-wrapper bg-wrapper">
    <div class="content">
      @yield('content')
    </div>
  </div>

</div>

<div class="sidebar-overlay" data-reff=""></div>

<script src="{{ asset('assets/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('assets/js/popper.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>

<script src="{{ asset('assets/plugins/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('assets/plugins/datatables/datatables.min.js') }}"></script>

<script src="{{ asset('assets/js/jquery.slimscroll.js') }}"></script>
<script src="{{ asset('assets/js/select2.min.js') }}"></script>
<script src="{{ asset('assets/js/moment.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap-datetimepicker.min.js') }}"></script>

<script src="{{ asset('assets/js/app.js') }}"></script>

@stack('scripts')
</body>
</html>

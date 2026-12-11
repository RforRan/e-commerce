<!--start sidebar-->
<aside class="sidebar-wrapper">
    <div class="sidebar-header">
        <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
            <div class="logo-icon">
                <img src="{{ asset('admin/images/logo-icon.png') }}" class="logo-img" alt="Roksyn">
            </div>
            <div class="logo-name flex-grow-1">
                <h5 class="mb-0 text-white">Roksyn</h5>
            </div>
        </a>
        <div class="sidebar-close ms-auto">
            <span class="material-symbols-outlined">close</span>
        </div>
    </div>
    <div class="sidebar-nav" data-simplebar="true">
        <ul class="metismenu" id="menu">
            <li class="{{ request()->routeIs('admin.dashboard') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">home</span></div>
                    <div class="menu-title">Dashboard</div>
                </a>
            </li>

            <li class="menu-label">eCommerce</li>
            <li class="{{ request()->routeIs('admin.product*', 'admin.add-product', 'admin.customers*', 'admin.order*') ? 'mm-active' : '' }}">
                <a href="javascript:;" class="has-arrow">
                    <div class="parent-icon"><span class="material-symbols-outlined">shopping_cart</span></div>
                    <div class="menu-title">Store Management</div>
                </a>
                <ul>
                    <li class="{{ request()->routeIs('admin.add-product') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.add-product') }}"><span class="material-symbols-outlined">arrow_right</span>Add Product</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.product', 'admin.product.edit') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.product') }}"><span class="material-symbols-outlined">arrow_right</span>Products</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.customers*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.customers') }}"><span class="material-symbols-outlined">arrow_right</span>Customers</a>
                    </li>
                    <li class="{{ request()->routeIs('admin.order*') ? 'mm-active' : '' }}">
                        <a href="{{ route('admin.order') }}"><span class="material-symbols-outlined">arrow_right</span>Orders</a>
                    </li>
                </ul>
            </li>

            <li class="menu-label">Analytics &amp; Reports</li>
            <li class="{{ request()->routeIs('admin.chart') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.chart') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">monitoring</span></div>
                    <div class="menu-title">Sales Analytics</div>
                </a>
            </li>
            <li class="{{ request()->routeIs('admin.data*') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.data') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">backup_table</span></div>
                    <div class="menu-title">Sales Report</div>
                </a>
            </li>

            <li class="menu-label">Account &amp; Store</li>
            <li class="{{ request()->routeIs('admin.profile') ? 'mm-active' : '' }}">
                <a href="{{ route('admin.profile') }}">
                    <div class="parent-icon"><span class="material-symbols-outlined">account_circle</span></div>
                    <div class="menu-title">Admin Profile</div>
                </a>
            </li>
            <li>
                <a href="{{ route('landing.index') }}" target="_blank" rel="noopener">
                    <div class="parent-icon"><span class="material-symbols-outlined">storefront</span></div>
                    <div class="menu-title">View Storefront</div>
                </a>
            </li>
        </ul>
    </div>
    <div class="sidebar-bottom dropdown dropup-center dropup">
        <div class="dropdown-toggle d-flex align-items-center px-3 gap-3 w-100 h-100" data-bs-toggle="dropdown">
            <div class="user-img">
                <img src="{{ asset('admin/images/avatars/01.png') }}" alt="{{ auth('admin')->user()?->name ?? 'Admin' }}">
            </div>
            <div class="user-info">
                <h5 class="mb-0 user-name">{{ auth('admin')->user()?->name ?? 'Admin' }}</h5>
                <p class="mb-0 user-designation">Administrator</p>
            </div>
        </div>
        <ul class="dropdown-menu dropdown-menu-end">
            <li>
                <a class="dropdown-item" href="{{ route('admin.profile') }}">
                    <span class="material-symbols-outlined me-2">account_circle</span><span>Profile</span>
                </a>
            </li>
            <li>
                <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                    <span class="material-symbols-outlined me-2">dashboard</span><span>Dashboard</span>
                </a>
            </li>
            <li>
                <div class="dropdown-divider mb-0"></div>
            </li>
            <li>
                <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="dropdown-item">
                        <span class="material-symbols-outlined me-2">logout</span><span>Logout</span>
                    </button>
                </form>
            </li>
        </ul>
    </div>
</aside>
<!--end sidebar-->

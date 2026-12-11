<!--start header-->
<header class="top-header">
    <nav class="navbar navbar-expand justify-content-between">
        <div class="btn-toggle-menu">
            <span class="material-symbols-outlined">menu</span>
        </div>

        <form action="{{ route('admin.order') }}" method="GET" class="position-relative search-bar d-lg-block d-none">
            <input class="form-control form-control-sm rounded-5 px-5" type="search" name="search"
                   value="{{ request('search') }}" placeholder="Search orders or customers...">
            <span class="material-symbols-outlined position-absolute ms-3 translate-middle-y start-0 top-50">search</span>
        </form>

        <ul class="navbar-nav top-right-menu gap-2">
            <li class="nav-item d-lg-none d-block">
                <a class="nav-link" href="{{ route('admin.order') }}" title="Search Orders">
                    <span class="material-symbols-outlined">search</span>
                </a>
            </li>
            <li class="nav-item dark-mode">
                <a class="nav-link dark-mode-icon" href="javascript:;" title="Toggle Theme">
                    <span class="material-symbols-outlined">dark_mode</span>
                </a>
            </li>
            <li class="nav-item dropdown dropdown-large">
                <a class="nav-link dropdown-toggle dropdown-toggle-nocaret" href="javascript:;" data-bs-toggle="dropdown">
                    <div class="position-relative">
                        @if ($adminPendingOrdersCount > 0)
                            <span class="notify-badge">{{ $adminPendingOrdersCount }}</span>
                        @endif
                        <span class="material-symbols-outlined">notifications_none</span>
                    </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end mt-lg-2">
                    <a href="{{ route('admin.order') }}">
                        <div class="msg-header">
                            <p class="msg-header-title">Order Alerts</p>
                            <p class="msg-header-clear ms-auto">{{ $adminPendingOrdersCount }} Pending</p>
                        </div>
                    </a>
                    <div class="header-notifications-list">
                        @forelse ($adminLatestNotifications as $notifOrder)
                            <a class="dropdown-item" href="{{ route('admin.order.show', $notifOrder) }}">
                                <div class="d-flex align-items-center">
                                    <div class="notify {{ $notifOrder->payment_status === 'paid' ? 'text-success' : 'text-primary' }} border">
                                        <span class="material-symbols-outlined">
                                            {{ $notifOrder->payment_status === 'paid' ? 'payments' : 'add_shopping_cart' }}
                                        </span>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="msg-name">
                                            #{{ $notifOrder->order_number }}
                                            <span class="msg-time float-end">{{ $notifOrder->created_at?->diffForHumans() }}</span>
                                        </h6>
                                        <p class="msg-info">
                                            {{ $notifOrder->recipient_name }} &bull; {{ $notifOrder->formatted_total }}
                                            ({{ $notifOrder->payment_status_label }})
                                        </p>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <div class="dropdown-item text-center text-secondary py-3">
                                Belum ada notifikasi order baru.
                            </div>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.order') }}">
                        <div class="text-center msg-footer">View All Orders</div>
                    </a>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-bs-toggle="offcanvas" href="#ThemeCustomizer" title="Theme Customizer">
                    <span class="material-symbols-outlined">settings</span>
                </a>
            </li>
        </ul>
    </nav>
</header>
<!--end header-->

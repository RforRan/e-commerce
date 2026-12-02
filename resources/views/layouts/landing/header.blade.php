<!-- Header Section Begin -->
    <header class="header-section">
        <div class="header-top">
            <div class="container">
                <div class="ht-left">
                    <div class="mail-service">
                        <i class=" fa fa-envelope"></i>
                        ecommerce@gmail.com
                    </div>
                    <div class="phone-service">
                        <i class=" fa fa-phone"></i>
                        +628123456789
                    </div>
                </div>
                <div class="ht-right">
                    @auth('web')
                        <div class="login-panel d-inline-flex align-items-center" style="gap: 10px;">
                            <a href="{{ route('landing.profile') }}" class="text-dark" style="text-decoration: none;" title="My Account">
                                <i class="fa fa-user"></i> {{ auth('web')->user()->name }}
                            </a>
                            <form action="{{ route('landing.logout') }}" method="POST" class="d-inline m-0">
                                @csrf
                                <button type="submit" class="btn btn-link p-0 text-dark" style="font-size: 14px; text-decoration: none;">Logout</button>
                            </form>
                        </div>
                    @else
                        <a href="{{ route('landing.login') }}" class="login-panel"><i class="fa fa-user"></i>Login</a>
                    @endauth
                    <div class="lan-selector">
                        <select class="language_drop" name="countries" id="countries" style="width:300px;">
                            <option value='yt' data-image="{{ asset('landing/img/flag-1.jpg') }}" data-imagecss="flag yt"
                                data-title="English">English</option>
                            <option value='yu' data-image="{{ asset('landing/img/flag-2.jpg') }}" data-imagecss="flag yu"
                                data-title="Bangladesh">German </option>
                        </select>
                    </div>
                    <div class="top-social">
                        <a href="#"><i class="ti-facebook"></i></a>
                        <a href="#"><i class="ti-twitter-alt"></i></a>
                        <a href="#"><i class="ti-linkedin"></i></a>
                        <a href="#"><i class="ti-pinterest"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="container">
            <div class="inner-header">
                <div class="row">
                    <div class="col-lg-2 col-md-2">
                        <div class="logo">
                            <a href="{{ route('landing.index') }}">
                                <img src="{{ asset('landing/img/fashstore.png') }}" alt="FashStore">
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-7 col-md-7">
                        <div class="advanced-search">
                            <button type="button" class="category-btn">All Categories</button>
                            <form action="{{ route('landing.shop') }}" method="GET" class="input-group">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="What do you need?">
                                <button type="submit"><i class="ti-search"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="col-lg-3 text-right col-md-3">
                        <ul class="nav-right">
                            <li class="heart-icon">
                                <a href="{{ route('landing.wishlist') }}">
                                    <i class="icon_heart_alt"></i>
                                    <span>{{ $headerWishlistCount ?? 0 }}</span>
                                </a>
                            </li>
                            <li class="cart-icon">
                                <a href="{{ route('landing.cart') }}">
                                    <i class="icon_bag_alt"></i>
                                    <span>{{ $headerCartCount ?? 0 }}</span>
                                </a>
                                <div class="cart-hover">
                                    <div class="select-items">
                                        @if (($headerCartItems ?? collect())->isEmpty())
                                            <p class="text-center text-muted py-3 mb-0">Keranjang kosong.</p>
                                        @else
                                            <table>
                                                <tbody>
                                                    @foreach ($headerCartItems as $cartItem)
                                                        <tr>
                                                            <td class="si-pic">
                                                                <img src="{{ $cartItem->product->thumbnail_url }}" alt="{{ $cartItem->product->name }}" style="width: 70px; height: 70px; object-fit: contain;">
                                                            </td>
                                                            <td class="si-text">
                                                                <div class="product-selected">
                                                                    <p>{{ $cartItem->product->formatted_price }} x {{ $cartItem->quantity }}</p>
                                                                    <h6>{{ $cartItem->product->name }} @if($cartItem->size) ({{ $cartItem->size }}) @endif</h6>
                                                                </div>
                                                            </td>
                                                            <td class="si-close">
                                                                <form action="{{ route('landing.cart.destroy', $cartItem) }}" method="POST" class="d-inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="border-0 bg-transparent p-0" style="cursor: pointer;" title="Hapus">
                                                                        <i class="ti-close"></i>
                                                                    </button>
                                                                </form>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        @endif
                                    </div>
                                    <div class="select-total">
                                        <span>total:</span>
                                        <h5>{{ $headerCartTotalFormatted ?? 'Rp 0' }}</h5>
                                    </div>
                                    <div class="select-button">
                                        <a href="{{ route('landing.cart') }}" class="primary-btn view-card">VIEW CART</a>
                                        <a href="{{ route('landing.checkout') }}" class="primary-btn checkout-btn">CHECK OUT</a>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div class="nav-item">
            <div class="container">
                <div class="nav-depart">
                    <div class="depart-btn">
                        <i class="ti-menu"></i>
                        <span>All departments</span>
                        <ul class="depart-hover">
                            <li><a href="{{ route('landing.shop') }}">All Products</a></li>
                            <li><a href="{{ route('landing.shop', ['category' => 'women']) }}">Women’s Clothing</a></li>
                            <li><a href="{{ route('landing.shop', ['category' => 'men']) }}">Men’s Clothing</a></li>
                        </ul>
                    </div>
                </div>
                <nav class="nav-menu mobile-menu">
                    <ul>
                        <li class="{{ request()->routeIs('landing.index') ? 'active' : '' }}"><a href="{{ route('landing.index') }}">Home</a></li>
                        <li class="{{ request()->routeIs('landing.shop') ? 'active' : '' }}"><a href="{{ route('landing.shop') }}">Shop</a></li>
                        <li><a href="#">Collection</a>
                            <ul class="dropdown">
                                <li><a href="{{ route('landing.shop', ['category' => 'men']) }}">Men's</a></li>
                                <li><a href="{{ route('landing.shop', ['category' => 'women']) }}">Women's</a></li>
                            </ul>
                        </li>
                        <li><a href="{{ route('landing.contact') }}">Contact</a></li>
                        <li><a href="#">Pages</a>
                            <ul class="dropdown">
                                <li><a href="{{ route('landing.product') }}">Product Detail</a></li>
                                <li><a href="{{ route('landing.wishlist') }}">Wishlist</a></li>
                                <li><a href="{{ route('landing.cart') }}">Shopping Cart</a></li>
                                <li><a href="{{ route('landing.checkout') }}">Checkout</a></li>
                                @auth('web')
                                    <li><a href="{{ route('landing.profile') }}">My Account</a></li>
                                    <li><a href="{{ route('landing.orders.index') }}">My Orders</a></li>
                                @endauth
                                @guest('web')
                                    <li><a href="{{ route('landing.register') }}">Register</a></li>
                                    <li><a href="{{ route('landing.login') }}">Login</a></li>
                                @endguest
                            </ul>
                        </li>
                    </ul>
                </nav>
                <div id="mobile-menu-wrap"></div>
            </div>
        </div>
    </header>
    <!-- Header End -->
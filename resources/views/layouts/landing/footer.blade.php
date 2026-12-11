<!-- Footer Section Begin -->
    <footer class="footer-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-3">
                    <div class="footer-left">
                        <div class="footer-logo">
                            <a href="{{ route('landing.index') }}"><img src="{{ asset('landing/img/fashstore.png') }}" alt="FashStore"></a>
                        </div>
                        <ul>
                            <li>Address: Semarang City, Central Java, Indonesia</li>
                            <li>Phone: +628123456789</li>
                            <li>Email: fashstore@gmail.com</li>
                        </ul>
                        <div class="footer-social">
                            <a href="#"><i class="fa fa-facebook"></i></a>
                            <a href="#"><i class="fa fa-instagram"></i></a>
                            <a href="#"><i class="fa fa-twitter"></i></a>
                            <a href="#"><i class="fa fa-pinterest"></i></a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 offset-lg-1">
                    <div class="footer-widget">
                        <h5>Information</h5>
                        <ul>
                            <li><a href="{{ route('landing.index') }}">Home</a></li>
                            <li><a href="{{ route('landing.checkout') }}">Checkout</a></li>
                            <li><a href="{{ route('landing.contact') }}">Contact</a></li>
                            <li><a href="{{ route('landing.shop') }}">Shop</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-2">
                    <div class="footer-widget">
                        <h5>My Account</h5>
                        <ul>
                            <li><a href="{{ route('landing.profile') }}">My Account</a></li>
                            <li><a href="{{ route('landing.orders.index') }}">My Orders</a></li>
                            <li><a href="{{ route('landing.wishlist') }}">Wishlist</a></li>
                            <li><a href="{{ route('landing.cart') }}">Shopping Cart</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="newslatter-item">
                        <h5>Join Our Newsletter Now</h5>
                        <p>Get E-mail updates about our latest shop and special offers.</p>
                        <form action="#" class="subscribe-form">
                            <input type="text" placeholder="Enter Your Mail">
                            <button type="button">Subscribe</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="copyright-reserved">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="copyright-text">
                            Copyright &copy; {{ date('Y') }} FashStore. All rights reserved.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
    <!-- Footer Section End -->
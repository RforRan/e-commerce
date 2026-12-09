@php
    $isWishlisted = in_array($product->id, $headerWishlistProductIds ?? [], true);
@endphp

<div class="product-item">
    <div class="pi-pic" style="aspect-ratio: 4 / 5; background-color: #f8f9fa; border: 1px solid #f0f0f0;">
        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; min-width: 0; object-fit: contain; object-position: center;">
        <div class="icon">
            <form action="{{ route('landing.wishlist.toggle', $product) }}" method="POST" class="d-inline m-0">
                @csrf
                <button type="submit" class="border-0 bg-transparent p-0" style="color: inherit; cursor: pointer;" title="{{ $isWishlisted ? 'Hapus dari Wishlist' : 'Tambah ke Wishlist' }}">
                    <i class="{{ $isWishlisted ? 'icon_heart text-danger' : 'icon_heart_alt' }}"></i>
                </button>
            </form>
        </div>
        <ul>
            <li class="w-icon active">
                <form action="{{ route('landing.cart.store') }}" method="POST" class="d-inline m-0">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="border-0 text-white" style="background: #e7ab3c; padding: 16px 18px 12px 19px; cursor: pointer; display: block; font-size: 16px; font-weight: 700;" title="Add To Cart">
                        <i class="icon_bag_alt"></i>
                    </button>
                </form>
            </li>
            <li class="quick-view"><a href="{{ route('landing.product.show', $product) }}">+ Quick View</a></li>
            <li class="w-icon"><a href="{{ route('landing.product.show', $product) }}"><i class="fa fa-random"></i></a></li>
        </ul>
    </div>
    <div class="pi-text">
        <div class="catagory-name">{{ $product->category?->name ?? 'Uncategorized' }}</div>
        <a href="{{ route('landing.product.show', $product) }}">
            <h5>{{ $product->name }}</h5>
        </a>
        <div class="product-price">
            {{ $product->formatted_price }}
        </div>
    </div>
</div>

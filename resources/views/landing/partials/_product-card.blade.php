<div class="product-item">
    <div class="pi-pic" style="aspect-ratio: 4 / 5; background-color: #f8f9fa; border: 1px solid #f0f0f0;">
        <img src="{{ $product->thumbnail_url }}" alt="{{ $product->name }}" style="width: 100%; height: 100%; min-width: 0; object-fit: contain; object-position: center;">
        <div class="icon">
            <i class="icon_heart_alt"></i>
        </div>
        <ul>
            <li class="w-icon active"><a href="{{ route('landing.product.show', $product) }}"><i class="icon_bag_alt"></i></a></li>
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

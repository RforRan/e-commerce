<form action="{{ route('landing.shop') }}" method="GET">
    @if (request('search'))
        <input type="hidden" name="search" value="{{ request('search') }}">
    @endif
    @if (request('sort'))
        <input type="hidden" name="sort" value="{{ request('sort') }}">
    @endif

    <div class="filter-widget">
        <h4 class="fw-title">Categories</h4>
        <ul class="filter-catagories">
            <li>
                <a href="{{ route('landing.shop', request()->except(['category', 'page'])) }}"
                   class="{{ ! request('category') ? 'font-weight-bold text-warning' : '' }}">All Categories</a>
            </li>
            @foreach ($categories as $category)
                <li>
                    <a href="{{ route('landing.shop', array_merge(request()->except(['page']), ['category' => $category->slug])) }}"
                       class="{{ request('category') === $category->slug ? 'font-weight-bold text-warning' : '' }}">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    @if ($brands->isNotEmpty())
        <div class="filter-widget">
            <h4 class="fw-title">Brand</h4>
            <div class="fw-brand-check">
                @foreach ($brands as $brand)
                    @php
                        $brandId = 'bc-' . \Illuminate\Support\Str::slug($brand);
                        $selectedBrands = (array) request('brands', []);
                    @endphp
                    <div class="bc-item">
                        <label for="{{ $brandId }}">
                            {{ $brand }}
                            <input type="checkbox" name="brands[]" value="{{ $brand }}" id="{{ $brandId }}"
                                   {{ in_array($brand, $selectedBrands, true) ? 'checked' : '' }}>
                            <span class="checkmark"></span>
                        </label>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="filter-widget">
        <h4 class="fw-title">Price (Rp)</h4>
        <div class="filter-range-wrap">
            <div class="row no-gutters">
                <div class="col-6 pr-1">
                    <input type="number" min="0" step="1000" name="min_price" value="{{ request('min_price') }}"
                           class="form-control form-control-sm" placeholder="Min Rp">
                </div>
                <div class="col-6 pl-1">
                    <input type="number" min="0" step="1000" name="max_price" value="{{ request('max_price') }}"
                           class="form-control form-control-sm" placeholder="Max Rp">
                </div>
            </div>
        </div>
        <button type="submit" class="filter-btn border-0 mt-3">Filter</button>
    </div>

    @if ($sizes->isNotEmpty())
        <div class="filter-widget">
            <h4 class="fw-title">Size</h4>
            <div class="fw-size-choose">
                @foreach ($sizes as $size)
                    @php $sizeId = 'size-' . \Illuminate\Support\Str::slug($size); @endphp
                    <div class="sc-item">
                        <input type="radio" name="size" value="{{ $size }}" id="{{ $sizeId }}"
                               {{ request('size') === $size ? 'checked' : '' }} onchange="this.form.submit()">
                        <label for="{{ $sizeId }}" class="{{ request('size') === $size ? 'active' : '' }}">{{ $size }}</label>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($tags->isNotEmpty())
        <div class="filter-widget">
            <h4 class="fw-title">Tags</h4>
            <div class="fw-tags">
                @foreach ($tags as $tag)
                    <a href="{{ route('landing.shop', array_merge(request()->except(['page']), ['tag' => $tag->slug])) }}"
                       class="{{ request('tag') === $tag->slug ? 'bg-warning text-white' : '' }}">
                        {{ $tag->name }}
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    @if (request()->hasAny(['category', 'brands', 'min_price', 'max_price', 'size', 'tag', 'search', 'sort']))
        <div class="filter-widget">
            <a href="{{ route('landing.shop') }}" class="filter-btn d-inline-block text-center">Reset Filter</a>
        </div>
    @endif
</form>

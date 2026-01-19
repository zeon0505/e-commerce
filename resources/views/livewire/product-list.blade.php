<div>
    @foreach($products as $product)
    <!-- Product Card -->
    <div class="product-card">
        <div class="product-image">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
            @else
                <i class="fas fa-tshirt"></i>
            @endif
            <span class="product-badge">New</span>
        </div>
        <div class="product-info">
            <h3>{{ $product->name }}</h3>
            <p>{{ $product->category ?? 'Premium Fashion' }} • {{ $product->description ?? 'Premium Quality' }}</p>
            <div class="product-rating">
                <i class="fas fa-star"></i> 4.9 (128)
            </div>
            <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
            <button class="product-button">Add to Cart</button>
        </div>
    </div>
    @endforeach
</div>

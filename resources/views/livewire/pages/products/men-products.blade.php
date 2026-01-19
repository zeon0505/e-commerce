<div>
    <!-- Page Header dengan Style Matching -->
    <section class="page-header" style="background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%); padding: 5rem 2rem 3rem; position: relative; overflow: hidden;">
        <div style="content: ''; position: absolute; top: -50%; right: -10%; width: 600px; height: 600px; background: rgba(255, 107, 107, 0.1); border-radius: 50%;"></div>
        <div class="container" style="position: relative; z-index: 2;">
            <h1 style="font-size: 3rem; font-weight: 800; color: #ffffff; margin-bottom: 1rem;">Men's <span style="background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Fashion</span></h1>
            <p style="font-size: 1.1rem; color: #e0e0e0;">Discover the latest trends in men's clothing and accessories</p>
        </div>
    </section>

    <!-- Filter & Search Section -->
    <section style="background: #f8f9fa; padding: 2rem 0; border-bottom: 2px solid #dee2e6;">
        <div class="container">
            <div class="row g-3 align-items-center">
                <!-- Search Box -->
                <div class="col-md-4">
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #666666; z-index: 2;"></i>
                        <input type="text" wire:model.live="search" placeholder="Search products..." 
                               class="search-input"
                               style="width: 100%; padding: 0.75rem 1rem 0.75rem 2.5rem; border: 2px solid #dee2e6; border-radius: 50px; font-weight: 600; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); outline: none;">
                    </div>
                </div>

                <!-- Price Filter -->
                <div class="col-md-3">
                    <select wire:model.live="priceRange" class="custom-select-smooth"
                            style="width: 100%; padding: 0.75rem 2.5rem 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 50px; font-weight: 600; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; outline: none; appearance: none; background: white url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23666%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat; background-position: right 1rem center; background-size: 1.2em;">
                        <option value="all">All Prices</option>
                        <option value="under-500k">Under Rp 500.000</option>
                        <option value="500k-1m">Rp 500K - 1M</option>
                        <option value="above-1m">Above Rp 1M</option>
                    </select>
                </div>

                <!-- Sort -->
                <div class="col-md-3">
                    <select wire:model.live="sortBy" class="custom-select-smooth"
                            style="width: 100%; padding: 0.75rem 2.5rem 0.75rem 1rem; border: 2px solid #dee2e6; border-radius: 50px; font-weight: 600; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; outline: none; appearance: none; background: white url('data:image/svg+xml;charset=UTF-8,%3csvg xmlns=%27http://www.w3.org/2000/svg%27 viewBox=%270 0 24 24%27 fill=%27none%27 stroke=%27%23666%27 stroke-width=%272%27 stroke-linecap=%27round%27 stroke-linejoin=%27round%27%3e%3cpolyline points=%276 9 12 15 18 9%27%3e%3c/polyline%3e%3c/svg%3e') no-repeat; background-position: right 1rem center; background-size: 1.2em;">
                        <option value="latest">Latest</option>
                        <option value="price-low">Price: Low to High</option>
                        <option value="price-high">Price: High to Low</option>
                        <option value="name">Name: A-Z</option>
                    </select>
                </div>

                <!-- Results Count -->
                <div class="col-md-2 text-end">
                    <span style="font-weight: 700; color: #1a1a2e;">{{ $products->total() }} Products</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Grid -->
    <section style="padding: 5rem 2rem; background: #ffffff;">
        <div class="container">
            @if($products->count() > 0)
            <div class="row g-4">
                @foreach($products as $product)
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="product-card" style="background: #ffffff; border-radius: 15px; overflow: hidden; transition: all 0.3s ease; cursor: pointer; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08); border: 1px solid #f0f0f0;">
                        <div class="product-image" style="width: 100%; height: 280px; background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%); display: flex; align-items: center; justify-content: center; font-size: 3rem; color: white; position: relative; overflow: hidden;">
                            @if($product->image)
                                <img src="{{ $product->image }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
                            @else
                                <i class="fas fa-tshirt"></i>
                            @endif
                            <span style="position: absolute; top: 10px; right: 10px; background: #ff6b6b; color: white; padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; z-index: 10;">NEW</span>
                        </div>
                        <div style="padding: 1.5rem;">
                            <h3 style="font-size: 1.1rem; color: #1a1a2e; margin-bottom: 0.5rem; font-weight: 700;">{{ $product->name }}</h3>
                            <p style="font-size: 0.85rem; color: #666666; margin-bottom: 1rem;">{{ $product->description ?? 'Premium Quality Fashion' }}</p>
                            <div style="font-size: 0.95rem; color: #ff6b6b; margin-bottom: 0.8rem; font-weight: 600;">
                                <i class="fas fa-star"></i> 4.9 (128)
                            </div>
                            <div style="font-size: 1.4rem; font-weight: 800; color: #ff6b6b; margin-bottom: 1rem;">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                            <button wire:click="addToCart({{ $product->id }})" style="width: 100%; padding: 0.7rem; background: linear-gradient(135deg, #1a1a2e 0%, #ff6b6b 100%); color: white; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: all 0.3s ease;">
                                <i class="fas fa-shopping-cart me-2"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="mt-5 d-flex justify-content-center">
                {{ $products->links() }}
            </div>
            @else
            <!-- Empty State -->
            <div class="text-center" style="padding: 5rem 2rem;">
                <i class="fas fa-search" style="font-size: 5rem; color: #dee2e6; margin-bottom: 2rem;"></i>
                <h3 style="color: #1a1a2e; font-weight: 700; margin-bottom: 1rem;">No products found</h3>
                <p style="color: #666666; margin-bottom: 2rem;">Try adjusting your filters or search terms</p>
                <button wire:click="$set('search', '')" style="padding: 0.9rem 2.8rem; background: linear-gradient(135deg, #ff6b6b 0%, #ff8787 100%); color: white; border: none; border-radius: 50px; font-weight: 700; cursor: pointer;">
                    Clear Filters
                </button>
            </div>
            @endif
        </div>
    </section>

    <style>
        /* Product Card Hover */
        .product-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .product-card button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 107, 107, 0.3);
        }

        /* Smooth Input & Select Effects */
        .search-input:focus {
            border-color: #ff6b6b !important;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.15);
            transform: translateY(-2px);
        }

        .custom-select-smooth {
            position: relative;
        }

        .custom-select-smooth:hover {
            border-color: #ff6b6b;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.1);
            transform: translateY(-2px);
        }

        .custom-select-smooth:focus {
            border-color: #ff6b6b !important;
            box-shadow: 0 6px 20px rgba(255, 107, 107, 0.2);
            transform: translateY(-3px);
        }

        /* Smooth Option Appearance - Browser specific */
        .custom-select-smooth option {
            padding: 12px 16px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .custom-select-smooth option:hover {
            background: linear-gradient(to right, rgba(255, 107, 107, 0.05), transparent);
            color: #ff6b6b;
        }

        .custom-select-smooth option:checked {
            background: linear-gradient(135deg, #ff6b6b, #ff8787);
            color: white;
            font-weight: 700;
        }
    </style>
</div>

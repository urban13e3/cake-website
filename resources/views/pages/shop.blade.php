<x-app-layout>
    <section class="menu-section" style="padding-top: 120px;">
      <div class="section-content">
        <h2 class="section-title">Our Best Sellers</h2>
        {{-- search bar --}}
        <div class="mb-8 flex justify-center">
          <form action="{{ route('cakes.shop') }}" method="GET" class="w-full max-w-md flex gap-2">
            <div class="relative w-full">
              <input 
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search cakes by name or description..."
                class="w-full pl-10 pr-4 py-2 rounded-lg border border-[#5e1f12]/20 focus:outline-none focus:border-[#5e1f12] focus:ring-1 focus:ring-[#5e1f12]">
              <span class="absolute left-3 top-2.5 text-gray-400">
                <i class="fa-solid fa-magnifying-glass"></i>
              </span>
            </div>
            <button type="submit" class="brand-bg-brown text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90 transition">
              Search
            </button>
            @if(request('search'))
                <a href="{{ route('cakes.home') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg flex items-center hover:bg-gray-300">
                    Reset
                </a>
            @endif
          </form>
        </div>

        <div class="menu-grid">
          {{-- Blade directive for adding new cakes --}}
         @foreach ($cakes as $cake)
          <div class="cake-card">
            {{-- <img src="{{ asset($cake->image_path) }}" alt="{{ $cake->name }}"> --}}
            <img 
    src="{{ $cake->image_path ? asset($cake->image_path) : asset('images/logo.png') }}" 
    alt="{{ $cake->name }}" 
    onerror="this.onerror=null; this.src='{{ asset('images/logo.png') }}';"
    class="w-full h-48 object-cover rounded-t-xl"
/>
            <h3>{{ $cake->name }}</h3>
            <p>{{ $cake->description }}</p> 
            <span class="price">₦{{ number_format($cake->price) }}</span>
            
            <!-- Clean, semantic HTML form -->
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <!-- Input to send which cake or quantity if needed -->
                <input type="hidden" name="cake_id" value="{{ $cake->id }}">

              {{-- Size Selection  --}}
              <div class="form-group">
                <label for="size-{{ $cake->id }}">Size:</label>
                <select name="size" id="size-{{ $cake->id }}" class="size-select">
                  <option value="Small">Small (8 inches)</option>
                  <option value="Medium" selected>Medium (10 inches)</option>
                  <option value="Large">Large (12 inches)</option>
                </select>
              </div>

              {{-- Quantity Input --}}
              <div class="form-group">
                <label for="qty-{{ $cake->id }}">Qty:</label>
                <input 
                    type="number" 
                    name="quantity" 
                    id="qty-{{ $cake->id }}" 
                    value="{{ $cake->stock > 0 ? 1 : 0 }}" 
                    min="{{ $cake->stock > 0 ? 1 : 0 }}" 
                    max="{{ $cake->stock }}" 
                    class="qty-input"
                    @if($cake->stock <= 0) disabled @endif
                >
              </div>

              {{-- Stock display --}}
              <p class="cake-stock-status">
                @if ($cake->stock >0)
                  <span class= "stock-available">{{$cake->stock}} left in stock</span>
                @else
                  <span class="stock-out">Out of Stock</span>
                @endif
              </p>

              
              <button 
                  type="submit" 
                  class="card-btn add-to-cart"
                  @if($cake->stock <= 0) disabled style="background-color: #cccccc; cursor: not-allowed;" @endif
              >
                  {{ $cake->stock > 0 ? 'Add to cart' : 'Sold Out' }}
              </button>
            </form>
          </div>
        @endforeach
        </div>
        {{-- Pagination --}}
        <div class="mt-12">
            {{ $cakes->links('vendor.pagination.custom') }}
        </div>
      </div>
    </section>
</x-app-layout>
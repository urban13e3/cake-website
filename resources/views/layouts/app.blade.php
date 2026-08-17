<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-authenticated" content="{{ auth()->check() ? 'true': 'false' }}">
    <title>Creamy Cakes</title>
    
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <link rel="stylesheet" href="{{ asset('styles.css') }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/css/intlTelInput.css">

    <style>
      .iti {
        width: 100% !important;
        display: block;
      }
      .iti__country-list {
        border-radius: 0.5rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        z-index: 99;
      }
      .brand-bg-brown {
        background-color: #5e1f12;
      }
      .brand-bg-brown:hover {
        background-color: #47170d;
      }
      .brand-text-brown {
        color: #5e1f12;
      }
      .brand-bg-cream {
        background-color: #fff8e1;
      }
      .focus-brand-ring:focus {
        outline: none;
        border-color: #5e1f12 !important;
        box-shadow: 0 0 0 2px rgba(94, 31, 18, 0.2) !important;
      }
    </style>
  </head>
  <body>
    <header>
      <nav class="nav-bar">
        <div class="nav-left">
          <h1 class="logo">
            <a href="{{ route('cakes.home') }}">
              <img src="{{ asset('images/header-logo.png') }}" alt="🍰 Creamy Cakes Logo" class="h-14 w-auto object-contain">
            </a>
          </h1>
        </div>

        <button class="hamburger" id="menuToggle" type="button" aria-label="Open navigation menu" aria-controls="mainNavigation" aria-expanded="false">
          <span></span>
          <span></span>
          <span></span>
        </button>

        <ul class="nav-menu" id="mainNavigation">
          <li><a href="{{ route('cakes.home') }}">Home</a></li>
          <li><a href="{{ route('cakes.about') }}">About</a></li>
          <li><a href="{{ route('cakes.shop') }}">Menu (Shop)</a></li>
          <li><a href="{{ route('cakes.contact') }}">Contact</a></li>
          @auth
            <li class="mobile-only mobile-account-panel">
              <span class="mobile-account-label">Signed in as</span>
              <span class="mobile-account-name">{{ Auth::user()->name }}</span>
              <div class="mobile-account-actions">
                <a href="{{ route('customer.orders.index') }}" class="mobile-account-link">My Orders</a>
                <form method="POST" action="{{ route('logout') }}" class="mobile-account-form">
                  @csrf
                  <button type="submit" class="mobile-logout">Logout</button>
                </form>
              </div>
            </li>
          @else
            <li class="mobile-only"><a href="{{ route('login') }}">Login</a></li>
            <li class="mobile-only"><a class="mobile-register" href="{{ route('register') }}">Register</a></li>
          @endauth
        </ul>

        <div class="nav-right flex items-center gap-4">
          <!-- Slide-out Drawer Cart Icon Trigger -->
          <button class="cart-icon-btn relative cursor-pointer" id="cartIconBtn" aria-label="Open cart">
            <i class="fa-solid fa-cart-shopping text-lg"></i>
            <span class="cart-count absolute -top-2 -right-2 bg-amber-800 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full" id="cartCount">
              {{ session('cart') ? count(session('cart')) : 0 }}
            </span>
          </button>
          
          <!-- Authentication Links -->
          @auth
            <div class="nav-account flex items-center gap-4">
              <!-- My Orders Link -->
              <a href="{{ route('customer.orders.index') }}" class="text-sm font-semibold text-amber-900 hover:text-amber-700 transition">
                My Orders
              </a>

              <span class="text-gray-300">|</span>

              <!-- User Greeting -->
              <span class="text-sm font-medium text-gray-700">
                Welcome, {{ Auth::user()->name }}
              </span>

              <!-- Logout Button -->
              <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                  Logout
                </button>
              </form>
            </div>
          @else
            <div class="nav-account flex items-center gap-2">
              <a href="{{ route('login') }}" class="nav-login-link text-xs font-semibold brand-text-brown hover:underline">
                Login
              </a>
              <a href="{{ route('register') }}" class="text-xs font-semibold brand-bg-brown text-white px-3.5 py-1.5 rounded-full hover:opacity-90 transition">
                Register
              </a>
            </div>
          @endauth
        </div>
      </nav>
    </header>

    <main>
      {{ $slot }}
    </main>

    <div class="overlay" id="overlay"></div>

    <!-- Cart Drawer -->
    <aside class="cart-drawer" id="cartDrawer">
      <div class="cart-drawer-header">
        <h2><i class="fa-solid fa-cart-shopping"></i> Your Cart</h2>
        <button class="close-btn" id="closeCart" aria-label="Close cart">&times;</button>
      </div>

      <div class="cart-items" id="cartItems">
        @if(session('cart') && count(session('cart')) > 0)
          @foreach(session('cart') as $id => $details)
            <div class="cart-item" data-id="{{ $id }}">
              <img src="{{ asset($details['image_path'] ?? 'images/placeholder.jpg') }}" alt="{{ $details['name'] }}" class="cart-item-img" />
              
              <div class="cart-item-details">
                <h4>{{ $details['name'] }}</h4>
                <p class="cart-item-price">₦{{ number_format($details['price']) }}</p>
                <p class="cart-item-qty">Qty: {{ $details['quantity'] }}</p>
              </div>

              <form action="{{ route('cart.remove') }}" method="POST" class="remove-item-form">
                @csrf
                <input type="hidden" name="id" value="{{ $id }}">
                <button type="submit" class="remove-btn" aria-label="Remove item">
                  <i class="fa-solid fa-trash-can"></i>
                </button>
              </form>
            </div>
          @endforeach
        @endif
      </div>

      @if(!session('cart') || count(session('cart')) == 0)
        <div class="cart-empty-state" id="cartEmptyState" style="display: flex;">
          <i class="fa-solid fa-cake-candles"></i>
          <p>Your cart is empty.</p>
          <button class="about-btn" id="browseMenuBtn">Browse Menu</button>
        </div>
      @else
        <div class="cart-empty-state" id="cartEmptyState" style="display: none;">
          <i class="fa-solid fa-cake-candles"></i>
          <p>Your cart is empty.</p>
          <button class="about-btn" id="browseMenuBtn">Browse Menu</button>
        </div>
      @endif

      <div class="cart-drawer-footer" id="cartDrawerFooter" style="display: {{ (session('cart') && count(session('cart')) > 0) ? 'block' : 'none' }};">
        @php
          $total = 0;
          if(session('cart')) {
              foreach(session('cart') as $details) {
                  $total += $details['price'] * $details['quantity'];
              }
          }
        @endphp
        <div class="cart-subtotal">
          <span>Subtotal</span>
          <span id="cartSubtotal">₦{{ number_format($total) }}</span>
        </div>
        <button class="checkout-btn" id="checkoutBtn">Proceed to Checkout</button>
      </div>
    </aside>

    <!-- Styled Checkout Modal -->
    <div class="modal-overlay" id="checkoutModalOverlay">
      <div class="modal checkout-modal bg-white rounded-2xl shadow-2xl p-6 md:p-8 max-w-lg w-full relative mx-auto my-8 border border-[#5e1f12]/10">
        <button class="close-btn modal-close absolute top-4 right-4 text-[#5e1f12]/50 hover:text-[#5e1f12] text-2xl font-bold transition" id="closeCheckout" aria-label="Close checkout">&times;</button>
        
        <div class="mb-6 border-b border-[#5e1f12]/10 pb-3">
          <h2 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
            <i class="fa-solid fa-bag-shopping"></i> Checkout
          </h2>
          <p class="text-xs text-gray-500 mt-1">Please enter your delivery details to complete your order.</p>
        </div>

        <div class="checkout-grid">
          <form id="checkoutForm" action="{{ route('checkout.order') }}" method="POST" class="space-y-4">
            @csrf

            <div>
              <label for="custName" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Full Name</label>
              <input type="text" id="custName" name="name" value="{{ auth()->user()->name ?? '' }}" required
                class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
            </div>

            <div>
              <label for="custEmail" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Email Address</label>
              <input type="email" id="custEmail" name="email" value="{{ auth()->user()->email ?? '' }}" required
                class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
            </div>

            <div>
              <label for="custPhone" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Phone Number</label>
              <input type="tel" id="custPhone" name="phone" required
                class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200" />
              <input type="hidden" id="custPhoneFull" name="phone_full" />
            </div>

            <div>
              <label for="custAddress" class="block text-xs font-semibold uppercase tracking-wider brand-text-brown mb-1">Delivery Address</label>
              <textarea id="custAddress" name="address" required rows="3" placeholder="Enter full address, landmark, or street..."
                class="w-full px-3.5 py-2.5 brand-bg-cream/40 border border-[#5e1f12]/20 rounded-lg text-gray-800 text-sm focus-brand-ring transition duration-200 resize-none"></textarea>
            </div>

            <button type="submit" class="w-full mt-2 py-3.5 px-4 brand-bg-brown text-white font-semibold rounded-full shadow-md hover:shadow-lg active:scale-[0.99] transition duration-200 flex items-center justify-center gap-2" id="payBtn">
              <i class="fa-solid fa-lock text-xs"></i>
              <span id="payBtnText">Place Order (Cash / Transfer)</span>
            </button>
          </form>
        </div>
      </div>
    </div>

    <footer class="footer">
      <div class="section-content">
        <div class="footer-grid">
          <div class="footer-about">
            <h2>🍰 Creamy Cakes</h2>
            <p>Handcrafted cakes baked fresh with love and premium ingredients.</p>
          </div>
          <div class="footer-contact">
            <h3>Contact</h3>
            <p>📍 Lekki, Lagos</p>
            <p>📞 +234 800 123 4567</p>
          </div>
        </div>
        <hr /><div class="copyright"><p>&copy; 2026 Creamy Cakes. All rights reserved.</p></div>
      </div>
    </footer>

    <!-- Scripts Infrastructure Linkages -->
    <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@23.0.10/build/js/intlTelInput.min.js"></script>
    <script src="{{ asset('script.js') }}"></script>
  </body>
</html>

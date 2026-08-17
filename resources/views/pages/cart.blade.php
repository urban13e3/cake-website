<x-app-layout>
    <section class="cart-section">
        <div class="cart-container">
            <h2 class="cart-title">Your Cake Basket</h2>

            {{-- Display success alerts if any item was updated/removed --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if(count($cart) > 0)
                <div class="cart-wrapper">
                    <!-- Cart Items Table -->
                    <table class="cart-table">
                        <thead>
                            <tr>
                                <th>Product</th>
                                <th>Size</th>
                                <th>Price</th>
                                <th>Quantity</th>
                                <th>Total</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $total = 0; @endphp
                            @foreach($cart as $id => $details)
                                @php $total += $details['price'] * $details['quantity']; @endphp
                                <tr>
                                    <td class="product-cell">
                                        <img src="{{ asset($details['image_path']) }}" alt="{{ $details['name'] }}" class="cart-item-img">
                                        <span class="product-name">{{ $details['name'] }}</span>
                                    </td>
                                    <td><span class="size-badge">{{ $details['size'] }}</span></td>
                                    <td>₦{{ number_format($details['price']) }}</td>
                                    <td>{{ $details['quantity'] }}</td>
                                    <td class="line-total">₦{{ number_format($details['price'] * $details['quantity']) }}</td>
                                    <td>
                                        <!-- Simple Remove Button Form -->
                                        <form action="{{ route('cart.remove') }}" method="POST" style="display:inline;">
                                            @csrf
                                            <input type="hidden" name="id" value="{{ $id }}">
                                            <button type="submit" class="remove-btn">Remove</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <!-- Cart Summary Footer -->
                    <div class="cart-summary">
                        <div class="summary-details">
                            <span class="total-label">Total Amount:</span>
                            <span class="total-price">₦{{ number_format($total) }}</span>
                        </div>
                        <div class="cart-actions">
                            <a href="{{ route('cakes.shop') }}" class="btn-secondary">Continue Shopping</a>
                            <button class="btn-primary">Proceed to Checkout</button>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty Cart State -->
                <div class="empty-cart">
                    <p>Your shopping basket is currently empty!</p>
                    <a href="{{ route('cakes.shop') }}" class="btn-primary">Browse our Menu</a>
                </div>
            @endif
        </div>
    </section>
</x-app-layout>
<x-app-layout>
    <!-- Hero Section -->
    <section class="hero-section" id="home">
      <div class="section-content">
        <div class="hero-details">
          <h1>Freshly Baked Cakes For Every Celebration</h1>
          <p>
            At Creamy Cakes, we create delicious cakes that turn ordinary
            moments into unforgettable memories. Freshly baked, beautifully
            decorated, and made just for you.
          </p>
          <div class="hero-buttons">
            <a href="{{ route('cakes.shop') }}" class="order-now">Order Now</a>
            <a href="{{ route('cakes.shop') }}" class="view-menu">View Menu</a>
          </div>
        </div>
        <div class="hero-image">
          <img src="{{ asset('images/wedding-cake.png') }}" alt="Wedding Celebration cake" />
        </div>
      </div>
    </section>

    <!-- Testimonial Section -->
    <section class="testimonial-section" id="testimonials">
      <div class="section-content">
        <h2 class="section-title">What Our Customers Say</h2>
        <div class="testimonial-grid">
          <div class="testimonial-card">
            <h3>👤 Sarah Johnson</h3><span>★★★★★</span>
            <p>The birthday cake was absolutely stunning and tasted even better than it looked.</p>
          </div>
          <div class="testimonial-card">
            <h3>👤 Michael James</h3><span>★★★★★</span>
            <p>Creamy Cakes exceeded my expectations. The wedding cake was elegant, fresh, and delivered right on time.</p>
          </div>
          <div class="testimonial-card">
            <h3>👤 Emily Williams</h3><span>★★★★★</span>
            <p>Their cupcakes are my absolute favorite. Beautiful presentationand amazing taste every single time.</p>
          </div>
        </div>
      </div>
    </section>
</x-app-layout>
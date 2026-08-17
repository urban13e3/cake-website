<x-app-layout>
  <div class="max-w-4xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-6 font-sans">

    <!-- Header & Navigation -->
    <div class="flex items-center justify-between border-b border-gray-200 pb-5">
      <div>
        <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold brand-text-brown hover:underline block mb-1">
          &larr; Back to Order History
        </a>
        <h1 class="text-2xl font-bold brand-text-brown tracking-tight">Order #{{ $order->id }}</h1>
      </div>
      
      @php
        $status = strtolower($order->status);
        $statusClasses = [
          'pending'   => 'bg-amber-50 text-amber-700 border-amber-200',
          'paid'      => 'bg-blue-50 text-blue-700 border-blue-200',
          'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
          'cancelled' => 'bg-rose-50 text-rose-700 border-rose-200',
        ];
        $badgeClass = $statusClasses[$status] ?? 'bg-gray-50 text-gray-700 border-gray-200';
      @endphp
      <span class="px-3 py-1 text-xs font-medium rounded-md border {{ $badgeClass }}">
        {{ ucfirst($order->status) }}
      </span>
    </div>

    <!-- Order Overview Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <!-- Delivery Details -->
      <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-2">
        <h2 class="text-xs font-bold brand-text-brown uppercase tracking-wider">Delivery Details</h2>
        <div class="text-xs text-gray-600 space-y-1">
          <p><span class="font-semibold text-gray-800">Name:</span> {{ $order->customer_name }}</p>
          <p><span class="font-semibold text-gray-800">Email:</span> {{ $order->customer_email }}</p>
          <p><span class="font-semibold text-gray-800">Phone:</span> {{ $order->customer_phone }}</p>
          <p><span class="font-semibold text-gray-800">Address:</span> {{ $order->delivery_address }}</p>
        </div>
      </div>

      <!-- Summary -->
      <div class="bg-white p-5 rounded-xl border border-gray-200 shadow-sm space-y-2">
        <h2 class="text-xs font-bold brand-text-brown uppercase tracking-wider">Order Summary</h2>
        <div class="text-xs text-gray-600 space-y-1">
          <p><span class="font-semibold text-gray-800">Order Date:</span> {{ $order->created_at->format('M d, Y • h:i A') }}</p>
          <p><span class="font-semibold text-gray-800">Payment Status:</span> {{ ucfirst($order->status) }}</p>
          <p class="pt-2 text-sm font-bold text-gray-900">
            <span>Total Amount:</span> ₦{{ number_format($order->subtotal ?? 0, 2) }}
          </p>
        </div>
      </div>
    </div>

    <!-- Purchased Items Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
  <div class="px-5 py-4 brand-bg-cream border-b border-gray-200">
    <h3 class="text-xs font-bold brand-text-brown uppercase tracking-wider">Items Ordered</h3>
  </div>

  @php
    // Decode cart_items safely regardless of DB storage type
    $items = is_string($order->cart_items) ? json_decode($order->cart_items, true) : ($order->cart_items ?? []);
  @endphp

  <div class="divide-y divide-gray-100">
    @forelse($items as $item)
      @php
        // 1. Get cake ID safely
        $cakeId = $item['id'] ?? $item['cake_id'] ?? null;

        // 2. Query DB directly as backup if image_path is missing from old order records
        $cake = $cakeId ? \App\Models\Cake::find($cakeId) : null;

        // 3. Resolve image path hierarchy: session path -> cake DB path -> header logo fallback
        $rawPath = $item['image_path'] ?? $item['image'] ?? ($cake->image_path ?? $cake->image ?? null);

        if ($rawPath) {
            $imgUrl = str_starts_with($rawPath, 'http') ? $rawPath : asset($rawPath);
        } else {
            $imgUrl = asset('images/header-logo.png');
        }
      @endphp

      <div class="p-4 flex items-center justify-between gap-4 hover:bg-gray-50 transition-colors">
        <div class="flex items-center gap-4">
          <!-- Item Thumbnail with Header Logo Fallback -->
          <img src="{{ $imgUrl }}" 
               alt="{{ $item['name'] ?? 'Cake Item' }}" 
               class="w-14 h-14 object-cover rounded-lg border border-gray-200 flex-shrink-0"
               onerror="this.onerror=null; this.src='{{ asset('images/header-logo.png') }}';" />

          <div>
            <h4 class="text-xs font-bold text-gray-800">{{ $item['name'] ?? ($cake->name ?? 'Cake Item') }}</h4>
            <p class="text-[11px] text-gray-500 mt-0.5">Qty: {{ $item['quantity'] ?? 1 }}</p>
          </div>
        </div>

        <div class="text-right">
          <p class="text-xs font-semibold text-gray-900">
            ₦{{ number_format(($item['price'] ?? ($cake->price ?? 0)) * ($item['quantity'] ?? 1)) }}
          </p>
          <p class="text-[10px] text-gray-400">
            ₦{{ number_format($item['price'] ?? ($cake->price ?? 0)) }} each
          </p>
        </div>
      </div>
    @empty
      <div class="p-6 text-center text-xs text-gray-500">
        No item details available for this order.
      </div>
    @endforelse
  </div>
</div>

  </div>
</x-app-layout>
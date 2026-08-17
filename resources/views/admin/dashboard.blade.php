<x-admin-layout>
  <div class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-[#5e1f12]/10">
      <div>
        <h1 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
          <i class="fa-solid fa-chart-line"></i> Admin Dashboard
        </h1>
        <p class="text-xs text-gray-500 mt-1">Overview of orders, sales, and stock levels.</p>
      </div>

      <a href="{{ route('admin.cakes.create') }}" class="inline-flex items-center gap-2 brand-bg-brown text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow hover:opacity-90 transition w-fit">
        <i class="fa-solid fa-plus text-xs"></i> Add New Cake
      </a>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      
      <!-- Total Revenue -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#5e1f12]/10 flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Revenue</p>
          <h3 class="text-xl font-bold brand-text-brown mt-1">₦{{ number_format($totalRevenue ?? 0) }}</h3>
        </div>
        <div class="w-10 h-10 rounded-full brand-bg-cream flex items-center justify-center text-[#5e1f12] text-lg">
          <i class="fa-solid fa-wallet"></i>
        </div>
      </div>

      <!-- Total Orders -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#5e1f12]/10 flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total Orders</p>
          <h3 class="text-xl font-bold brand-text-brown mt-1">{{ $totalOrders ?? 0 }}</h3>
        </div>
        <div class="w-10 h-10 rounded-full brand-bg-cream flex items-center justify-center text-[#5e1f12] text-lg">
          <i class="fa-solid fa-bag-shopping"></i>
        </div>
      </div>

      <!-- Active Catalog -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#5e1f12]/10 flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cake Catalog</p>
          <h3 class="text-xl font-bold brand-text-brown mt-1">{{ $totalCakes ?? 0 }} Types</h3>
        </div>
        <div class="w-10 h-10 rounded-full brand-bg-cream flex items-center justify-center text-[#5e1f12] text-lg">
          <i class="fa-solid fa-cake-candles"></i>
        </div>
      </div>

      <!-- Low Stock Alert -->
      <div class="bg-white p-5 rounded-2xl shadow-sm border border-[#5e1f12]/10 flex items-center justify-between">
        <div>
          <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Low Stock Warnings</p>
          <h3 class="text-xl font-bold text-amber-600 mt-1">{{ count($lowStockCakes ?? []) }} Items</h3>
        </div>
        <div class="w-10 h-10 rounded-full bg-amber-50 flex items-center justify-center text-amber-600 text-lg">
          <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
      </div>

    </div>

    <!-- Recent Orders Summary -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#5e1f12]/10">
      <h2 class="text-lg font-bold brand-text-brown mb-4 flex items-center gap-2">
        <i class="fa-solid fa-clock-rotate-left text-gray-600"></i> Recent Customer Orders
      </h2>

      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="border-b border-gray-200 text-gray-500 uppercase font-semibold">
              <th class="py-2.5 px-3">Order ID</th>
              <th class="py-2.5 px-3">Customer Name</th>
              <th class="py-2.5 px-3">Phone</th>
              <th class="py-2.5 px-3">Subtotal</th>
              {{-- <th class="py-2.5 px-3">Status</th> --}}
              <th class="py-2.5 px-3 text-right">Date</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($recentOrders as $order)
              <tr class="hover:bg-gray-50">
                <td class="py-3 px-3 font-bold brand-text-brown">#{{ $order->id }}</td>
                <td class="py-3 px-3 text-gray-800 font-medium">{{ $order->customer_name }}</td>
                <td class="py-3 px-3 text-gray-600">{{ $order->customer_phone }}</td>
                <td class="py-3 px-3 font-semibold text-gray-900">₦{{ number_format($order->subtotal, 2) }}</td>
                {{-- <td class="py-3 px-3 font-semibold text-gray-900">{{$order->status}}</td> --}}
                <td class="py-3 px-3 text-right text-gray-400">{{ $order->created_at->format('M d, Y, h:i A') }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-6 text-center text-gray-400">No recent orders found.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

  </div>
</x-admin-layout>
<x-app-layout>
  <div class="max-w-5xl mx-auto py-10 px-4 sm:px-6 lg:px-8 space-y-6 font-sans">

    <!-- Page Title Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-gray-200 pb-5">
      <div>
        <h1 class="text-2xl font-bold brand-text-brown tracking-tight">Order History</h1>
        <p class="text-xs text-gray-500 mt-1">View and track your previous cake purchases.</p>
      </div>
      <a href="{{ route('cakes.shop') }}" class="inline-flex items-center text-xs font-medium brand-bg-brown text-white px-4 py-2 rounded-lg hover:opacity-90 transition">
        Browse Menu
      </a>
    </div>

    <!-- Alert Notifications -->
    @if(session('success'))
      <div class="p-3 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-lg text-xs font-medium">
        {{ session('success') }}
      </div>
    @endif

    @if(session('error'))
      <div class="p-3 bg-rose-50 border border-rose-200 text-rose-800 rounded-lg text-xs font-medium">
        {{ session('error') }}
      </div>
    @endif

    <!-- Main Orders Table -->
    <div class="bg-white rounded-xl border border-gray-200 overflow-hidden shadow-sm">
      <div class="overflow-x-auto">
        <table class="w-full text-left text-xs">
          <thead>
            <tr class="brand-bg-cream border-b border-gray-200 brand-text-brown font-semibold uppercase tracking-wider">
              <th class="py-3 px-5">Order #</th>
              <th class="py-3 px-5">Date</th>
              <th class="py-3 px-5">Total</th>
              <th class="py-3 px-5">Status</th>
              <th class="py-3 px-5 text-right">Details</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($orders as $order)
              <tr class="hover:bg-gray-50 transition-colors">
                <td class="py-3.5 px-5 font-semibold brand-text-brown whitespace-nowrap">
                  #{{ $order->id }}
                </td>
                <td class="py-3.5 px-5 text-gray-600 whitespace-nowrap">
                  {{ $order->created_at->format('M d, Y') }}
                </td>
                <td class="py-3.5 px-5 font-medium text-gray-900 whitespace-nowrap">
                  ₦{{ number_format($order->subtotal ?? 0, 2) }}
                </td>
                <td class="py-3.5 px-5 whitespace-nowrap">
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
                  <span class="inline-block px-2.5 py-0.5 text-[11px] font-medium rounded-md border {{ $badgeClass }}">
                    {{ ucfirst($order->status) }}
                  </span>
                </td>
                <td class="py-3.5 px-5 text-right whitespace-nowrap">
                  <a href="{{ route('customer.orders.show', $order->id) }}" class="text-xs font-semibold brand-text-brown hover:underline">
                    View Details &rarr;
                  </a>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-12 text-center text-gray-500">
                  <p class="text-xs">No orders found.</p>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($orders->hasPages())
        <div class="p-4 border-t border-gray-200">
          {{ $orders->links() }}
        </div>
      @endif
    </div>

  </div>
</x-app-layout>
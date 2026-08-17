<x-admin-layout>
  <div class="space-y-6">

    <!-- Flash Alert -->
    @if(session('success'))
      <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold flex items-center justify-between">
        <span class="flex items-center gap-2">
          <i class="fa-solid fa-circle-check text-emerald-600 text-sm"></i>
          {{ session('success') }}
        </span>
        <button onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-800">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-[#5e1f12]/10">
      <div>
        <h1 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
          <i class="fa-solid fa-receipt"></i> Customer Orders
        </h1>
        <p class="text-xs text-gray-500 mt-1">Track and update cake order progress across fulfillment stages.</p>
      </div>

      <!-- Search Input Form -->
      <form action="{{ route('admin.orders.index') }}" method="GET" class="flex items-center gap-2 w-full md:w-72">
        @if(request('status'))
          <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <div class="relative w-full">
          <input 
            type="text" 
            name="search" 
            value="{{ request('search') }}"
            placeholder="Search Order ID, Name, Phone..." 
            class="w-full pl-9 pr-3 py-2 text-xs rounded-full border border-[#5e1f12]/20 focus:outline-none focus:border-[#5e1f12] bg-gray-50/50"
          >
          <span class="absolute left-3.5 top-2.5 text-xs text-gray-400">
            <i class="fa-solid fa-magnifying-glass"></i>
          </span>
        </div>
        @if(request('search'))
          <a href="{{ route('admin.orders.index', ['status' => request('status')]) }}" class="text-xs text-gray-500 hover:text-rose-600 font-semibold px-1 whitespace-nowrap">Reset</a>
        @endif
      </form>
    </div>

    <!-- Status Filter Pills -->
    <div class="flex items-center gap-2 overflow-x-auto pb-2 text-xs font-medium border-b border-gray-200">
      <a href="{{ route('admin.orders.index') }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ !request('status') ? 'brand-bg-brown text-white font-bold' : 'bg-white text-gray-600 hover:bg-gray-100 border border-gray-200' }}">
        All Orders ({{ $counts['all'] ?? 0 }})
      </a>
      
      <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'pending' ? 'bg-amber-600 text-white font-bold' : 'bg-white text-amber-700 hover:bg-amber-50 border border-amber-200' }}">
        Pending ({{ $counts['pending'] ?? 0 }})
      </a>

      <a href="{{ route('admin.orders.index', ['status' => 'paid']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'paid' ? 'bg-blue-600 text-white font-bold' : 'bg-white text-blue-700 hover:bg-blue-50 border border-blue-200' }}">
        Paid ({{ $counts['paid'] ?? 0 }})
      </a>

      <a href="{{ route('admin.orders.index', ['status' => 'baking']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'baking' ? 'bg-purple-600 text-white font-bold' : 'bg-white text-purple-700 hover:bg-purple-50 border border-purple-200' }}">
        Baking ({{ $counts['baking'] ?? 0 }})
      </a>

      <a href="{{ route('admin.orders.index', ['status' => 'ready']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'ready' ? 'bg-teal-600 text-white font-bold' : 'bg-white text-teal-700 hover:bg-teal-50 border border-teal-200' }}">
        Ready for Pickup ({{ $counts['ready'] ?? 0 }})
      </a>

      <a href="{{ route('admin.orders.index', ['status' => 'completed']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'completed' ? 'bg-emerald-600 text-white font-bold' : 'bg-white text-emerald-700 hover:bg-emerald-50 border border-emerald-200' }}">
        Completed ({{ $counts['completed'] ?? 0 }})
      </a>

      <a href="{{ route('admin.orders.index', ['status' => 'cancelled']) }}" 
         class="px-3 py-1.5 rounded-full whitespace-nowrap transition {{ request('status') == 'cancelled' ? 'bg-rose-600 text-white font-bold' : 'bg-white text-rose-700 hover:bg-rose-50 border border-rose-200' }}">
        Cancelled ({{ $counts['cancelled'] ?? 0 }})
      </a>
    </div>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#5e1f12]/10 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase font-semibold">
              <th class="py-3.5 px-4">Order ID</th>
              <th class="py-3.5 px-4">Customer</th>
              <th class="py-3.5 px-4">Total Amount</th>
              <th class="py-3.5 px-4">Date</th>
              <th class="py-3.5 px-4">Current Status</th>
              <th class="py-3.5 px-4 text-center">Update Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($orders as $order)
              @php
                $statusKey = strtolower($order->status);

                $badgeStyles = [
                  'pending'   => 'bg-amber-100 text-amber-800 border-amber-200',
                  'received'  => 'bg-amber-100 text-amber-800 border-amber-200',
                  'paid'      => 'bg-blue-100 text-blue-800 border-blue-200',
                  'baking'    => 'bg-purple-100 text-purple-800 border-purple-200',
                  'ready'     => 'bg-teal-100 text-teal-800 border-teal-200',
                  'completed' => 'bg-emerald-100 text-emerald-800 border-emerald-200',
                  'cancelled' => 'bg-rose-100 text-rose-800 border-rose-200',
                ];

                $badgeStyle = $badgeStyles[$statusKey] ?? 'bg-gray-100 text-gray-700 border-gray-200';
              @endphp
              <tr class="hover:bg-gray-50/50 transition">
                
                <!-- Order ID -->
                <td class="py-3.5 px-4 font-bold brand-text-brown">
                  #{{ $order->id }}
                </td>

                <!-- Customer Info -->
                <td class="py-3.5 px-4">
                  <span class="font-bold text-gray-900 block">{{ $order->customer_name }}</span>
                  <span class="text-gray-400 text-[11px] block">{{ $order->customer_phone }}</span>
                </td>

                <!-- Total -->
                <td class="py-3.5 px-4 font-semibold text-gray-900">
                  ₦{{ number_format($order->subtotal ?? 0, 2) }}
                </td>

                <!-- Date -->
                <td class="py-3.5 px-4 text-gray-500">
                  {{ $order->created_at->format('M d, Y • h:i A') }}
                </td>

                <!-- Status Badge -->
                <td class="py-3.5 px-4">
                  <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $badgeStyle }}">
                    {{ ucfirst($order->status) }}
                  </span>
                </td>

                <!-- Action: Quick Status Select Dropdown -->
                <td class="py-3.5 px-4 text-center">
                  @if(in_array($statusKey, ['completed', 'cancelled']))
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-500 border border-gray-200">
                      Locked
                    </span>
                  @else
                    <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST" class="inline-block">
                      @csrf
                      @method('PATCH')
                      <select 
                        name="status" 
                        onchange="this.form.submit()"
                        class="text-xs font-semibold rounded-lg border-gray-300 bg-white text-gray-700 shadow-sm focus:border-amber-500 focus:ring-amber-500 hover:border-amber-400 cursor-pointer py-1.5 pl-3 pr-8 transition ease-in-out duration-150"
                      >
                        <option value="pending" {{ in_array($statusKey, ['pending', 'received']) ? 'selected' : '' }}>Pending</option>
                        <option value="paid" {{ $statusKey === 'paid' ? 'selected' : '' }}>Paid</option>
                        <option value="baking" {{ $statusKey === 'baking' ? 'selected' : '' }}>Baking</option>
                        <option value="ready" {{ $statusKey === 'ready' ? 'selected' : '' }}>Ready for Pickup</option>
                        <option value="completed" {{ $statusKey === 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $statusKey === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                      </select>
                    </form>
                  @endif
                </td>

              </tr>
            @empty
              <tr>
                <td colspan="6" class="py-12 text-center text-gray-400">
                  <i class="fa-solid fa-receipt text-3xl mb-2 block"></i>
                  @if(request('search'))
                    No orders found matching "<span class="font-semibold text-gray-700">{{ request('search') }}</span>".
                  @else
                    No orders recorded yet.
                  @endif
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if(method_exists($orders, 'hasPages') && $orders->hasPages())
        <div class="p-4 border-t border-gray-100 flex justify-center">
          {{ $orders->links('vendor.pagination.custom') }}
        </div>
      @endif

    </div>

  </div>
</x-admin-layout>
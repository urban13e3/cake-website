<x-app-layout>
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8 space-y-6">

    <!-- Header & Back Link -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order->id }}</h1>
            <p class="text-xs text-gray-500 mt-0.5">Placed on {{ $order->created_at->format('M d, Y • h:i A') }}</p>
        </div>
        <a href="{{ route('customer.orders.index') }}" class="text-xs font-semibold text-gray-600 bg-white border border-gray-200 px-3.5 py-2 rounded-xl hover:bg-gray-50 transition">
            &larr; Back to Orders
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl text-xs font-semibold">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold">
            {{ session('error') }}
        </div>
    @endif

    <!-- Progress Tracker Bar -->
    @php
        $stages = ['received', 'paid', 'baking', 'ready', 'completed'];
        $currentStatus = strtolower($order->status) === 'pending' ? 'received' : strtolower($order->status);
        $isCancelled = $currentStatus === 'cancelled';
        
        $currentStepIndex = array_search($currentStatus, $stages);
        if ($currentStepIndex === false) { $currentStepIndex = 0; }
    @endphp

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
        <h2 class="text-sm font-bold text-gray-900">Order Progress</h2>

        @if($isCancelled)
            <div class="p-4 bg-rose-50 border border-rose-200 text-rose-800 rounded-xl text-xs font-semibold flex items-center justify-between">
                <span>❌ This order was cancelled.</span>
            </div>
        @else
            <!-- Timeline Steps -->
            <div class="grid grid-cols-5 gap-2 text-center text-xs">
                @foreach([
                    'received'  => ['label' => 'Received', 'icon' => '📥'],
                    'paid'      => ['label' => 'Paid', 'icon' => '💳'],
                    'baking'    => ['label' => 'Baking', 'icon' => '🎂'],
                    'ready'     => ['label' => 'Ready', 'icon' => '📦'],
                    'completed' => ['label' => 'Completed', 'icon' => '✅'],
                ] as $key => $info)
                    @php
                        $stepIndex = array_search($key, $stages);
                        $isPassed = $stepIndex <= $currentStepIndex;
                    @endphp
                    <div class="flex flex-col items-center space-y-1.5">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition {{ $isPassed ? 'bg-amber-800 text-white shadow-sm' : 'bg-gray-100 text-gray-400' }}">
                            {{ $info['icon'] }}
                        </div>
                        <span class="font-semibold {{ $isPassed ? 'text-amber-900' : 'text-gray-400' }}">
                            {{ $info['label'] }}
                        </span>
                    </div>
                @endforeach
            </div>

            <!-- Cancel Option -->
            @if(in_array($currentStatus, ['pending', 'received']))
                <div class="pt-4 border-t border-gray-100 flex items-center justify-between text-xs">
                    <span class="text-gray-500">Need to cancel? You can cancel as long as baking has not started.</span>
                    <form action="{{ route('customer.orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order?');">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="bg-rose-50 text-rose-600 border border-rose-200 px-3.5 py-1.5 rounded-xl font-semibold hover:bg-rose-100 transition">
                            Cancel Order
                        </button>
                    </form>
                </div>
            @endif
        @endif
    </div>

    <!-- Items Breakdown & Delivery Info -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

        <!-- Ordered Items -->
        <div class="md:col-span-2 bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-4">
            <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Items Summary</h3>

            <div class="divide-y divide-gray-100 text-xs">
                @forelse($items as $item)
                    @php
                        $qty = $item['quantity'] ?? $item['qty'] ?? 1;
                        $price = $item['price'] ?? 0;
                        $itemName = $item['name'] ?? $item['title'] ?? 'Cake Item';
                        $cakeImg = $item['image'] ?? $item['image_path'] ?? null;
                    @endphp
                    <div class="py-3 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            @if($cakeImg)
                                <img src="{{ Str::startsWith($cakeImg, ['http://', 'https://']) ? $cakeImg : asset('storage/' . $cakeImg) }}" alt="{{ $itemName }}" class="w-12 h-12 object-cover rounded-lg border border-gray-100" />
                            @else
                                <div class="w-12 h-12 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center font-bold text-base border border-amber-100">
                                    🎂
                                </div>
                            @endif
                            <div>
                                <span class="font-bold text-gray-900 block text-sm">{{ $itemName }}</span>
                                <span class="text-gray-400">Qty: {{ $qty }} × ₦{{ number_format($price, 2) }}</span>
                            </div>
                        </div>
                        <span class="font-bold text-gray-900 text-sm">
                            ₦{{ number_format($price * $qty, 2) }}
                        </span>
                    </div>
                @empty
                    <p class="text-gray-400 italic py-2">No item breakdown found.</p>
                @endforelse
            </div>

            <div class="pt-4 border-t border-gray-100 flex justify-between items-center text-xs font-bold">
                <span class="text-gray-700 text-sm">Total Paid / Subtotal</span>
                <span class="text-amber-900 text-base">₦{{ number_format($order->subtotal ?? 0, 2) }}</span>
            </div>
        </div>

        <!-- Delivery Address Details -->
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 space-y-3 text-xs">
            <h3 class="text-sm font-bold text-gray-900 border-b border-gray-100 pb-3">Delivery Information</h3>

            <div>
                <span class="text-gray-400 block">Recipient Name</span>
                <span class="font-semibold text-gray-800 text-sm">{{ $order->customer_name }}</span>
            </div>

            <div>
                <span class="text-gray-400 block">Phone Number</span>
                <span class="font-semibold text-gray-800">{{ $order->customer_phone }}</span>
            </div>

            <div>
                <span class="text-gray-400 block">Delivery Address</span>
                <p class="font-semibold text-gray-800 bg-gray-50 p-3 rounded-xl border border-gray-100 mt-1 leading-relaxed">
                    {{ $order->delivery_address }}
                </p>
            </div>
        </div>

    </div>

</div>
</x-app-layout>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Creamy Cakes</title>

    <!-- Essential: Loads Tailwind CSS & JS assets via Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" />

    <style>
      .brand-bg-brown { background-color: #5e1f12; }
      .brand-text-brown { color: #5e1f12; }
      .brand-bg-cream { background-color: #fff8e1; }
    </style>
</head>
<body class="bg-gray-50 min-h-screen flex">

    <!-- Left Sidebar Navigation -->
    <aside class="w-64 bg-[#fff8e1] border-r border-[#5e1f12]/10 min-h-screen p-6 flex flex-col justify-between fixed left-0 top-0 bottom-0 z-50">
        <div>
            <!-- Brand Logo / Title -->
            {{-- <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold brand-text-brown flex items-center gap-2 mb-8">
               🍰 Creamy Cakes Admin
            </a> --}}
            <a href="{{ route('admin.dashboard') }} " class="mb-6 block">
              <img src="{{ asset('images/header-logo.png') }}" alt="🍰 Creamy Cakes Logo" class="h-14 w-auto object-contain">
            </a>
            
            <div class="text-xl font-bold brand-text-brown flex items-center gap-2 mb-8">Admin
              </div>

            <!-- Navigation Links -->
            <nav class="flex flex-col gap-2 text-sm font-semibold brand-text-brown">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#5e1f12]/10 transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#5e1f12]/15 font-bold' : '' }}">
                    <i class="fa-solid fa-chart-line w-5 text-center"></i> Dashboard
                </a>

                <a href="{{ route('admin.cakes.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#5e1f12]/10 transition {{ request()->routeIs('admin.cakes.index') ? 'bg-[#5e1f12]/15 font-bold' : '' }}">
                    <i class="fa-solid fa-cake-candles w-5 text-center"></i> Manage Cakes
                </a>

                <a href="{{ route('admin.cakes.create') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-[#5e1f12]/10 transition {{ request()->routeIs('admin.cakes.create') ? 'bg-[#5e1f12]/15 font-bold' : '' }}">
                    <i class="fa-solid fa-plus w-5 text-center"></i> Add Cake
                </a>

                <!-- Messages Link with Unread Counter Badge -->
                <a href="{{ route('admin.messages.index') }}" 
                   class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-[#5e1f12]/10 transition {{ request()->routeIs('admin.messages.*') ? 'bg-[#5e1f12]/15 font-bold' : '' }}">
                    <span class="flex items-center gap-3">
                        <i class="fa-solid fa-envelope w-5 text-center"></i> Messages
                    </span>
                    @php
                        $unreadCount = \App\Models\ContactMessage::where('is_read', false)->count();
                    @endphp
                    @if($unreadCount > 0)
                        <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-rose-500 rounded-full">
                            {{ $unreadCount }}
                        </span>
                    @endif
                </a>

                {{-- Order link --}}
                <a href="{{ route('admin.orders.index') }}" 
                    class="flex items-center justify-between px-3 py-2.5 rounded-lg hover:bg-[#5e1f12]/10 transition {{ request()->routeIs('admin.orders.*') ? 'bg-[#5e1f12]/15 font-bold' : '' }}">
                        <span class="flex items-center gap-3">
                            <i class="fa-solid fa-receipt w-5 text-center"></i> Orders
                        </span>
                        @php
                            $pendingOrders = \App\Models\Order::whereIn('status', ['received', 'paid'])->count();
                        @endphp
                        @if($pendingOrders > 0)
                            <span class="inline-flex items-center justify-center px-2 py-0.5 text-xs font-bold leading-none text-white bg-amber-600 rounded-full">
                                {{ $pendingOrders }}
                            </span>
                        @endif
                </a>
            </nav>
        </div>

        <!-- Sidebar Footer Options (Public Site & Logout) -->
        <div class="pt-6 border-t border-[#5e1f12]/10 space-y-3">
            <a href="{{ route('cakes.home') }}" target="_blank" class="flex items-center gap-2 text-xs font-semibold brand-text-brown opacity-80 hover:opacity-100 transition">
                <i class="fa-solid fa-arrow-up-right-from-square"></i> View Public Site
            </a>

            <!-- Admin Logout Form -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-2 text-xs font-semibold text-rose-700 hover:text-rose-900 transition">
                    <i class="fa-solid fa-right-from-bracket"></i> Log Out
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="flex-1 ml-64">
        <main class="max-w-7xl mx-auto px-6 lg:px-8 py-8">
            {{ $slot }}
        </main>
    </div>

</body>
</html>
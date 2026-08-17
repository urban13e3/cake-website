<x-admin-layout>
  <div class="space-y-6">

    <!-- Flash Success Alert -->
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

    <!-- Header Section with Search & Add Button -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-2xl shadow-sm border border-[#5e1f12]/10">
      <div>
        <h1 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
          <i class="fa-solid fa-cake-candles"></i> Manage Cake Catalog
        </h1>
        <p class="text-xs text-gray-500 mt-1">View, edit, or remove cakes from your store catalog.</p>
      </div>

      <!-- Action Area: Search Input + Add Cake Button -->
      <div class="flex items-center gap-3 w-full md:w-auto">
        
        <!-- Search Form -->
        <form action="{{ route('admin.cakes.index') }}" method="GET" class="flex items-center gap-2 flex-1 md:w-64">
          <div class="relative w-full">
            <input 
              type="text" 
              name="search" 
              value="{{ request('search') }}"
              placeholder="Search inventory..." 
              class="w-full pl-9 pr-3 py-2 text-xs rounded-full border border-[#5e1f12]/20 focus:outline-none focus:border-[#5e1f12] focus:ring-1 focus:ring-[#5e1f12] bg-gray-50/50"
            >
            <span class="absolute left-3.5 top-2.5 text-xs text-gray-400">
              <i class="fa-solid fa-magnifying-glass"></i>
            </span>
          </div>

          @if(request('search'))
            <a href="{{ route('admin.cakes.index') }}" class="text-xs text-gray-500 hover:text-rose-600 font-semibold px-2 whitespace-nowrap">
              Reset
            </a>
          @endif
        </form>

        <!-- Add Cake Button -->
        <a href="{{ route('admin.cakes.create') }}" class="inline-flex items-center gap-2 brand-bg-brown text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow hover:opacity-90 transition whitespace-nowrap">
          <i class="fa-solid fa-plus text-xs"></i> Add New Cake
        </a>

      </div>
    </div>

    <!-- Catalog Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-[#5e1f12]/10 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
          <thead>
            <tr class="bg-gray-50 border-b border-gray-200 text-gray-500 uppercase font-semibold">
              <th class="py-3.5 px-4">Image</th>
              <th class="py-3.5 px-4">Cake Name</th>
              <th class="py-3.5 px-4">Price</th>
              <th class="py-3.5 px-4">Stock Status</th>
              <th class="py-3.5 px-4 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($cakes as $cake)
              <tr class="hover:bg-gray-50/50 transition">
                <!-- Cake Image -->
                <td class="py-3 px-4">
                  @php
                      $imagePath = $cake->image_path;
                  @endphp

                  @if ($imagePath)
                    <img src="{{ Str::startsWith($imagePath, ['http://', 'https://']) ? $imagePath : asset($imagePath) }}" 
                        alt="{{ $cake->name }}"
                        class="w-12 h-12 object-cover rounded-lg border border-gray-200 shadow-sm" 
                        onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400\'><i class=\'fa-solid fa-image text-sm\'></i></div>';" 
                    />
                  @else
                    <div class="w-12 h-12 rounded-lg bg-gray-100 border border-gray-200 flex items-center justify-center text-gray-400">
                        <i class="fa-solid fa-image text-sm"></i>
                    </div>
                  @endif
                </td>

                <!-- Name & Description Preview -->
                <td class="py-3 px-4">
                  <span class="font-bold text-gray-900 block text-sm">{{ $cake->name }}</span>
                  <span class="text-gray-400 text-[11px] truncate max-w-xs block">{{ Str::limit($cake->description ?? 'No description added.', 40) }}</span>
                </td>

                <!-- Price -->
                <td class="py-3 px-4 font-semibold brand-text-brown text-sm">
                  ₦{{ number_format($cake->price, 2) }}
                </td>

                <!-- Stock Level -->
                <td class="py-3 px-4">
                  @if($cake->stock <= 0)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                      Out of Stock
                    </span>
                  @elseif($cake->stock <= 5)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">
                      Low: {{ $cake->stock }} left
                    </span>
                  @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                      In Stock ({{ $cake->stock }})
                    </span>
                  @endif
                </td>

                <!-- Action Buttons -->
                <td class="py-3 px-4 text-right">
                  <div class="inline-flex items-center gap-2">
                    <!-- Edit Button -->
                    <a href="{{ route('admin.cakes.edit', $cake->id) }}" class="p-2 text-gray-600 hover:text-[#5e1f12] hover:bg-amber-50 rounded-lg transition" title="Edit Cake">
                      <i class="fa-solid fa-pen-to-square text-sm"></i>
                    </a>

                    <!-- Delete Form Button -->
                    <form action="{{ route('admin.cakes.destroy', $cake->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete {{ addslashes($cake->name) }}?');" class="inline">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="p-2 text-gray-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Delete Cake">
                        <i class="fa-solid fa-trash-can text-sm"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="py-12 text-center text-gray-400">
                  <i class="fa-solid fa-box-open text-3xl mb-2 block"></i>
                  @if(request('search'))
                    No cakes found matching "<span class="font-semibold text-gray-700">{{ request('search') }}</span>".
                  @else
                    No cakes in your database yet.
                  @endif
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Table Pagination (Preserving Search Input) -->
      @if(method_exists($cakes, 'hasPages') && $cakes->hasPages())
          <div class="p-4 border-t border-gray-100 flex justify-center">
              {{ $cakes->links('vendor.pagination.custom') }}
          </div>
      @endif
    </div>

  </div>
</x-admin-layout>
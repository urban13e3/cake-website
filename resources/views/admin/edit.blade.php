<x-admin-layout>
  <div class="max-w-2xl mx-auto space-y-6">

    <!-- Header & Back Link -->
    <div class="flex items-center justify-between">
      <div>
        <h1 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
          <i class="fa-solid fa-pen-to-square"></i> Edit Cake: {{ $cake->name }}
        </h1>
        <p class="text-xs text-gray-500 mt-1">Update cake details, stock levels, or swap image.</p>
      </div>
      <a href="{{ route('admin.cakes.index') }}" class="text-xs font-semibold text-gray-600 hover:text-gray-900 bg-white border border-gray-200 px-3.5 py-2 rounded-xl shadow-sm transition">
        <i class="fa-solid fa-arrow-left mr-1"></i> Back to Catalog
      </a>
    </div>

    <!-- Form Card -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-[#5e1f12]/10">
      
      <!-- Validation Errors Alert -->
      @if($errors->any())
        <div class="mb-6 p-4 bg-rose-50 border border-rose-200 rounded-xl text-rose-800 text-xs">
          <p class="font-bold mb-1 flex items-center gap-1.5">
            <i class="fa-solid fa-triangle-exclamation text-rose-600"></i> Please fix the following errors:
          </p>
          <ul class="list-disc list-inside space-y-1 text-rose-700">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="{{ route('admin.cakes.update', $cake->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5 text-xs">
        @csrf
        @method('PUT')

        <!-- Cake Name -->
        <div>
          <label class="block font-bold text-gray-700 mb-1">Cake Name <span class="text-rose-500">*</span></label>
          <input type="text" name="name" value="{{ old('name', $cake->name) }}" required 
                 class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#5e1f12]/20 focus:border-[#5e1f12]" />
        </div>

        <!-- Price & Stock Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block font-bold text-gray-700 mb-1">Price (₦) <span class="text-rose-500">*</span></label>
            <input type="number" step="0.01" name="price" value="{{ old('price', $cake->price) }}" required 
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#5e1f12]/20 focus:border-[#5e1f12]" />
          </div>

          <div>
            <label class="block font-bold text-gray-700 mb-1">Stock Quantity <span class="text-rose-500">*</span></label>
            <input type="number" name="stock" value="{{ old('stock', $cake->stock) }}" min="0" required 
                   class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#5e1f12]/20 focus:border-[#5e1f12]" />
          </div>
        </div>

        <!-- Description -->
        <div>
          <label class="block font-bold text-gray-700 mb-1">Description</label>
          <textarea name="description" rows="4" 
                    class="w-full px-3.5 py-2.5 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-[#5e1f12]/20 focus:border-[#5e1f12]">{{ old('description', $cake->description) }}</textarea>
        </div>

        <!-- Existing Image Preview & New File Input -->
        <div>
          <label class="block font-bold text-gray-700 mb-1">Cake Image</label>
          
          @php
            $imagePath = $cake->image ?? $cake->image_path ?? $cake->image_url;
          @endphp

          @if($imagePath)
            <div class="mb-3 flex items-center gap-3 p-2 bg-gray-50 border border-gray-200 rounded-xl w-fit">
              <img src="{{ Str::startsWith($imagePath, ['http://', 'https://']) ? $imagePath : asset($imagePath) }}" 
                   alt="{{ $cake->name }}" class="w-14 h-14 object-cover rounded-lg" />
              <span class="text-[11px] text-gray-500 font-medium">Current Image</span>
            </div>
          @endif

          <input type="file" name="image" accept="image/*" 
                 class="w-full text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-amber-50 file:text-[#5e1f12] hover:file:bg-amber-100 transition border border-gray-200 rounded-xl p-1.5" />
          <p class="text-[11px] text-gray-400 mt-1">Upload a new image only if you wish to replace the current one.</p>
        </div>

        <!-- Submit Buttons -->
        <div class="pt-3 flex items-center gap-3">
          <button type="submit" class="brand-bg-brown text-white font-semibold px-5 py-2.5 rounded-xl shadow hover:opacity-90 transition">
            <i class="fa-solid fa-arrows-rotate mr-1"></i> Update Cake
          </button>
          <a href="{{ route('admin.cakes.index') }}" class="text-gray-500 hover:text-gray-700 font-semibold px-4 py-2.5">
            Cancel
          </a>
        </div>
      </form>
    </div>

  </div>
</x-admin-layout>
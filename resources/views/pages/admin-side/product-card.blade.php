   <a href="{{ route('product.administrator', $product->id) }}">
       <div
           class="rounded-md shadow-xl overflow-hidden border border-gray-300 transition-transform hover:scale-105 hover:shadow-lg">
           @if ($product->images->first())
               <img src="{{ asset('storage/' . $product->images->first()->image_path) }}"
                   class="w-full h-32 pt-4 sm:h-48 object-contain" alt="Product Image">
           @else
               <img src="{{ asset('images/no-image.png') }}" class="w-full h-48 object-cover" alt="No Image">
           @endif
           <div class="p-4">
               <h3 class="text-[10px] sm:text-sm lg:text-md font-bold text-gray-800">
                   {{ $product->product_name }}
               </h3>
               <p class="text-[10px] sm:text-xs text-gray-500 mb-1">
                   Category: {{ $product->category->category_name }}
               </p>
               <p class="text-[10px] sm:text-xs text-gray-700">
                   Fabric: {{ $product->fabric->fabric_name }}
               </p>
               <div class="grid grid-cols-4 sm:grid-cols-2 sm:px-4 md:grid-cols-3 lg:grid-cols-4 gap-1 mt-1 sm:mt-3">
                   <span class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">S:
                       {{ $product->size_small }}</span>
                   <span class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">M:
                       {{ $product->size_medium }}</span>
                   <span class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">L:
                       {{ $product->size_large }}</span>
                   <span class="px-1 py-1 text-[8px] sm:px-2 sm:text-xs bg-green-100 text-green-800 rounded-full">XL:
                       {{ $product->size_extra_large }}</span>
               </div>
               <div class="flex justify-start sm:px-4 sm:py-2 items-center mt-2">
                   <span class="text-xs text-green-700 sm:text-lg font-bold">
                       ₱{{ $product->price }}
                   </span>
               </div>
           </div>
       </div>
   </a>

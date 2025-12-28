<div class="bg-gray-50 min-h-screen">
    <!-- Professional Hero Banner -->
    <div class="relative bg-gradient-to-br from-[#0a2e36] via-[#0f3d45] to-[#0a2e36] py-16 overflow-hidden border-b border-amber-400/20">
        <div class="absolute inset-0 opacity-5 pointer-events-none">
            <div class="absolute inset-0" style="background-image: radial-gradient(circle, rgba(251, 191, 36, 0.3) 1px, transparent 1px); background-size: 20px 20px;"></div>
        </div>
        <div class="max-w-7xl mx-auto px-6 relative z-10">
            <div class="flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-right">
                <div>
                    <div class="flex items-center justify-center md:justify-start gap-4 mb-4">
                        <div class="p-3 bg-amber-400/10 rounded-2xl border border-amber-400/20">
                            <span class="text-4xl">🛒</span>
                        </div>
                        <h1 class="text-4xl font-black text-white">متجر الجوائز</h1>
                    </div>
                    <p class="text-teal-100/80 text-lg max-w-lg leading-relaxed">
                        استبدل ثمار جهدك ونقاطك التي جمعتها بأجمل الهدايا والمكافآت الحصرية.
                    </p>
                </div>
                <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-3xl shadow-2xl min-w-[200px]">
                    <p class="text-teal-200 text-sm mb-1">رصيدك الحالي</p>
                    <div class="text-3xl font-bold text-amber-400">{{ number_format(auth()->user()->points) }} <span class="text-sm">نقطة</span></div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto py-12 px-4 mt-12">
        {{-- Success/Error Messages --}}
        @if (session()->has('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 px-6 py-4 rounded-lg mb-6">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">{{ session('success') }}</span>
                </div>
            </div>
        @endif
        
        @if (session()->has('error'))
            <div class="bg-red-100 border-l-4 border-red-500 text-red-700 px-6 py-4 rounded-lg mb-6">
                <div class="flex items-center">
                    <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <span class="font-semibold">{{ session('error') }}</span>
                </div>
            </div>
        @endif

        {{-- Products Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse($products as $product)
                <div class="bg-white rounded-2xl overflow-hidden border border-gray-200 transform transition-all duration-300 hover:-translate-y-1 hover:border-amber-400 hover:shadow-lg h-full flex flex-col">
                    {{-- Product Image --}}
                    <div class="h-40 bg-gradient-to-br from-teal-50 to-amber-50 w-full flex items-center justify-center">
                        @if($product->image_url)
                            <img src="{{ asset('storage/' . $product->image_url) }}" 
                                 alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover">
                        @else
                            <svg class="w-24 h-24 text-teal-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                            </svg>
                        @endif
                    </div>

                    {{-- Product Details --}}
                    <div class="p-4 flex flex-col flex-grow">
                        <h2 class="text-xl font-bold text-[#0a2e36] mb-2 text-center">{{ $product->name }}</h2>
                        <p class="text-gray-600 text-xs mb-4 text-center min-h-[2.5rem] line-clamp-2">{{ $product->description }}</p>
                        
                        {{-- Price and Stock --}}
                        <div class="flex justify-between items-center mb-4 bg-teal-50 rounded-lg p-2 border border-teal-100">
                            <div class="text-center">
                                <span class="text-[#0a2e36] font-bold text-lg">{{ number_format($product->price_points) }}</span>
                                <span class="text-teal-600 text-xs block">نقطة</span>
                            </div>
                            <div class="text-center">
                                <span class="text-gray-700 font-semibold text-base">{{ $product->stock }}</span>
                                <span class="text-gray-500 text-xs block">متوفر</span>
                            </div>
                        </div>

                        {{-- Purchase Button --}}
                        <button 
                            class="w-full py-3 px-6 rounded-lg font-bold text-lg transition-all duration-200 {{ $product->stock > 0 ? 'bg-amber-500 hover:bg-amber-600 text-[#0a2e36] hover:shadow-md transform hover:scale-105' : 'bg-gray-300 text-gray-500 cursor-not-allowed' }}"
                            {{ $product->stock == 0 ? 'disabled' : '' }}
                            wire:click="buyProduct({{ $product->id }})"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50 cursor-wait"
                        >
                            <span wire:loading.remove wire:target="buyProduct({{ $product->id }})">
                                {{ $product->stock > 0 ? 'استبدال الآن' : 'غير متوفر' }}
                            </span>
                            <span wire:loading wire:target="buyProduct({{ $product->id }})">
                                جاري المعالجة...
                            </span>
                        </button>
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-20">
                    <svg class="w-24 h-24 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                    </svg>
                    <p class="text-gray-500 text-xl font-semibold">لا توجد منتجات متاحة حالياً في المتجر</p>
                    <p class="text-gray-400 mt-2">تحقق مرة أخرى قريباً!</p>
                </div>
            @endforelse
        </div>
        
        {{-- Pagination --}}
        <div class="mt-12">
            {{ $products->links() }}
        </div>
    </div>
</div>

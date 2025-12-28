<x-app-layout>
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
                            <span class="text-4xl">🎁</span>
                        </div>
                        <h1 class="text-4xl font-black text-white">سجل جوائزي</h1>
                    </div>
                    <p class="text-teal-100/80 text-lg max-w-lg leading-relaxed">
                        تتبع تاريخ مكافآتك وهداياك التي حصلت عليها بفضل مثابرتك في حفظ القرآن.
                    </p>
                </div>
                <div class="bg-white/5 backdrop-blur-md border border-white/10 p-6 rounded-3xl shadow-2xl min-w-[200px]">
                    <p class="text-teal-200 text-sm mb-1">إجمالي الجوائز</p>
                    <div class="text-3xl font-bold text-amber-400">{{ $orders->total() }} <span class="text-sm">جائزة</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-grow bg-gray-50">
        <div class="max-w-7xl mx-auto px-6 py-12">
            
            @if($orders->count() > 0)
                <!-- 3-column grid on desktop -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($orders as $order)
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 card-hover relative overflow-hidden group flex flex-col h-full">
                            <!-- Product Image -->
                            <div class="h-40 w-full overflow-hidden bg-gradient-to-br from-teal-50 to-amber-50 relative">
                                @if($order->product && $order->product->image_url)
                                    <img src="{{ asset('storage/' . $order->product->image_url) }}" 
                                         alt="{{ $order->product->name ?? 'جائزة' }}" 
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110">
                                @else
                                    <div class="w-full h-full flex items-center justify-center">
                                        <span class="text-6xl">🎁</span>
                                    </div>
                                @endif
                                
                                <!-- Status Badge Overlay -->
                                <div class="absolute top-3 right-3 z-10">
                                    @if($order->status == 'pending')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-amber-50 text-amber-700 text-[10px] font-bold rounded-full border border-amber-100 shadow-sm">
                                            <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                            قيد الانتظار
                                        </span>
                                    @elseif($order->status == 'delivered')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-emerald-50 text-emerald-700 text-[10px] font-bold rounded-full border border-emerald-100 shadow-sm">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                            تم التسليم
                                        </span>
                                    @elseif($order->status == 'cancelled')
                                        <span class="inline-flex items-center gap-1.5 px-2 py-1 bg-red-50 text-red-700 text-[10px] font-bold rounded-full border border-red-100 shadow-sm">
                                            ملغي
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-gray-100 text-gray-600 text-[10px] rounded-full">
                                            {{ $order->status }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <!-- Content -->
                            <div class="p-4 flex flex-col flex-grow text-center">
                            <h3 class="text-lg font-bold text-teal-900 mb-2 group-hover:text-amber-600 transition-colors line-clamp-1" title="{{ $order->product->name ?? 'جائزة محذوفة' }}">
                                {{ $order->product->name ?? 'جائزة محذوفة' }}
                            </h3>
                            
                            <div class="w-full space-y-2 border-t border-gray-50 pt-3 mt-auto">
                                <div class="flex items-center justify-between text-xs text-gray-500">
                                    <span class="flex items-center gap-1">
                                        {{ $order->created_at->format('Y-m-d') }}
                                    </span>
                                    <span class="font-bold text-teal-700 bg-teal-50 px-2 py-1 rounded-md">
                                        {{ number_format($order->points_spent) }} نقطة
                                    </span>
                                </div>
                            </div>
                        </div>
                        </div>
                    @endforeach
                </div>
                
                @if($orders->hasPages())
                    <div class="mt-12 flex justify-center">
                        <div class="bg-white px-4 py-2 rounded-lg shadow-sm border border-gray-100">
                            {{ $orders->links() }}
                        </div>
                    </div>
                @endif

            @else
                <div class="flex flex-col items-center justify-center text-center py-20 px-6 bg-white rounded-3xl shadow-sm border border-gray-100 mx-auto max-w-2xl">
                    <div class="relative mb-6">
                        <div class="absolute inset-0 bg-amber-100 rounded-full blur-xl opacity-50 animate-pulse"></div>
                        <div class="relative w-24 h-24 bg-gradient-to-br from-amber-50 to-orange-100 rounded-full flex items-center justify-center border-4 border-white shadow-md">
                            <span class="text-5xl filter drop-shadow-sm">📦</span>
                        </div>
                    </div>
                    
                    <h3 class="text-xl font-bold text-gray-800 mb-2">صندوق الهدايا فارغ!</h3>
                    <p class="text-gray-500 max-w-sm mx-auto mb-6 text-base">
                        رصيدك من النقاط ينتظر أن تستبدله بجوائز رائعة. ابدأ الآن!
                    </p>
                    
                    <a href="{{ route('store.index') }}" class="group relative inline-flex items-center justify-center px-6 py-3 font-bold text-white transition-all duration-200 bg-teal-600 text-base rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-teal-600 hover:bg-teal-700 shadow-md hover:shadow-lg hover:-translate-y-0.5">
                        <span>اذهب للمتجر</span>
                        <svg class="w-5 h-5 mr-2 -ml-1 transition-transform group-hover:-translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </a>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>

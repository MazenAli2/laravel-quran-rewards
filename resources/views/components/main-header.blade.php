<nav class="bg-[#0a2e36] shadow-lg text-white h-20 relative z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full">
        <div class="flex justify-between items-center h-full">
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="flex items-center gap-2">
                    <div class="w-10 h-10 bg-amber-400 rounded-lg flex items-center justify-center shadow-sm">
                        <span class="text-[#0a2e36] font-bold text-xl">ق</span>
                    </div>
                    <span class="text-white font-bold text-2xl tracking-tight">
                        مكافآت <span class="text-amber-400">القرآن</span>
                    </span>
                </a>
            </div>
            
            <div class="flex items-center gap-6 mr-auto">
                @if(auth()->check() && auth()->user()->hasRole(['super_admin', 'moderator', 'admin']))
                    <!-- Limited Admin Header -->
                    <span class="text-amber-400 font-bold ml-4">لوحة التحكم الإدارية</span>
                    <a href="{{ url('/admin') }}" class="text-white hover:text-amber-400 px-3 py-2 rounded-md font-bold transition">
                        العودة للوحة التحكم
                    </a>
                    
                    <a href="javascript:void(0)" onclick="confirmLogout()" class="text-teal-200 hover:text-white px-3 py-2 rounded-md font-medium transition text-sm">
                        تسجيل الخروج
                    </a>
                    <form id="logout-form" action="{{ route('application.logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                @else
                    <!-- Student / Guest Header -->
                    <a href="{{ route('home') }}" class="inline-block px-3 pb-1 border-b-2 font-semibold transition-all duration-200 {{ request()->is('/') ? 'border-amber-400 text-amber-400' : 'border-transparent text-white/80 hover:text-white' }}">
                        الرئيسية
                    </a>

                    @auth
                        <a href="{{ route('store.index') }}" class="inline-block px-3 pb-1 border-b-2 font-semibold transition-all duration-200 {{ request()->routeIs('store.*') ? 'border-amber-400 text-amber-400' : 'border-transparent text-white/80 hover:text-white' }}">
                            المتجر
                        </a>

                        <a href="{{ route('my.rewards') }}" class="inline-block px-3 pb-1 border-b-2 font-semibold transition-all duration-200 {{ request()->routeIs('my.rewards') ? 'border-amber-400 text-amber-400' : 'border-transparent text-white/80 hover:text-white' }}">
                            جوائزي
                        </a>

                        <div class="bg-amber-400 text-[#0a2e36] px-4 py-1 rounded-full font-bold text-sm flex items-center gap-1 shadow-sm">
                            <span>نقاطي:</span>
                            <span>{{ number_format(auth()->user()->points) }}</span>
                        </div>
                        
                        <a href="javascript:void(0)" onclick="confirmLogout()" class="text-teal-200 hover:text-white px-3 py-2 rounded-md font-medium transition text-sm">
                            تسجيل الخروج
                        </a>
                        <form id="logout-form" action="{{ route('application.logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-100 hover:text-white px-3 py-2 rounded-md font-medium transition">تسجيل الدخول</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</nav>

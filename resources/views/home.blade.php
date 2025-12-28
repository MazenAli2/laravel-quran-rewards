<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Quran Rewards - برنامج مكافآت حفظ القرآن</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">
    
    <!-- Navbar -->
    <!-- Navbar -->
    <x-main-header />

    <!-- Hero Section -->
    <div class="relative bg-[#0a2e36] overflow-hidden min-h-[calc(100vh-80px)] flex items-center justify-center">
        <!-- Abstract Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white" />
            </svg>
        </div>

        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center z-10">
            <div class="animate-fade-in-up">
                <h1 class="text-5xl md:text-7xl font-black text-white mb-6 leading-tight">
                    برنامج <span class="text-amber-400">مكافآت</span><br> حفظ القرآن
                </h1>
                
                <p class="mt-4 text-xl md:text-2xl text-teal-100 max-w-3xl mx-auto font-light leading-relaxed">
                    حوّل إنجازاتك في الحفظ إلى مكافآت قيّمة.
                    <br>
                    كل آية تحفظها تقربك من هدفك، وتمنحك نقاطاً تستبدلها بهدايا مميزة.
                </p>

                <div class="mt-10 flex flex-col sm:flex-row gap-4 justify-center">
                    @auth
                        <a href="{{ route('store.index') }}" class="inline-flex items-center justify-center px-8 py-4 text-lg font-bold rounded-full text-teal-900 bg-amber-400 hover:bg-amber-300 transition duration-300 shadow-xl transform hover:-translate-y-1">
                            تصفح المتجر
                            <svg class="mr-2 -ml-1 w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="inline-flex items-center justify-center px-8 py-4 text-lg font-bold rounded-full text-teal-900 bg-amber-400 hover:bg-amber-300 transition duration-300 shadow-xl transform hover:-translate-y-1 animate-pulse">
                            سجل دخولك للمتابعة
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    {{-- Leaderboard Section --}}
    <div class="max-w-4xl mx-auto my-16 px-4">
        <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-8">
            <h2 class="text-3xl font-bold text-center text-teal-700 mb-8">
                🏆 لوحة شرف المتفوقين
            </h2>
            
            @if($topUsers->count() > 0)
                <div class="space-y-4">
                    @foreach($topUsers as $index => $student)
                        <div class="flex items-center justify-between p-4 {{ $index === 0 ? 'bg-gradient-to-r from-amber-50 to-yellow-50 border-amber-200' : 'bg-gray-50' }} rounded-xl border transition hover:scale-[1.02] hover:shadow-md duration-200">
                            <div class="flex items-center gap-4">
                                <span class="flex items-center justify-center w-10 h-10 rounded-full {{ $index === 0 ? 'bg-gradient-to-br from-amber-400 to-yellow-500 text-white shadow-md' : ($index === 1 ? 'bg-gray-300 text-gray-700' : ($index === 2 ? 'bg-orange-300 text-orange-800' : 'bg-teal-100 text-teal-700')) }} font-bold text-lg">
                                    {{ $index + 1 }}
                                </span>
                                <div>
                                    <span class="font-bold text-lg text-gray-800 block">{{ $student->name }}</span>
                                    @if($index === 0)
                                        <span class="text-xs text-amber-600 font-semibold">⭐ المتصدر</span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="text-sm text-gray-500 font-medium hidden sm:inline">مجموع النقاط:</span>
                                <span class="px-4 py-2 bg-gradient-to-r from-teal-600 to-teal-700 text-white rounded-full font-bold shadow-md text-lg">
                                    {{ number_format($student->points) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <div class="w-20 h-20 mx-auto mb-4 bg-gray-100 rounded-full flex items-center justify-center">
                        <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                    <p class="text-gray-500 text-lg font-semibold">لا يوجد طلاب في لوحة الشرف حالياً</p>
                    <p class="text-gray-400 mt-2">ابدأ بجمع النقاط لتظهر هنا!</p>
                </div>
            @endif
        </div>
    </div>

    {{-- Footer --}}
    <!-- Footer -->
    <x-main-footer />

</body>
</html>

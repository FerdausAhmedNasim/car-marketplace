{{-- resources/views/layouts/app.blade.php (অথবা components/app-layout.blade.php এর মূল layout) --}}
<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Car Marketplace') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 font-sans">

    {{-- Navbar --}}
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center h-16">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-red-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold text-lg">C</span>
                    </div>
                    <span class="text-xl font-bold text-gray-800">CarHub<span class="text-red-600">BD</span></span>
                </a>

                <div class="hidden md:flex items-center gap-8">
                    <a href="{{ route('cars.index') }}" class="text-gray-700 hover:text-red-600 font-medium">গাড়ি খুঁজুন</a>
                    @auth
                        <a href="{{ route('cars.create') }}" class="text-gray-700 hover:text-red-600 font-medium">বিক্রি করুন</a>
                        <a href="{{ route('cars.my-listings') }}" class="text-gray-700 hover:text-red-600 font-medium">আমার তালিকা</a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-red-600 font-medium">অ্যাডমিন</a>
                        @endif
                    @endauth
                </div>

                <div class="flex items-center gap-3">
                    @auth
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-gray-700 hover:text-red-600 font-medium">লগআউট</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-red-600 font-medium">লগইন</a>
                        <a href="{{ route('register') }}" class="bg-red-600 text-white px-4 py-2 rounded-full font-medium hover:bg-red-700 transition">রেজিস্টার</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-gray-900 text-gray-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-10 grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">C</span>
                    </div>
                    <span class="text-lg font-bold text-white">CarHub<span class="text-red-500">BD</span></span>
                </div>
                <p class="text-sm text-gray-400">বাংলাদেশের সবচেয়ে বিশ্বাসযোগ্য গাড়ি কেনাবেচার মার্কেটপ্লেস।</p>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">কুইক লিংক</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('cars.index') }}" class="hover:text-red-500">গাড়ি খুঁজুন</a></li>
                    <li><a href="{{ route('cars.create') }}" class="hover:text-red-500">গাড়ি বিক্রি করুন</a></li>
                    <li><a href="#" class="hover:text-red-500">আমাদের সম্পর্কে</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">ব্র্যান্ড</h4>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('cars.index', ['brand' => 'Toyota']) }}" class="hover:text-red-500">Toyota</a></li>
                    <li><a href="{{ route('cars.index', ['brand' => 'Honda']) }}" class="hover:text-red-500">Honda</a></li>
                    <li><a href="{{ route('cars.index', ['brand' => 'Nissan']) }}" class="hover:text-red-500">Nissan</a></li>
                </ul>
            </div>
            <div>
                <h4 class="text-white font-semibold mb-3">যোগাযোগ</h4>
                <p class="text-sm">support@carhubbd.com</p>
                <p class="text-sm">+880 1XXX-XXXXXX</p>
            </div>
        </div>
        <div class="border-t border-gray-800 py-4 text-center text-sm text-gray-500">
            © {{ date('Y') }} CarHubBD. সর্বস্বত্ব সংরক্ষিত।
        </div>
    </footer>

</body>
</html>
{{-- resources/views/admin/dashboard.blade.php --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">অ্যাডমিন ড্যাশবোর্ড</h1>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-3xl font-bold text-blue-600">{{ $stats['total_cars'] }}</p>
                <p class="text-gray-500">মোট গাড়ি</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-3xl font-bold text-green-600">{{ $stats['available_cars'] }}</p>
                <p class="text-gray-500">এভেইলেবল</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-3xl font-bold text-gray-600">{{ $stats['sold_cars'] }}</p>
                <p class="text-gray-500">বিক্রি হয়েছে</p>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
                <p class="text-3xl font-bold text-purple-600">{{ $stats['total_users'] }}</p>
                <p class="text-gray-500">মোট ইউজার</p>
            </div>
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">সাম্প্রতিক গাড়ি</h3>
                @foreach($recentCars as $car)
                    <div class="flex justify-between border-b py-2">
                        <span>{{ $car->title }}</span>
                        <span>৳ {{ number_format($car->price) }}</span>
                    </div>
                @endforeach
            </div>
            <div class="bg-white p-4 rounded-lg shadow">
                <h3 class="font-bold mb-3">সাম্প্রতিক ইনকোয়ারি</h3>
                @foreach($recentInquiries as $inquiry)
                    <div class="flex justify-between border-b py-2">
                        <span>{{ $inquiry->name }}</span>
                        <span class="text-sm text-gray-500">{{ $inquiry->car->title }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
{{-- resources/views/cars/index.blade.php --}}
<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold mb-6">গাড়ির তালিকা</h1>

        {{-- Filter Form --}}
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-3 mb-8 bg-white p-4 rounded-lg shadow">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="খুঁজুন..." class="border rounded px-3 py-2">
            
            <select name="brand" class="border rounded px-3 py-2">
                <option value="">সব ব্র্যান্ড</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand }}" @selected(request('brand') == $brand)>{{ $brand }}</option>
                @endforeach
            </select>

            <select name="fuel_type" class="border rounded px-3 py-2">
                <option value="">সব ফুয়েল টাইপ</option>
                @foreach(['Petrol','Diesel','Electric','Hybrid'] as $fuel)
                    <option value="{{ $fuel }}" @selected(request('fuel_type') == $fuel)>{{ $fuel }}</option>
                @endforeach
            </select>

            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="মিনিমাম প্রাইস" class="border rounded px-3 py-2">
            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="ম্যাক্সিমাম প্রাইস" class="border rounded px-3 py-2">

            <button type="submit" class="md:col-span-5 bg-blue-600 text-white py-2 rounded hover:bg-blue-700">ফিল্টার করুন</button>
        </form>

        {{-- Car Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($cars as $car)
                <div class="bg-white rounded-lg shadow hover:shadow-lg transition overflow-hidden">
                    <img src="{{ $car->primaryImage ? Storage::url($car->primaryImage->image_path) : 'https://via.placeholder.com/300x200' }}" class="w-full h-48 object-cover">
                    <div class="p-4">
                        <h3 class="font-bold text-lg">{{ $car->title }}</h3>
                        <p class="text-gray-600">{{ $car->brand }} {{ $car->model }} - {{ $car->year }}</p>
                        <p class="text-blue-600 font-bold text-xl mt-2">৳ {{ number_format($car->price) }}</p>
                        <a href="{{ route('cars.show', $car) }}" class="block text-center bg-gray-800 text-white mt-3 py-2 rounded">বিস্তারিত দেখুন</a>
                    </div>
                </div>
            @empty
                <p class="col-span-full text-center text-gray-500">কোনো গাড়ি পাওয়া যায়নি।</p>
            @endforelse
        </div>

        <div class="mt-8">{{ $cars->links() }}</div>
    </div>
</x-app-layout>
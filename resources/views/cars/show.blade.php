{{-- resources/views/cars/show.blade.php --}}
<x-app-layout>
    <div class="max-w-5xl mx-auto px-4 py-8">
        @if(session('success'))
            <div class="bg-green-100 text-green-800 p-3 rounded mb-4">{{ session('success') }}</div>
        @endif

        <div class="grid md:grid-cols-2 gap-8">
            <div>
                @if($car->images->isNotEmpty())
                    <img src="{{ Storage::url($car->images->first()->image_path) }}" class="w-full rounded-lg shadow">
                    <div class="grid grid-cols-4 gap-2 mt-2">
                        @foreach($car->images as $img)
                            <img src="{{ Storage::url($img->image_path) }}" class="w-full h-20 object-cover rounded">
                        @endforeach
                    </div>
                @else
                    <img src="https://via.placeholder.com/600x400" class="w-full rounded-lg">
                @endif
            </div>

            <div>
                <h1 class="text-3xl font-bold">{{ $car->title }}</h1>
                <p class="text-2xl text-blue-600 font-bold mt-2">৳ {{ number_format($car->price) }}</p>

                <div class="grid grid-cols-2 gap-4 mt-6 bg-gray-50 p-4 rounded-lg">
                    <div><span class="text-gray-500">ব্র্যান্ড:</span> {{ $car->brand }}</div>
                    <div><span class="text-gray-500">মডেল:</span> {{ $car->model }}</div>
                    <div><span class="text-gray-500">বছর:</span> {{ $car->year }}</div>
                    <div><span class="text-gray-500">ফুয়েল:</span> {{ $car->fuel_type }}</div>
                    <div><span class="text-gray-500">ট্রান্সমিশন:</span> {{ $car->transmission }}</div>
                    <div><span class="text-gray-500">মাইলেজ:</span> {{ number_format($car->mileage) }} km</div>
                    <div><span class="text-gray-500">কন্ডিশন:</span> {{ $car->condition }}</div>
                    <div><span class="text-gray-500">লোকেশন:</span> {{ $car->location }}</div>
                </div>

                <div class="mt-4">
                    <h3 class="font-bold">বিবরণ</h3>
                    <p class="text-gray-700">{{ $car->description }}</p>
                </div>

                @auth
                    @can('update', $car)
                        <div class="flex gap-2 mt-4">
                            <a href="{{ route('cars.edit', $car) }}" class="bg-yellow-500 text-white px-4 py-2 rounded">এডিট করুন</a>
                            <form action="{{ route('cars.destroy', $car) }}" method="POST" onsubmit="return confirm('আপনি কি নিশ্চিত?')">
                                @csrf @method('DELETE')
                                <button class="bg-red-600 text-white px-4 py-2 rounded">ডিলিট করুন</button>
                            </form>
                        </div>
                    @endcan
                @endauth

                {{-- Inquiry Form --}}
                <div class="mt-6 border-t pt-4">
                    <h3 class="font-bold mb-2">গাড়ি নিয়ে জিজ্ঞাসা করুন</h3>
                    <form action="{{ route('inquiries.store', $car) }}" method="POST" class="space-y-3">
                        @csrf
                        <input type="text" name="name" placeholder="আপনার নাম" required class="w-full border rounded px-3 py-2" value="{{ auth()->user()->name ?? '' }}">
                        <input type="email" name="email" placeholder="ইমেইল" required class="w-full border rounded px-3 py-2" value="{{ auth()->user()->email ?? '' }}">
                        <input type="text" name="phone" placeholder="ফোন নাম্বার" required class="w-full border rounded px-3 py-2">
                        <textarea name="message" placeholder="মেসেজ" class="w-full border rounded px-3 py-2"></textarea>
                        <button class="bg-blue-600 text-white px-6 py-2 rounded">পাঠান</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
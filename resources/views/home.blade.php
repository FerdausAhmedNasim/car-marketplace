{{-- resources/views/home.blade.php --}}
<x-app-layout>

    {{-- Hero Section --}}
    <section class="relative bg-gradient-to-r from-gray-900 to-red-800 text-white overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 py-20 md:py-28 relative z-10">
            <div class="max-w-2xl">
                <span class="inline-block bg-red-600 text-white text-sm font-semibold px-4 py-1 rounded-full mb-4">
                    Bangladesh’s #1 Car Marketplace
                </span>
                <h1 class="text-4xl md:text-6xl font-bold leading-tight mb-4">
                    Find Your Perfect <span class="text-red-400">Car</span>
                </h1>
                <p class="text-lg text-gray-300 mb-8">
                    New or used — choose the best car today from thousands of verified listings.
                </p>

                {{-- Search Bar --}}
                <form action="{{ route('cars.index') }}" method="GET" class="bg-white rounded-xl p-2 flex flex-col md:flex-row gap-2 shadow-2xl">
                    <input type="text" name="search" placeholder="Enter brand, model or keyword (e.g., Toyota Corolla)"
                        class="flex-1 px-4 py-3 text-gray-800 rounded-lg focus:outline-none">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-3 rounded-lg font-semibold transition">
                        Search
                    </button>
                </form>

                <div class="flex gap-8 mt-8 text-center md:text-left">
                    <div>
                        <p class="text-3xl font-bold">5,000+</p>
                        <p class="text-gray-400 text-sm">Car Listings</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">200+</p>
                        <p class="text-gray-400 text-sm">Verified Sellers</p>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">64</p>
                        <p class="text-gray-400 text-sm">Districts Served</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Background Decoration --}}
        <div class="absolute right-0 top-0 w-full md:w-1/2 h-full opacity-20 md:opacity-30">
            <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?w=800" class="w-full h-full object-cover">
        </div>
    </section>

    {{-- Brand Filter Strip --}}
    <section class="bg-white border-b py-6">
        <div class="max-w-7xl mx-auto px-4">
            <p class="text-center text-gray-500 mb-4 font-medium">Search by Popular Brands</p>
            <div class="flex justify-center flex-wrap gap-4">
                @foreach(['Toyota','Honda','Nissan','Mitsubishi','Suzuki','BMW'] as $brand)
                    <a href="{{ route('cars.index', ['brand' => $brand]) }}"
                       class="px-6 py-2 border border-gray-200 rounded-full text-gray-700 hover:bg-red-600 hover:text-white hover:border-red-600 transition font-medium">
                        {{ $brand }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Featured Cars --}}
    <section class="max-w-7xl mx-auto px-4 py-12">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl md:text-3xl font-bold text-gray-800">Latest Cars</h2>
            <a href="{{ route('cars.index') }}" class="text-red-600 font-medium hover:underline">View All →</a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @forelse($featuredCars ?? [] as $car)
                @include('cars.partials.card', ['car' => $car])
            @empty
                <p class="col-span-full text-center text-gray-500 py-8">No cars found.</p>
            @endforelse
        </div>
    </section>

    {{-- Why Choose Us --}}
    <section class="bg-gray-100 py-12">
        <div class="max-w-7xl mx-auto px-4">
            <h2 class="text-2xl md:text-3xl font-bold text-center text-gray-800 mb-10">Why Choose Us?</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">✓</div>
                    <h3 class="font-bold text-lg mb-2">Verified Listings</h3>
                    <p class="text-gray-500 text-sm">Every car is verified before sale</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">৳</div>
                    <h3 class="font-bold text-lg mb-2">Best Price</h3>
                    <p class="text-gray-500 text-sm">Compare with market price for fair deals</p>
                </div>
                <div class="bg-white p-6 rounded-xl shadow text-center">
                    <div class="w-14 h-14 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-4 text-2xl">📞</div>
                    <h3 class="font-bold text-lg mb-2">Direct Contact</h3>
                    <p class="text-gray-500 text-sm">Talk directly with the seller</p>
                </div>
            </div>
        </div>
    </section>

</x-app-layout>

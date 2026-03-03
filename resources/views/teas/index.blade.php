<x-layout>
    <x-slot:title>Our Teas - BrewLeaf</x-slot:title>

    <!-- Page Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-white mb-4">Our Tea Collection</h1>
        <p class="text-gray-400 text-lg">Explore our carefully curated selection of premium teas</p>
    </div>

    <!-- Tea Grid -->
    <div class="grid md:grid-cols-3 gap-6">
        @foreach ($teas as $tea)
        <a href="/teas/{{ $tea['id'] }}" class="group bg-gray-800 rounded-xl p-6 hover:bg-gray-750 transition-all hover:ring-2 hover:ring-emerald-400/50">
            <div class="w-16 h-16 bg-emerald-500/20 rounded-full flex items-center justify-center mb-4 group-hover:bg-emerald-500/30 transition-colors">
                <svg class="w-8 h-8 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-xl font-semibold text-white mb-2 group-hover:text-emerald-400 transition-colors">{{ $tea['name'] }}</h3>
            <p class="text-gray-400 text-sm mb-4">Premium quality tea leaves</p>
            <div class="flex items-center justify-between">
                <span class="text-2xl font-bold text-emerald-400">Rs {{ $tea['price'] }}</span>
                <span class="text-gray-500 text-sm group-hover:text-emerald-400 transition-colors">View Details &rarr;</span>
            </div>
        </a>
        @endforeach
    </div>
</x-layout>
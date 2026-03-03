<x-layout>
    <x-slot:title>Home - BrewLeaf</x-slot:title>

    <!-- Hero Section -->
    <div class="text-center py-16">
        <h1 class="text-5xl font-bold text-white mb-4">Welcome to <span class="text-emerald-400">BrewLeaf</span></h1>
        <p class="text-xl text-gray-400 mb-8 max-w-2xl mx-auto">Discover the finest teas from around the world. Your journey to relaxation starts here.</p>
        <a href="/teas" class="inline-block bg-emerald-500 hover:bg-emerald-600 text-white font-semibold px-8 py-3 rounded-lg transition-colors">
            Explore Our Teas
        </a>
    </div>

    <!-- Features Section -->
    <div class="grid md:grid-cols-3 gap-8 mt-12">
        <div class="bg-gray-800 rounded-xl p-6 text-center">
            <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Premium Quality</h3>
            <p class="text-gray-400">Hand-selected teas from the best gardens worldwide.</p>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center">
            <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Fresh Delivery</h3>
            <p class="text-gray-400">Freshly packed and delivered to your doorstep.</p>
        </div>
        <div class="bg-gray-800 rounded-xl p-6 text-center">
            <div class="w-12 h-12 bg-emerald-500/20 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-white mb-2">Made with Love</h3>
            <p class="text-gray-400">Each blend crafted with passion and expertise.</p>
        </div>
    </div>
</x-layout>
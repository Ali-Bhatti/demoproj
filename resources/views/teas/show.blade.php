<x-layout>
    <x-slot:title>{{ $tea['name'] }} - BrewLeaf</x-slot:title>

    <!-- Breadcrumb -->
    <nav class="mb-8">
        <ol class="flex items-center space-x-2 text-sm text-gray-400">
            <li><a href="/" class="hover:text-white transition-colors">Home</a></li>
            <li><span class="mx-2">/</span></li>
            <li><a href="/teas" class="hover:text-white transition-colors">Teas</a></li>
            <li><span class="mx-2">/</span></li>
            <li class="text-emerald-400">{{ $tea['name'] }}</li>
        </ol>
    </nav>

    <!-- Tea Detail -->
    <div class="grid md:grid-cols-2 gap-12">
        <!-- Tea Image Placeholder -->
        <div class="bg-gray-800 rounded-xl p-12 flex items-center justify-center">
            <div class="w-32 h-32 bg-emerald-500/20 rounded-full flex items-center justify-center">
                <svg class="w-16 h-16 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>

        <!-- Tea Info -->
        <div>
            <h1 class="text-4xl font-bold text-white mb-4">{{ $tea['name'] }}</h1>
            <p class="text-gray-300 text-lg mb-6">{{ $tea['description'] }}</p>
            
            <div class="bg-gray-800 rounded-xl p-6 mb-6">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-400">Price</span>
                    <span class="text-3xl font-bold text-emerald-400">Rs {{ $tea['price'] }}</span>
                </div>
                <button class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-3 rounded-lg transition-colors">
                    Add to Cart
                </button>
            </div>

            <a href="/teas" class="inline-flex items-center text-emerald-400 hover:text-emerald-300 transition-colors">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to All Teas
            </a>
        </div>
    </div>
</x-layout>

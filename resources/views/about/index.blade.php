<x-layout>
    <x-slot:title>About Us - BrewLeaf</x-slot:title>

    <!-- Page Header -->
    <div class="text-center mb-12">
        <h1 class="text-4xl font-bold text-white mb-4">About Us</h1>
        <p class="text-gray-400 text-lg">Learn more about our passion for tea</p>
    </div>

    <!-- About Content -->
    <div class="grid md:grid-cols-2 gap-12 items-center">
        <div>
            <h2 class="text-2xl font-semibold text-emerald-400 mb-4">Hello, {{ $name }}!</h2>
            <p class="text-gray-300 mb-4">
                We are passionate tea enthusiasts dedicated to bringing you the finest teas from around the world. 
                Our journey began with a simple love for the perfect cup of tea.
            </p>
            <p class="text-gray-300 mb-4">
                Every tea in our collection is carefully selected, ensuring you get nothing but the best quality 
                leaves that have been grown with care and harvested at the perfect time.
            </p>
            <p class="text-gray-300">
                Whether you're a green tea lover or prefer the bold flavors of black tea, we have something 
                special waiting for you.
            </p>
        </div>
        <div class="bg-gray-800 rounded-xl p-8">
            <h3 class="text-xl font-semibold text-white mb-6">Our Values</h3>
            <ul class="space-y-4">
                <li class="flex items-start">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full mt-2 mr-3"></span>
                    <div>
                        <h4 class="text-white font-medium">Quality First</h4>
                        <p class="text-gray-400 text-sm">We never compromise on the quality of our teas.</p>
                    </div>
                </li>
                <li class="flex items-start">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full mt-2 mr-3"></span>
                    <div>
                        <h4 class="text-white font-medium">Sustainability</h4>
                        <p class="text-gray-400 text-sm">We source from eco-friendly tea gardens.</p>
                    </div>
                </li>
                <li class="flex items-start">
                    <span class="w-2 h-2 bg-emerald-400 rounded-full mt-2 mr-3"></span>
                    <div>
                        <h4 class="text-white font-medium">Customer Happiness</h4>
                        <p class="text-gray-400 text-sm">Your satisfaction is our top priority.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</x-layout>
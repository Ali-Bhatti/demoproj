<x-layout>
    <h1 class="text-3xl bg-blue-300 rounded-xl p-4">Welcome to the Teas Page</h1>
    <h2>
        Here is the tea: {{ $tea['name'] }}, ${{ $tea['price'] }}
    </h2>
    <a href="/teas" class="text-blue-500 underline">Back to teas</a>
</x-layout>
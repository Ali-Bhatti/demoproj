<x-layout>
    <h1 class="text-3xl bg-blue-300 rounded-xl p-4">Welcome to the Teas Page</h1>
    @foreach ($teas as $tea)
    <li>
        <a href="/teas/{{ $tea['id'] }}" class="text-blue-500 underline">{{ $tea['name'] }}</a>
    </li>
    @endforeach
</x-layout>
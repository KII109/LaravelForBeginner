<x-layout>
    <h2>{{ $monkey->name }}</h2>

    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Skill level:</strong> {{ $monkey->skill }}</p>
        <p><strong>About me:</strong></p>
        <p>{{ $monkey->bio }}</p>
    </div>
</x-layout>

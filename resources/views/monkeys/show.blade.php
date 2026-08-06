<x-layout>
    <h2>{{ $monkey->name }}</h2>

    <div class="bg-gray-200 p-4 rounded">
        <p><strong>Skill level:</strong> {{ $monkey->skill }}</p>
        <p><strong>About me:</strong></p>
        <p>{{ $monkey->bio }}</p>
    </div>

    {{-- dojo info --}}
    <div class="border-2 border-dashed bg-white px-4 pb-4 my-4 rounded">
        <h3>Dojo Information</h3>
        <p><strong>Dojo name:</strong> {{ $monkey->dojo->name }}</p>
        <p><strong>Location:</strong> {{ $monkey->dojo->location }}</p>
        <p><strong>About the Dojo:</strong></p>
        <p>{{ $monkey->dojo->description }}</p>
    </div>

    <form action="{{route('monkeys.destroy', $monkey->id)}}" method="POST">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn my-4">Delete Monkey</button>
    </form>
</x-layout>

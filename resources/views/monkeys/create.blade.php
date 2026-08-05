<x-layout>
    <form action="{{ route('monkeys.store') }}" method="POST">
        @csrf

        <h2>Create a New Monkey</h2>

        <!-- monkey Name -->
        <label for="name">Monkey Name:</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            required
        >

        <!-- monkey Strength -->
        <label for="skill">Monkey Skill (0-100):</label>
        <input
            type="number"
            id="skill"
            name="skill"
            required
        >

        <!-- monkey Bio -->
        <label for="bio">Biography:</label>
        <textarea
            rows="5"
            id="bio"
            name="bio"
            required
        ></textarea>

        <!-- select a dojo -->
        <label for="dojo_id">Dojo:</label>
        <select id="dojo_id" name="dojo_id" required>
            <option value="" disabled selected>Select a dojo</option>
            @foreach($dojos as $dojo)
                <option value="{{ $dojo->id }}">
                    {{ $dojo->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn mt-4">Create Ninja</button>

        <!-- validation errors -->

    </form>

</x-layout>

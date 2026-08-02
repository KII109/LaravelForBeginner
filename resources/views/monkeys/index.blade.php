<x-layout>
    <h2>Currently Availabel Monkeys</h2>

    <ul>
        @foreach($monkeys as $monkey)
            <li>
                <p>{{ $monkey['name'] }}</p>
                <a href="/monkeys/{{ $monkey['id'] }}">View Details</a>
            </li>
        @endforeach
    </ul>
</x-layout>

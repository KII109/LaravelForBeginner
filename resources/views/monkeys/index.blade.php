<x-layout>
    <h2>Currently Availabel Monkeys</h2>

    <ul>
        @foreach($monkeys as $monkey)
            <li>
                <x-card href="{{ route('monkeys.show',  $monkey->id) }}" :highlight="$monkey['skill'] > 70">
                    <div>
                        <h3>{{ $monkey->name }}</h3>
                        <p>{{ $monkey->dojo->name }}</p>
                    </div>
                </x-card>
            </li>
        @endforeach
    </ul>

    {{ $monkeys->links() }}
</x-layout>

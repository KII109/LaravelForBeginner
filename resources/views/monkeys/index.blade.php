<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monkey | Home</title>
</head>
<body>
    <h2>Currently Availabel Monkeys</h2>
    <p>{{ $greeting }}</p>

    @if($greeting == "Hello")
        <p>Hi from inside the if statement</p>
    @endif

    <ul>
        @foreach($monkeys as $monkey)
            <li>
                <p>{{ $monkey['name'] }}</p>
                <a href="/monkeys/{{ $monkey['id'] }}">View Details</a>
            </li>
        @endforeach
    </ul>

</body>
</html>

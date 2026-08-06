<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monkey</title>

    @vite('resources/css/app.css')

</head>
<body>

    @if(session('success'))
        <div id="flash" class="p-4 text-center bg-green-50 text-green-500 font-bold">
            {{session('success')}}
        </div>
    @endif

    <header>
        <nav>
            <h2>Monkey</h2>
            <a href="{{ route('monkeys.index') }}">All Monkeys</a>
            <a href="{{ route('monkeys.create') }}">Create New Monkeys</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>

</body>
</html>

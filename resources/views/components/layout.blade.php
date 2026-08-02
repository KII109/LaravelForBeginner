<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monkey</title>

    @vite('resources/css/app.css')

</head>
<body>

    <header>
        <nav>
            <h2>Monkey</h2>
            <a href="/monkeys">All Monkeys</a>
            <a href="/monkeys/create">Create New Monkeys</a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>

</body>
</html>

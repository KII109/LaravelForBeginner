<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css'])
</head>

<body>

    <header>
        <h1>Website bán hàng</h1>
    </header>

    <main>
        @yield('content')
    </main>

    <footer></footer>

</body>
</html>

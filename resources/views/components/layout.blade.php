<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Crud Laravel 12</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

    @if( session('success'))
        <div class="p-4 text-center bg-green-100 font-bold text-green-500">
            &#8203;
            {{ session('success') }}
        </div>
    @endif

    <header>

        <nav>
            <h1> Tasks Crud </h1>

            <div>
                <a class="nav-link" href="{{ route('todos.index') }}">Tasks lists</a>
                <a class="btn" href="{{ route('todos.create') }}">Add Task</a>
            </div>
        </nav>

    </header>

    <main class="container">
        {{ $slot }}
    </main>

    <footer class="text-center center text-xs">
        &copy; Copyrights 2025 . Personal Projects
    </footer>
    
</body>
</html>
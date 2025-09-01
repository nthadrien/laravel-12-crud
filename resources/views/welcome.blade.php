<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Crud</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex flex-col place-items-center">

    <br/>
    <br/>

    <main class="container text-center">
        <h1 class="mt-20">
            Welcome to  a simple todos CRUD in Laravel
        </h1>
        <ul>
            <h3>Tech stack</h3>
            <li>Laravel with Blade</li>
            <li>Eloquent ORM & SQLite</li>
            <li>Vite :  PostCSS & Tailwind Css</li>
        </ul>
        <a href="/todos" class="btn">View list</a>
    </main>


</body>

</html>
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Default Title' }}</title>
    @vite('resources/css/app.css')
    @vite('resources/js/app.js')
</head>

<body class="min-h-screen bg-gray-50 text-gray-900 font-sans antialiased">
    <nav class="bg-white shadow-md px-10 flex items-center justify-between">
        <p class="text-2xl font-bold text-blue-600 ml-5">Ezio-Crud</p>

        <ul class="flex space-x-4 items-center">


            @auth
                <li>
                    <a href="{{ route('category.index') }}" class="btn-outline">
                        List Categories
                    </a>
                </li>
                <li>
                    <a href="{{ route('category.create') }}" class="btn-outline">
                        Create
                    </a>
                </li>
                <li>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button class="btn-outline">Logout</button>
                    </form>
                </li>
            @endauth
            @guest

                <li>
                    <a href="{{ route('login') }}" class="btn-outline">
                        Login
                    </a>
                </li>
                <li>
                    <a href="{{ route('register') }}" class="btn-outline">
                        Register
                    </a>
                </li>
            @endguest

        </ul>
    </nav>

    <div class="container">
        @if (session('success'))
            <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">
                {{ session('success') }}
            </div>
        @endif
        {{ $slot }}
    </div>
</body>

</html>

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <title>Site</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body>
    <header>
        <nav>
            <section>
                <a href="/"><i class="bi bi-house-door-fill"></i>Home</a>
                    <div>
                        @if(session()->has('user'))
                            @if(session('user')->email === 'admin@email.com')
                                <a href="/crud">Crud</a>
                            @endif

                            <form method="POST" action="{{ route('logout') }}" style="display:inline">
                                @csrf
                                <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">
                                    Logout
                                </a>
                            </form>
                        @else
                            <a href="/login"><i class="bi bi-person-fill"></i> Login</a>
                            <a href="/registro"><i class="bi bi-person-fill"></i> Registro</a>
                        @endif
                    </div>
            </section>
        </nav>
    </header>
    

    <main class="container">
        <section>
            {{ $slot }}
        </section>
    </main>

</body>
</html>

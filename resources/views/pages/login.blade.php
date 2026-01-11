<x-layout>

<section class="login-area">
    <div class="login-container">
        <h2>Login</h2>

        @if($errors->any())
            <p>Erro: {{ $errors->first() }}</p>
        @endif

        <form class="login-form" method="POST" action="{{ route('login') }}">
            @csrf

            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Entrar</button>
        </form>
    </div>
<section>

</x-layout>

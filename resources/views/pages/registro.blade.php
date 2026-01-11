<x-layout>

<section class="login-area">
    <div class="login-container">
        <h2>Registro</h2>

        @if(session('success'))
            <p>Sucesso</p>
            @elseif($errors->any())
                <p>Erro: {{ $errors->first() }}</p>
        @endif

        <form class="login-form" method="POST" action="{{ route('registro.store') }}">
            @csrf

            <input type="text" name="nome" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="text" name="telefone" placeholder="Telefone" required>
            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">Criar</button>
        </form>
    </div>
<section>
    
</x-layout>

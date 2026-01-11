<x-layout>

    <h1><i class="bi bi-person-raised-hand"></i>Bem vindo</h1>

    <div style="display: flex; gap: 20px; flex-wrap: wrap;">

        @foreach($livros as $livro)
            <a href="#">
                <div class="produto">
                    @if($livro->imagem)
                        <img src="{{ asset('storage/' . $livro->imagem) }}" alt="{{ $livro->titulo }}" width="150">
                    @endif
                    <h2>{{ $livro->titulo }}</h2>
                    <p>{{ $livro->autor }}</p>
                </div>
            </a>
        @endforeach

    </div>

</x-layout>

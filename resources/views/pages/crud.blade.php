<x-layout>

<h1><i class="bi bi-database-fill-gear"></i>C.R.U.D.</h1>

<div class="welcome-container">
    <a href="#" onclick="mostrarConsulta()"><i class="bi bi-search"></i>Consultar</a>
    <a href="#" onclick="mostrarAdicionar()"><i class="bi bi-plus-circle-fill"></i>Adicionar</a>
</div>

<span></span>

<div id="consulta" style="display:none">
    <h2 id="tituloTabela">Escolha a tabela que deseja analisar</h2>

    <div class="welcome-container">
        <a href="#" onclick="carregarTabela(1)">Livros</a>
        <a href="#" onclick="carregarTabela(2)">Utilizadores</a>
        <a href="#" onclick="carregarTabela(3)">Empréstimos</a>
    </div>

    <div id="conteudoTabela"></div>
</div>

<div id="adicionar" style="display:none">
    <h2>Escolha a tebela que deseja adicionar dados</h2>

    <div class="welcome-container">
        <a href="#" onclick="carregarInputs(1)">Livros</a>
        <a href="#" onclick="carregarInputs(3)">Empréstimos</a>
    </div>

    <div id="conteudoInputs"></div>
</div>

<script>
function mostrarConsulta() {
    consulta.style.display = 'block'
    adicionar.style.display = 'none'
    carregarTabela(1)
}

function mostrarAdicionar() {
    adicionar.style.display = 'block'
    consulta.style.display = 'none'
}

function carregarTabela(id) {
    fetch(`/ajax/tabela/${id}`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('conteudoTabela').innerHTML = html
        })
}

function carregarInputs(id) {
    fetch(`/ajax/inputs/${id}`)
        .then(r => r.text())
        .then(html => {
            document.getElementById('conteudoInputs').innerHTML = html
        })
}
</script>

</x-layout>

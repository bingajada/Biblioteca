<div class="table-header">
    <h3>Tabela {{ $id }}</h3>
    <input type="text" placeholder="Buscar...">
</div>
@if (!empty($dados))
<table border="1" width="100%">
    <thead>
        <tr>
            @foreach(array_keys($dados[0]) as $coluna)
            <th>{{ $coluna }}</th>
            @endforeach
        </tr>
    </thead>

    <tbody id="tableBody">
        @foreach($dados as $linha)
        <tr style="cursor:pointer;">
            @foreach($linha as $valor)
                <td onclick="
                    const tr = this.parentElement;
                    const tds = tr.querySelectorAll('td');
                    const ths = document.querySelectorAll('th');
                    const modal = document.getElementById('meuModal');
                    const conteudo = document.getElementById('modalConteudo');
                    const form = document.getElementById('formUpdate');

                    conteudo.innerHTML = '';

                    const tableId = {{ $id }};
                    const rowId = tds[0].innerText;
                    const deleteForm = document.getElementById('formDelete');
                    const btnDelete = document.getElementById('btnDelete');

                    if (tableId === 1) {
                        form.action = '{{ route('tabela.update', ':id') }}'.replace(':id', rowId);
                        deleteForm.action = '{{ route('tabela.destroy', ':id') }}'.replace(':id', rowId);
                        if (btnDelete) btnDelete.style.display = 'inline-block';
                    } else if (tableId === 2) {
                        form.action = '{{ route('utilizadores.update', ':id') }}'.replace(':id', rowId);
                        deleteForm.action = '{{ route('utilizadores.destroy', ':id') }}'.replace(':id', rowId);
                        if (btnDelete) btnDelete.style.display = 'inline-block';
                    } else if (tableId === 3) {
                        form.action = '{{ route('emprestimos.update', ':id') }}'.replace(':id', rowId);
                        if (deleteForm) deleteForm.action = '#';
                        if (btnDelete) btnDelete.style.display = 'none';
                    } else {
                        form.action = '#';
                        if (deleteForm) deleteForm.action = '#';
                        if (btnDelete) btnDelete.style.display = 'none';
                    }

                    if (tableId === 3) {
                        let devolvidoIndex = -1;
                        ths.forEach((th, idx) => {
                            if (th.innerText.toLowerCase().trim().includes('devolvido')) devolvidoIndex = idx;
                        });
                        if (devolvidoIndex !== -1) {
                            const td = tds[devolvidoIndex];
                            const checked = td.innerText.trim() == '1' || td.innerText.trim() === 'Sim';
                            conteudo.innerHTML += `
                                <label style='display:block;margin-top:10px;'>Devolvido
                                    <input type='checkbox' name='devolvido' ${checked ? 'checked' : ''}>
                                </label>
                            `;
                        }
                    } else {
                        tds.forEach((td, i) => {
                            const nome = ths[i].innerText.toLowerCase().trim();
                            if (nome === 'id') return;

                            const isBoolean = nome === 'disponivel' || nome === 'apagado';

                            conteudo.innerHTML += `
                                <label style='display:block;margin-top:10px;'>
                                    ${ths[i].innerText}
                                    ${
                                        isBoolean
                                        ? `<input type='checkbox' name='${nome}' ${td.innerText.trim() == '1' || td.innerText.trim() === 'Sim' ? 'checked' : ''}>`
                                        : `<input type='text' name='${nome}' value='${td.innerText}'>`
                                    }
                                </label>
                            `;
                        });
                    }

                    modal.style.display = 'flex';
                ">
                    {{ $valor }}
                </td>


            @endforeach
        </tr>
        @endforeach
    </tbody>
</table>
@else
<p>Nenhum dado disponível.</p>
@endif

<div id="meuModal" style="display:none; position:fixed; inset:0; background:#0005;">
    <div style="    background: linear-gradient(
        to right,
        rgb(32, 32, 32) 0%,
        rgb(22, 22, 22) 100%
    ); padding:20px; margin:auto; width:400px;border-radius:8px;">

        <h2>Editar Registro</h2>

        <form id="formUpdate" method="POST">
            @csrf
            @method('PUT')

            <div id="modalConteudo"></div>

            <div style="display:flex; gap:8px; margin-top:20px;">
                <button type="submit">Salvar</button>

                <button type="button" onclick="document.getElementById('meuModal').style.display='none'">Cancelar</button>
            </div>
        </form>

        <form id="formDelete" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>

    </div>
</div>

<script>
document.getElementById('btnDelete')?.addEventListener('click', function(){
    if (!confirm('Confirma apagar este registro?')) return;
    const f = document.getElementById('formDelete');
    f.submit();
});
</script>

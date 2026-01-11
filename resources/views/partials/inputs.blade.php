<form action="{{ route('tabela.salvar', $id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <h3>Tabela {{ $id }}</h3>

    <div style="display: flex; gap: 5px; align-items: center; ">
        @foreach($inputs as $input)
            @if($input['type'] === 'checkbox')
                <label for="{{ $input['name'] }}">{{ $input['placeholder'] }}</label>
                <input type="hidden" name="{{ $input['name'] }}" value="0">
                <input type="checkbox" name="{{ $input['name'] }}" id="{{ $input['name'] }}" value="1"
                    {{ old($input['name']) == 1 ? 'checked' : '' }}>
                <br>

            @elseif($input['type'] === 'select')
                <label for="{{ $input['name'] }}">{{ $input['placeholder'] }}</label>
                <select name="{{ $input['name'] }}" id="{{ $input['name'] }}">
                    <option value="">-- Selecione --</option>
                    @foreach($input['options'] as $opt)
                        <option value="{{ $opt['value'] }}" {{ old($input['name']) == $opt['value'] ? 'selected' : '' }}>{{ $opt['label'] }}</option>
                    @endforeach
                </select>
                <br>

            @elseif($input['name'] === 'imagem')
                <label for="imagem">{{ $input['placeholder'] }}</label>
                <input type="file" name="imagem" id="imagem">
                <br>

            @else
                <input 
                    type="{{ $input['type'] }}"
                    name="{{ $input['name'] }}"
                    placeholder="{{ $input['placeholder'] }}"
                    value="{{ old($input['name']) }}"
                >
                <br>
            @endif
        @endforeach

    </div>

    <button type="submit" style="margin-top: 10px">Salvar</button>

</form>

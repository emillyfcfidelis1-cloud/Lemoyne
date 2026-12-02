<!DOCTYPE html>
<html lang="e">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"
        integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>Document</title>
    @vite('resources/js/editar_card.js')
</head>

<body>

    <div class="container mt-2">
        <div class="row justify-content-center d-flex align-items-center">
            <div class="col-8 row justify-content-center d-flex align-items-center">
                <div class="col-12">
                    <label for="titulo">Título:</label>
                    <input type="text" value="{{ $card['nome'] }}" class="form-control" id="titulo" name="titulo">
                </div>
                <div class="col-12">
                    <label for="descricao" class="form-label">Descrição</label>
                    <textarea class="form-control" value="{{ $card['descricao'] }}" id="descricao" name="descricao">{{ $card['descricao'] }}</textarea>
                </div>
                <div class="col-12">
                    <label for="imagem" class="form-label">Imagem</label>
                    <input type="file" class="form-control" id="imagem" name="imagem">
                </div>
                <div class="col-12">
                    <label for="coluna_id" class="form-label">Coluna</label>
                    <select class="form-select" id="id_coluna" name="id_coluna">
                        @foreach ($colunas as $coluna)
                        @if ($card['id_coluna'] == $coluna['id'])
                        
                            <option value="{{ $coluna['id'] }}" selected>{{ $coluna['descricao'] }}</option>
                        @else
                            <option value="{{ $coluna['id'] }}">{{ $coluna['descricao'] }}</option>
                        @endif
                        
                        @endforeach
                    </select>


                    <button type="button" class="btn btn-primary mt-3" id="salvar">Salvar</button>


                        </div>
                </div>
         </div>
          <input type="hidden" id="id_card" name="id_card"
            value="{{ $card ['id'] }}">
            <img src="{{ Storage::url($card['imagem']) }}"
            style="max-width: 250px; max-height: 250px;"
            alt="imagem do card">
</html>

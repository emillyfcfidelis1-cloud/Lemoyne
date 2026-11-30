<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge"> 
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
     <script src ="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js" ></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-cookie/1.4.1/jquery.cookie.min.js"
        integrity="sha512-3j3VU6WC5rPQB4Ld1jnLV7Kd5xr+cq9avvhwqzbH/taCRNURoeEpoPBK9pDyeukwSxwRPJ8fDgvYXd6SkaZ2TA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>Document</title>
</head>
@vite('resources/js/home.js')
<body>
  
    @if($sou_aluno == 'N'):
    <a href="{{ route('cadastro_aviso') }}" class="btn btn-primary" style="margin-left: 20px;">Cadastrar Aviso</a>
     <h3 class="text-center mb-4">Bem-vindo ao Painel de Avisos - Sesi-SP, {{$funcionario->nome }}!</h3>
    @else
    <h2 class="text-center mt-5">Você não tem permissão para cadastrar avisos.</h2>
    <h2>Sou Aluno</h2>
    @endif


    <div class="row mt-3 justify-content-center d-flex">
        @foreach ($dados as $d)
            <div class="col-3 mb-3">
                <div class="card" style="width: 18rem;">
                    <img src="{{  Storage::url($d['imagem']) }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">{{($d['nome'])}}</h5>
                        <p class="card-text">{{($d['descricao'])}}</p>
                        <a href="#" class="btn btn-primary">Editar</a>
                        <button type="button" onclick="deleta_card({{ $d['id'] }})" class="btn btn-primary">Excluir</button>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="pt-BR">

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

    @vite('resources/js/home.js')

    <title>Painel de Avisos</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background-color: #f5f6f8;
            color: #252525;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        /* NAVBAR */

        .navbar {
            background-color: #E40520;
            min-height: 78px;
            padding: 12px 0;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .navbar img {
            height: 45px;
            width: auto;
            object-fit: contain;
        }

        /* CABEÇALHO DO PAINEL */

        .cabecalho-painel {
            max-width: 1400px;
            margin: 0 auto;
            padding: 55px 35px 25px;
        }

        .etiqueta-painel {
            display: inline-block;
            color: #E40520;
            background-color: #ffe8eb;
            padding: 7px 13px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .cabecalho-painel h1 {
            font-size: clamp(28px, 4vw, 38px);
            font-weight: 750;
            letter-spacing: -1.2px;
            color: #202124;
            margin-bottom: 10px;
        }

        .cabecalho-painel p {
            color: #777d87;
            font-size: 16px;
            margin: 0;
            line-height: 1.6;
        }

        .linha-decorativa {
            width: 48px;
            height: 4px;
            background-color: #E40520;
            border-radius: 10px;
            margin-top: 22px;
        }

        /* BOTÃO DE CADASTRAR */

        .botao-cadastrar {
            position: fixed;
            bottom: 28px;
            right: 30px;
            width: 62px;
            height: 62px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 0;
            background-color: #E40520;
            border: none;
            box-shadow: 0 6px 18px rgba(228, 5, 32, 0.28);
            transition: all 0.25s ease;
        }

        .botao-cadastrar svg {
            width: 29px;
            height: 29px;
        }

        .botao-cadastrar svg rect,
        .botao-cadastrar svg path {
            stroke: white;
        }

        .botao-cadastrar:hover {
            background-color: #c90019;
            transform: translateY(-4px);
            box-shadow: 0 9px 22px rgba(228, 5, 32, 0.35);
        }

        /* ÁREA DOS CARDS */

        .area-carrossel {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px 35px 20px;
        }

        .painel-horizontal {
            width: 100%;
            min-width: 0;
            overflow: hidden;
            padding: 10px 5px 25px;
        }

        .pagina-cards {
            display: none;
            gap: 24px;
            width: 100%;
        }

        .pagina-cards.ativa {
            display: flex;
            animation: aparecer 0.35s ease;
        }

        @keyframes aparecer {
            from {
                opacity: 0;
                transform: translateY(8px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .item-carrossel {
            flex: 0 0 calc((100% - 48px) / 3);
            min-width: 0;
            display: flex;
        }

        /* CARDS */

        .item-carrossel .card {
            width: 100% !important;
            height: 100%;
            min-height: 100%;
            border: 1px solid #e9eaee;
            border-radius: 17px;
            overflow: hidden;
            background-color: #ffffff;
            box-shadow: 0 3px 12px rgba(20, 25, 35, 0.045);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .item-carrossel .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 28px rgba(20, 25, 35, 0.10);
        }

        .card-img-top {
            width: 100%;
            height: 245px;
            object-fit: cover;
            display: block;
            background-color: #eeeeee;
        }

        .card-body {
            padding: 23px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .card-title {
            font-size: 19px;
            font-weight: 700;
            color: #252525;
            line-height: 1.4;
            margin-bottom: 12px;
        }

        .card-text {
            font-size: 14px;
            line-height: 1.7;
            color: #737984;
            margin-bottom: 22px;
            white-space: pre-line;
            overflow-wrap: anywhere;
        }

        /* BOTÕES DOS CARDS */

        .botoes-card {
            display: flex;
            gap: 9px;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #f0f0f0;
        }

        .botoes-card .btn {
            width: 37px;
            height: 37px;
            display: flex;
            align-items: center;
            justify-content: center;
            background-color: #f6f6f7 !important;
            border: 1px solid #e8e8eb !important;
            box-shadow: none !important;
            color: #555 !important;
            padding: 0;
            border-radius: 9px;
            transition: all 0.2s ease;
        }

        .botoes-card .btn svg {
            width: 17px;
            height: 17px;
            stroke: currentColor;
        }

        .botoes-card .btn:hover {
            background-color: #ffe8eb !important;
            border-color: #ffcbd2 !important;
            color: #E40520 !important;
        }

        /* SETAS DO CARROSSEL */

        .seta-carrossel {
            flex: 0 0 43px;
            width: 43px;
            height: 43px;
            border: 1px solid #e4e5e9;
            border-radius: 50%;
            background-color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
        }

        .seta-carrossel:hover {
            background-color: #E40520;
            border-color: #E40520;
        }

        .seta-carrossel svg {
            width: 20px;
            height: 20px;
            stroke: #444;
            transition: stroke 0.2s ease;
        }

        .seta-carrossel:hover svg {
            stroke: #ffffff;
        }

        .seta-carrossel:disabled {
            opacity: 0.35;
            cursor: not-allowed;
            box-shadow: none;
        }

        .seta-carrossel:disabled:hover {
            background-color: #ffffff;
            border-color: #e4e5e9;
        }

        .seta-carrossel:disabled:hover svg {
            stroke: #444;
        }

        /* INDICADOR DE PÁGINAS */

        .navegacao-info {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 13px;
            padding: 0 20px 35px;
            color: #9297a0;
            font-size: 13px;
        }

        .indicadores-paginas {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .indicador-pagina {
            width: 7px;
            height: 7px;
            border: none;
            border-radius: 10px;
            padding: 0;
            background-color: #d4d6dc;
            transition: all 0.25s ease;
        }

        .indicador-pagina.ativa {
            width: 23px;
            background-color: #E40520;
        }

        /* RESPONSIVIDADE */

        @media (max-width: 900px) {
            .area-carrossel {
                padding: 15px 20px;
                gap: 10px;
            }

            .pagina-cards {
                gap: 16px;
            }

            .item-carrossel {
                flex: 0 0 calc((100% - 32px) / 3);
            }

            .card-img-top {
                height: 210px;
            }

            .card-body {
                padding: 17px;
            }
        }

        @media (max-width: 576px) {
            .navbar {
                min-height: 68px;
            }

            .navbar img {
                height: 38px;
            }

            .cabecalho-painel {
                padding: 38px 22px 15px;
            }

            .cabecalho-painel h1 {
                font-size: 28px;
            }

            .cabecalho-painel p {
                font-size: 14px;
            }

            .area-carrossel {
                padding: 10px 12px;
                gap: 7px;
            }

            .pagina-cards {
                gap: 10px;
            }

            .item-carrossel {
                flex: 0 0 100%;
            }

            .card-img-top {
                height: 230px;
            }

            .card-body {
                padding: 20px;
            }

            .seta-carrossel {
                flex: 0 0 32px;
                width: 32px;
                height: 32px;
            }

            .seta-carrossel svg {
                width: 17px;
                height: 17px;
            }

            .botao-cadastrar {
                width: 56px;
                height: 56px;
                right: 20px;
                bottom: 20px;
                border-radius: 17px;
            }
        }
    </style>
</head>

<body>

    <nav class="navbar" data-bs-theme="dark">
        <div class="container-fluid d-flex align-items-center justify-content-between px-4">

            <img src="SESI1.png" alt="SESI">
            <img src="LOGOO.png" alt="Logo">

        </div>
    </nav>

    @if($sou_aluno == 'N')
        <a href="{{ route('cadastro_aviso') }}" class="botao-cadastrar" title="Cadastrar novo aviso">
            <svg viewBox="0 0 512 512" fill="none"
                xmlns="http://www.w3.org/2000/svg">
                <rect x="15" y="15" width="482" height="482"
                    rx="100" stroke="black" stroke-width="28"/>
                <path d="M256 130V382 M130 256H382"
                    stroke="black" stroke-width="28"
                    stroke-linecap="round"/>
            </svg>
        </a>
    @endif

    <header class="cabecalho-painel">

        <span class="etiqueta-painel">Painel de avisos</span>

        @if($sou_aluno == 'N')
            <h1>Bem-vindo ao nosso mural!</h1>
            <p>Compartilhe informações, novidades e acontecimentos importantes da nossa comunidade.</p>
        @else
            <h1>Fique por dentro!</h1>
            <p>Confira os avisos, novidades e acontecimentos importantes da nossa comunidade.</p>
        @endif

        <div class="linha-decorativa"></div>

    </header>

    <div class="area-carrossel">

        <button type="button" class="seta-carrossel" id="setaAnterior"
            onclick="passarCards(-1)" aria-label="Página anterior">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="none" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M15 18l-6-6 6-6"/>
            </svg>

        </button>

        <div class="painel-horizontal" id="painelHorizontal">

            <div class="pagina-cards ativa">

                @foreach ($dados as $d)

                    <div class="item-carrossel">

                        <div class="card">

                            <img src="{{ Storage::url($d['imagem']) }}"
                                class="card-img-top" alt="{{ $d['nome'] }}">

                            <div class="card-body">

                                <h5 class="card-title">{{ $d['nome'] }}</h5>

                                <p class="card-text">{{ $d['descricao'] }}</p>

                                @if($sou_aluno == 'N')
                                    <div class="botoes-card">

                                        <a href="{{ route('editar_card', ['id' => $d['id']]) }}"
                                            class="btn btn-primary" title="Editar">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M12 20h9"/>
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/>
                                            </svg>

                                        </a>

                                        <button type="button" onclick="deleta_card({{ $d['id'] }})"
                                            class="btn btn-primary" title="Excluir">

                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M3 6h18"/>
                                                <path d="M8 6V4h8v2"/>
                                                <path d="M19 6l-1 14H6L5 6"/>
                                                <path d="M10 11v5"/>
                                                <path d="M14 11v5"/>
                                            </svg>

                                        </button>

                                    </div>
                                @endif

                            </div>

                        </div>

                    </div>

                    @if ($loop->iteration % 3 == 0 && !$loop->last)
                        </div>
                        <div class="pagina-cards">
                    @endif

                @endforeach

            </div>

        </div>

        <button type="button" class="seta-carrossel" id="setaProxima"
            onclick="passarCards(1)" aria-label="Próxima página">

            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                fill="none" stroke-width="2" stroke-linecap="round"
                stroke-linejoin="round">
                <path d="M9 18l6-6-6-6"/>
            </svg>

        </button>

    </div>

    <div class="navegacao-info">
        <span id="contadorPaginas">Página 1 de 1</span>
        <div class="indicadores-paginas" id="indicadoresPaginas"></div>
    </div>

    <script>
        let paginaAtual = 0;

        function atualizarNavegacao() {
            const paginas = document.querySelectorAll('.pagina-cards');
            const anterior = document.getElementById('setaAnterior');
            const proxima = document.getElementById('setaProxima');
            const contador = document.getElementById('contadorPaginas');
            const indicadores = document.getElementById('indicadoresPaginas');

            const totalPaginas = paginas.length;

            if (totalPaginas === 0) {
                anterior.disabled = true;
                proxima.disabled = true;
                contador.textContent = 'Nenhum aviso disponível';
                indicadores.innerHTML = '';
                return;
            }

            anterior.disabled = paginaAtual === 0;
            proxima.disabled = paginaAtual === totalPaginas - 1;

            contador.textContent = `Página ${paginaAtual + 1} de ${totalPaginas}`;

            indicadores.innerHTML = '';

            paginas.forEach((pagina, indice) => {
                const indicador = document.createElement('button');

                indicador.type = 'button';
                indicador.className = 'indicador-pagina';

                if (indice === paginaAtual) {
                    indicador.classList.add('ativa');
                }

                indicador.setAttribute('aria-label', `Ir para a página ${indice + 1}`);

                indicador.addEventListener('click', function () {
                    irParaPagina(indice);
                });

                indicadores.appendChild(indicador);
            });
        }

        function irParaPagina(indice) {
            const paginas = document.querySelectorAll('.pagina-cards');

            if (indice < 0 || indice >= paginas.length) {
                return;
            }

            paginas[paginaAtual].classList.remove('ativa');

            paginaAtual = indice;

            paginas[paginaAtual].classList.add('ativa');

            atualizarNavegacao();
        }

        function passarCards(direcao) {
            irParaPagina(paginaAtual + direcao);
        }

        atualizarNavegacao();

        // Navegação por gesto no celular
        let toqueInicial = 0;

        const areaCarrossel = document.querySelector('.area-carrossel');

        areaCarrossel.addEventListener('touchstart', function (event) {
            toqueInicial = event.changedTouches[0].screenX;
        }, { passive: true });

        areaCarrossel.addEventListener('touchend', function (event) {
            const toqueFinal = event.changedTouches[0].screenX;
            const distancia = toqueFinal - toqueInicial;

            if (Math.abs(distancia) > 60) {
                passarCards(distancia < 0 ? 1 : -1);
            }
        }, { passive: true });
    </script>

</body>

</html>

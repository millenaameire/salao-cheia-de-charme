<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Cheia de Charme</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --preto: #141014;
            --lilas: #b68acb;
            --lilas-escuro: #7b4b94;
            --off-white: #f8f4f0;
            --rosa-lilas: #d8b4e2;
        }

        body {
            background-color: var(--off-white);
            color: var(--preto);
        }

        .navbar {
            background-color: rgba(20, 16, 20, 0.96);
            padding: 18px 0;
        }

        .navbar-brand {
            color: var(--off-white) !important;
            font-size: 1.4rem;
            letter-spacing: 1px;
        }

        .nav-link, .navbar-text {
            color: var(--off-white) !important;
            margin-left: 12px;
        }

        .nav-link:hover {
            color: var(--rosa-lilas) !important;
        }

        .hero {
            min-height: 560px;
            background: linear-gradient(135deg, #141014, #7b4b94, #d8b4e2);
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            padding-top: 90px;
        }

        .hero h1 {
            font-size: 4rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.3rem;
        }

        .btn-charme {
            background-color: var(--off-white);
            color: var(--preto);
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
        }

        .btn-charme:hover {
            background-color: var(--rosa-lilas);
            color: var(--preto);
        }

        .section-title {
            color: var(--lilas-escuro);
            font-weight: 700;
            margin-bottom: 25px;
        }

        .card {
            border: none;
            border-radius: 18px;
            background-color: white;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .preco {
            color: var(--lilas-escuro);
            font-weight: 700;
        }

        .contato-box {
            background: linear-gradient(135deg, #f8f4f0, #eadcf0);
            border-radius: 20px;
            padding: 35px;
        }

        footer {
            background-color: var(--preto);
            color: var(--off-white);
            padding: 35px 0 15px;
        }

        footer h5 {
            color: var(--rosa-lilas);
        }

        footer a {
            color: var(--off-white);
            text-decoration: none;
        }

        footer a:hover {
            color: var(--rosa-lilas);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/"> Cheia de Charme</a>

        <div class="navbar-nav ms-auto align-items-center">
            @auth
                <span class="navbar-text me-3">
                    Olá, {{ auth()->user()->name }}
                </span>
            @endauth

            <a class="nav-link" href="#quem-somos">Quem Somos</a>
            <a class="nav-link" href="#servicos">Serviços</a>
            <a class="nav-link" href="#contato">Contato</a>

            @auth
                @if(auth()->user()->is_admin)
                    <a class="nav-link" href="{{ route('dashboard') }}">Dashboard</a>
                @endif

                <a class="nav-link" href="{{ route('profile.edit') }}">Perfil</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-link nav-link">
                        Sair
                    </button>
                </form>
            @else
                <a class="nav-link" href="{{ route('login') }}">Login</a>
            @endauth
        </div>
    </div>
</nav>

<section class="hero">
    <div class="container">
        <h1>Salão Cheia de Charme</h1>
        <p>Beleza, cuidado e autoestima em cada detalhe.</p>

        @guest
            <a href="{{ route('register') }}" class="btn btn-charme btn-lg mt-3">
                Cadastre-se Agora
            </a>
        @endguest
    </div>
</section>

<section id="quem-somos" class="container py-5">
    <h2 class="text-center section-title">Quem Somos</h2>

    <p class="text-center fs-5">
        O Salão Cheia de Charme oferece serviços de beleza, cuidados capilares,
        hidratação, coloração e tratamentos especializados para realçar a autoestima
        e a beleza de nossos clientes.
    </p>
</section>

<section id="servicos" class="py-5" style="background-color: #fff;">
    <div class="container">
        <h2 class="text-center section-title">Nossos Serviços</h2>

        <div class="row">
            @forelse($servicos as $servico)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">

                    @if(str_contains(strtolower($servico->nome), 'corte'))
    <img src="{{ asset('images/corte.jpg') }}" class="card-img-top" alt="Corte Feminino">

@elseif(str_contains(strtolower($servico->nome), 'escova'))
    <img src="{{ asset('images/escova.jpg') }}" class="card-img-top" alt="Escova">

@elseif(str_contains(strtolower($servico->nome), 'hidratação') || str_contains(strtolower($servico->nome), 'hidratacao'))
    <img src="{{ asset('images/hidratacao.jpg') }}" class="card-img-top" alt="Hidratação">

@elseif(str_contains(strtolower($servico->nome), 'coloração') || str_contains(strtolower($servico->nome), 'coloracao'))
    <img src="{{ asset('images/coloracao.jpg') }}" class="card-img-top" alt="Coloração">

@elseif(str_contains(strtolower($servico->nome), 'progressiva'))
    <img src="{{ asset('images/progressiva.jpg') }}" class="card-img-top" alt="Progressiva">

@elseif(str_contains(strtolower($servico->nome), 'luzes'))
    <img src="{{ asset('images/luzes.jpg') }}" class="card-img-top" alt="Luzes">

@else
    <img src="{{ asset('images/salao.jpg') }}" class="card-img-top" alt="Serviço">
@endif

                        <div class="card-body text-center">
                            <h5 class="card-title">{{ $servico->nome }}</h5>
                            <p class="card-text">{{ $servico->descricao }}</p>
                            <h4 class="preco">
                                R$ {{ number_format($servico->preco, 2, ',', '.') }}
                            </h4>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-center">Nenhum serviço cadastrado.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="contato" class="container py-5">
    <div class="contato-box text-center">
        <h2 class="section-title">Contato</h2>

        <p><strong>Email:</strong> contato@cheiadecharme.com</p>
        <p><strong>Telefone:</strong> (13) 99999-9999</p>
        <p><strong>Endereço:</strong> Praia Grande - SP</p>
        <p><strong>Instagram:</strong> @cheiadecharme</p>
    </div>
</section>

<footer>
    <div class="container">
        <div class="row text-center text-md-start">
            <div class="col-md-4 mb-3">
                <h5>Cheia de Charme</h5>
                <p>Realçando sua beleza com cuidado, elegância e profissionalismo.</p>
            </div>

            <div class="col-md-4 mb-3">
                <h5>Menu</h5>
                <p><a href="#quem-somos">Quem Somos</a></p>
                <p><a href="#servicos">Serviços</a></p>
                <p><a href="#contato">Contato</a></p>
            </div>

            <div class="col-md-4 mb-3">
                <h5>Atendimento</h5>
                <p>Segunda a sábado</p>
                <p>Das 09h às 19h</p>
                <p>Praia Grande - SP</p>
            </div>
        </div>

        <hr>

        <p class="text-center mb-0">
            © 2026 - Salão Cheia de Charme. Todos os direitos reservados.
        </p>
    </div>
</footer>

</body>
</html>
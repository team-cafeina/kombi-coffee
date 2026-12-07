<?php

declare(strict_types=1);

require_once __DIR__ . '/../backend/config/bootstrap.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = (string) ($_POST['csrf_token'] ?? '');
    $nome = trim((string) ($_POST['nome'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $mensagem = trim((string) ($_POST['mensagem'] ?? ''));

    if ($token === '' || !hash_equals($_SESSION['csrf_token'], $token)) {
        flash('error', 'A sessão expirou. Atualize a página e tente novamente.');
    } elseif (
        $nome === '' || mb_strlen($nome) > 120
        || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 180
        || $mensagem === '' || mb_strlen($mensagem) > 2000
    ) {
        flash('error', 'Confira seu nome, e-mail e mensagem antes de enviar.');
    } else {
        try {
            (new SolicitacaoFranquia($pdo))->criar($nome, $email, $mensagem);
            flash('success', 'Recebemos seu interesse em abrir uma franquia. Obrigado!');
        } catch (Throwable $erro) {
            error_log('Falha ao salvar solicitação de franquia: ' . $erro->getMessage());
            flash('error', 'Não foi possível enviar agora. Tente novamente em instantes.');
        }
    }

    redirect('index.php#franqueado');
}

$mensagemSucessoFranquia = get_flash('success');
$mensagemErroFranquia = get_flash('error');
?>
<!DOCTYPE html>
<html lang="pt-br" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="assets/styles/app-output.css?v=5">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <title>KOMBI coffee</title>

</head>

<body class="bg-[#F8F8D9] font-['Poppins'] text-[#8D4805]">

    <!-- HEADER -->
    <header class="w-full bg-[#F8F8D9] px-6 md:px-12 py-8">

        <div class="relative mx-auto flex w-full max-w-7xl items-center justify-center">

            <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2.5 text-sm text-[#8D4805] md:gap-x-14">

                <a href="#produtos" class="hover:text-[#E35336] transition">Produtos</a>
                <a href="#cardapio" class="hover:text-[#E35336] transition">Cardápio</a>
                <a href="#historia" class="hover:text-[#E35336] transition">História</a>
                <a href="#localidade" class="hover:text-[#E35336] transition">Localidade</a>
                <a href="#franqueado" class="hover:text-[#E35336] transition">Quer ser um franqueado?</a>

            </nav>

            <div class="absolute right-0 hidden h-16 w-16 shrink-0 md:block">

                <img
                    src="../assets/images/KOMBI (2) 2.png"
                    alt="Mascote KOMBI coffee"
                    class="w-full h-full object-contain">

            </div>

        </div>

    </header>


    <main>

        <section id="inicio" class="w-full overflow-hidden">

            <div class="slider relative h-[280px] w-full overflow-hidden sm:h-[360px] md:h-[480px] lg:h-[570px]">

                <img
                    src="../assets/images/banner1.png"
                    alt="Banner KOMBI coffee"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="assets/images/kombi-kd-banner.png"
                    alt="Kombi antiga com uma menina, em estilo de fotografia de álbum"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="../assets/images/kombii.png"
                    alt="KOMBI coffee"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="../assets/images/banner2.png"
                    alt="Família ao lado de uma Kombi em uma fotografia com tons quentes"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="assets/images/banner-biscoito-kombi-sem-logo.png"
                    alt="Bebidas KOMBI coffee ao lado de um biscoito decorado"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="assets/images/banner-preparo-cafe.jpg"
                    alt="Barista preparando uma bebida de café"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="assets/images/banner-cafe-wilbeck.jpg"
                    alt="Interior de cafeteria com balcão e cardápio"
                    class="absolute inset-0 h-full w-full object-cover object-center">

                <img
                    src="assets/images/banner-cafe-fachada.jpg"
                    alt="Interior de cafeteria com fachada envidraçada"
                    class="absolute inset-0 h-full w-full object-cover object-center">

            </div>

            <div id="slider-indicadores" class="flex justify-end gap-2.5 px-5 py-3.5" role="group" aria-label="Escolher imagem do banner"></div>

        </section>
        <section class="bg-[#F8F8D9] py-16 md:py-24 pb-0">

            <div class="w-full mx-auto">

                <div class="max-w-7xl mx-auto text-center mb-12 px-6">

                    <p class="text-[#8D4805] text-base md:text-lg leading-8 font-light">

                        Mais do que servir café, nós criamos uma atmosfera.
                        Nosso espaço combina a estética acolhedora das décadas
                        passadas — tons terrosos, luzes quentes e com a
                        praticidade que o seu dia pede.

                    </p>

                </div>


                <div class="grid grid-cols-2 md:grid-cols-5 gap-0 w-full">

                    <img
                        src="../assets/images/Rectangle 115.png"
                        alt="Ambiente KOMBI coffee"
                        class="w-full h-64 md:h-[600px] object-cover">

                    <img
                        src="../assets/images/Rectangle 116.png"
                        alt="Ambiente KOMBI coffee"
                        class="w-full h-64 md:h-[600px] object-cover">

                    <img
                        src="../assets/images/Rectangle 118.png"
                        alt="Ambiente KOMBI coffee"
                        class="w-full h-64 md:h-[600px] object-cover">

                    <img
                        src="../assets/images/Rectangle 119 (1).png"
                        alt="Ambiente KOMBI coffee"
                        class="w-full h-64 md:h-[600px] object-cover">

                    <img
                        src="../assets/images/Rectangle 117.png"
                        alt="Ambiente KOMBI coffee"
                        class="w-full h-64 md:h-[600px] object-cover col-span-2 md:col-span-1">

                </div>

            </div>

        </section>

        <section id="produtos" class="scroll-mt-10 bg-[#F8F8D9] px-6 pt-12 pb-4 md:pt-[72px] md:pb-6">

            <div class="max-w-7xl mx-auto">

                <h2 class="mb-7 text-center text-3xl font-bold text-[#8D4805] md:mb-10 md:text-5xl">

                    kombi <span class="text-[#E35336]">style</span>

                </h2>


                <div id="produtos-lista" class="grid grid-cols-2 gap-x-6 gap-y-6 md:grid-cols-3 md:gap-y-8 lg:grid-cols-5">

                    <a href="../produto.html?item=bolsa" data-produto="bolsa" aria-haspopup="dialog" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275240.png"
                                alt="Bolsa KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                    </a>

                    <a href="../produto.html?item=bone" data-produto="bone" aria-haspopup="dialog" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275239.png"
                                alt="Boné KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                    </a>


                    <a href="../produto.html?item=camiseta" data-produto="camiseta" aria-haspopup="dialog" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275238.png"
                                alt="Camiseta KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                    </a>

                    <a href="../produto.html?item=caneca" data-produto="caneca" aria-haspopup="dialog" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275236.png"
                                alt="Caneca KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                    </a>


                    <!-- BABY LOOK -->
                    <a href="../produto.html?item=babylook" data-produto="babylook" aria-haspopup="dialog" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275237.png"
                                alt="Baby look KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                    </a>

                </div>

            </div>

        </section>

        <section id="cardapio" class="relative my-8 mb-[90px] h-[clamp(500px,80vh,720px)] w-full overflow-hidden">
            <img
                src="../assets/images/Rectangle 115 (1).png"
                alt="KOMBI coffee"
                class="absolute inset-0 h-full w-full object-cover object-center">

            <div class="absolute inset-0 bg-[#F8F8D9]/65"></div>

            <!-- Conteúdo centralizado -->
            <div class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-3">

                <h2 class="m-0 text-center text-[clamp(36px,4vw,64px)] font-medium text-[#E35336]">
                    Acesse o nosso cardápio
                </h2>
                <a
                    href="./pages/cardapio.php"
                    class="inline-block rounded-full bg-[#E35336] px-12 py-3.5 text-xl font-medium text-white no-underline transition-colors hover:bg-[#8D4805] md:px-[72px] md:py-[18px] md:text-2xl">
                    Acesse
                </a>

            </div>

        </section>

        <section id="historia" class="bg-[#F8F8D9] px-6 py-12 md:py-14 scroll-mt-10">

            <div class="mx-auto w-full max-w-5xl">

                <h2 class="mb-7 text-center text-2xl font-semibold text-[#8D4805] md:text-4xl">
                    A história por trás da xícara
                </h2>

                <div class="flex flex-col items-center justify-center gap-8 md:flex-row md:gap-12">
                    <img
                        src="../assets/images/Rectangle 112.png"
                        alt="História da KOMBI coffee"
                        class="aspect-[1.56] w-full max-w-[560px] rounded-sm object-cover md:w-[52%] md:max-w-none">

                    <p class="w-full text-left text-base leading-relaxed text-[#8D4805] md:flex-1 md:text-justify md:text-lg">
                        A nossa cafeteria nasceu de um sonho de infância
                        e de uma homenagem cheia de carinho. Fundada por
                        Sophia Vergara que cresceu vendo o pai transformar
                        a paixão pelo café.
                    </p>

                </div>

                <div class="mt-7 text-base leading-relaxed text-[#8D4805]">

                    <p>
                        "Quando decidi abrir este espaço em 2018, sabia que
                        não seria apenas um negócio, mas uma forma de honrar
                        os ensinamentos do meu pai e a arte de acolher pessoas.
                        Unimos a nostalgia dos anos 70 com processos modernos
                        para que cada cliente sinta que este lugar também é um
                        pouco seu."
                    </p>

                    <strong class="italic underline block mt-1">
                        — Sophia Vergara, Fundadora
                    </strong>

                </div>

            </div>

        </section>


        <section id="localidade" class="w-full scroll-mt-10 px-6 py-12 md:py-14">

            <div class="mx-auto grid w-full max-w-[1200px] grid-cols-1 items-center gap-8 rounded-md bg-[#84915B] p-8 md:grid-cols-2 md:gap-12 md:p-12">

                <div class="w-full max-w-[420px] justify-self-center md:translate-x-8">

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=KOMBI+Coffee+Sao+Paulo"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative mx-auto block h-[260px] w-[340px] max-w-full overflow-hidden rounded-md">

                        <img
                            src="../assets/images/banner4.png"
                            alt="Fachada da KOMBI coffee"
                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105">


                        <div class="absolute inset-0 flex items-center justify-center bg-black/0 transition duration-300 group-hover:bg-black/45">

                            <span class="rounded-full bg-[#8D4805] px-6 py-2 text-sm font-medium text-white opacity-0 transition duration-300 group-hover:opacity-100">
                                Ver no Maps
                            </span>

                        </div>

                    </a>

                    <p class="mt-3 text-base leading-relaxed text-white md:text-lg">
                        Av. José Maria Whitaker, 370 - Vila Mariana, São Paulo - SP, 04057-000
                    </p>

                </div>

                <div class="w-full max-w-[320px] justify-self-start text-white md:translate-x-8">

                    <h2 class="mb-5 text-3xl font-semibold md:text-5xl">
                        Localidade
                    </h2>

                    <p class="text-left text-lg leading-relaxed md:text-xl">
                        Um espaço pensado para você dar uma pausa no dia,
                        encontrar amigos ou trabalhar com um bom café
                        ao lado.
                    </p>

                </div>

            </div>

        </section>

        <section id="franqueado" class="flex min-h-[95vh] scroll-mt-0 items-center bg-[#F8F8D9] px-6 py-16 md:py-20">

            <div class="w-full max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-24">

                <div class="w-full">

                    <h2 class="mb-4 text-[clamp(32px,3.2vw,52px)] font-semibold leading-tight text-[#8D4805]">
                        quer ser um
                        <br>
                        franqueado?
                    </h2>

                    <p class="text-left text-lg leading-relaxed text-[#8D4805] md:text-2xl">
                        Na KOMBI Coffee, tradição e inovação caminham juntas.
                        Procuramos parceiros com visão de futuro, dedicados
                        a construir relacionamentos e a levar nossa paixão
                        pelo café e pelo bem-receber para novas cidades.
                    </p>

                </div>

                <?php if ($mensagemSucessoFranquia !== null): ?>
                    <p class="mb-4 rounded-lg border border-green-700/20 bg-green-50 px-4 py-3 text-sm text-green-800" role="status"><?= e($mensagemSucessoFranquia) ?></p>
                <?php endif; ?>
                <?php if ($mensagemErroFranquia !== null): ?>
                    <p class="mb-4 rounded-lg border border-red-700/20 bg-red-50 px-4 py-3 text-sm text-red-800" role="alert"><?= e($mensagemErroFranquia) ?></p>
                <?php endif; ?>

                <form method="post" action="index.php#franqueado" class="w-full flex flex-col gap-4">
                    <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                    <!-- Nome -->
                    <div class="flex flex-col gap-1">
                        <label for="nome" class="text-[#8D4805] text-base">
                            Nome
                        </label>

                        <input
                            type="text"
                            id="nome"
                            name="nome"
                            placeholder="Digite seu nome"
                            required
                            class="h-16 w-full border border-[#B9A98E] bg-white/70 px-4 py-3.5 text-base text-[#8D4805] outline-none placeholder:text-[#CFC5B8] focus:border-[#8D4805]">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label for="email" class="text-[#8D4805] text-base">
                            E-mail
                        </label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            placeholder="Digite seu e-mail"
                            required
                            class="h-16 w-full border border-[#B9A98E] bg-white/70 px-4 py-3.5 text-base text-[#8D4805] outline-none placeholder:text-[#CFC5B8] focus:border-[#8D4805]">
                    </div>

                    <div class="flex flex-col gap-1">
                        <label for="mensagem" class="text-[#8D4805] text-base">
                            Mensagem
                        </label>

                        <textarea
                            id="mensagem"
                            name="mensagem"
                            rows="1"
                            placeholder="Escreva sua mensagem"
                            required
                            class="h-16 w-full resize-none border border-[#B9A98E] bg-white/70 px-4 py-3.5 text-base text-[#8D4805] outline-none placeholder:text-[#CFC5B8] focus:border-[#8D4805]"></textarea>
                    </div>

                    <button
                        type="submit"
                        class="h-14 w-40 self-end rounded-full bg-[#8D4805] px-6 text-base text-white shadow-md transition duration-300 hover:scale-105 hover:bg-[#E35336]">
                        Enviar
                    </button>

                </form>

            </div>

        </section>


        <footer class="bg-[#F8F8D9] border-t border-[#D8D4B8] px-6 py-10">
            <div class="mx-auto flex w-full max-w-[768px] flex-col items-start justify-between gap-6 md:flex-row">
                <div class="flex flex-col gap-3">
                    <p class="text-[#8D4805] text-sm font-medium">
                        team cafeína @ 2026 - Centro Universitário Senac Santo Amaro
                    </p>

                    <div class="flex items-center gap-2 whitespace-nowrap text-[#8D4805]">
                        <img class="h-7 w-7 shrink-0 object-contain" src="assets/icons/boxicons_coffee-beans-filled.png" alt="">
                        <span class="text-xl font-semibold leading-tight">team cafeína</span>
                    </div>

                    <div class="flex items-center gap-2 whitespace-nowrap text-[#84915B]">
                        <svg class="h-7 w-7 shrink-0" aria-hidden="true" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <circle cx="14" cy="14" r="11"/>
                            <path d="M14 3v22M6 8l8 6M22 8l-8 6M14 14l-8 6M14 14l8 6"/>
                        </svg>
                        <span class="text-xl font-semibold leading-tight">kombi coffee</span>
                    </div>
                </div>

                <nav aria-label="Links do projeto" class="flex shrink-0 items-center gap-5 pt-1 md:self-start">
                    <a href="#" aria-label="Acessibilidade" class="flex h-5 w-5 items-center justify-center transition hover:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-[#8D4805]">
                        <img class="block h-full w-full object-contain" src="assets/icons/octicon_accessibility-inset-16.png" alt="">
                    </a>
                    <a href="#" aria-label="Figma" class="flex h-5 w-5 items-center justify-center transition hover:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-[#8D4805]">
                        <img class="block h-full w-full object-contain" src="assets/icons/devicon_figma.png" alt="">
                    </a>
                    <a href="https://github.com/team-cafeina/kombi-coffee" aria-label="GitHub" target="_blank" rel="noopener noreferrer" class="flex h-5 w-5 items-center justify-center transition hover:opacity-70 focus-visible:outline-2 focus-visible:outline-offset-[3px] focus-visible:outline-[#8D4805]">
                        <img class="block h-full w-full object-contain" src="assets/icons/Group.png" alt="">
                    </a>
                </nav>
            </div>
        </footer>

    </main>

    <div id="produto-modal" class="fixed inset-0 z-[1000] grid place-items-center p-2.5 sm:p-5" hidden>
        <div class="absolute inset-0 bg-[#231A14]/50" data-fechar-produto></div>
        <section class="relative max-h-[94vh] w-[min(100%,980px)] overflow-y-auto bg-[#FFFFF5] px-[18px] pt-[54px] pb-[22px] text-[#51392E] shadow-[0_20px_70px_rgba(0,0,0,0.24)] sm:max-h-[min(90vh,760px)] sm:p-[clamp(24px,4vw,54px)]" role="dialog" aria-modal="true" aria-labelledby="produto-modal-nome">
            <button type="button" class="absolute top-3 right-4 z-10 h-[38px] w-[38px] cursor-pointer rounded-full border border-[#E9E5D8] bg-[#FFFFF5] text-[25px] leading-none text-[#51392E]" aria-label="Fechar detalhes do produto" data-fechar-produto>&times;</button>

            <div class="grid grid-cols-1 gap-[22px] sm:grid-cols-[minmax(0,1fr)_minmax(0,0.9fr)] sm:gap-x-9 sm:gap-y-7">
                <div class="grid grid-cols-[48px_minmax(0,1fr)] gap-2 sm:grid-cols-[58px_minmax(0,1fr)] sm:gap-3">
                    <div id="produto-modal-miniaturas" class="flex flex-col gap-2.5"></div>
                    <div class="flex aspect-square w-full items-center justify-center bg-white">
                        <img id="produto-modal-imagem" class="h-full w-full object-contain" src="" alt="">
                    </div>
                </div>

                <div class="flex flex-col gap-4 pt-1">
                    <div>
                        <p class="text-xs uppercase tracking-[0.2em] text-[#9A8B7D] mb-2">KOMBI STYLE</p>
                        <h2 id="produto-modal-nome" class="text-2xl md:text-3xl font-semibold"></h2>
                    </div>

                    <div class="space-y-1">
                        <p id="produto-modal-preco-antigo" class="text-base text-[#E35336] line-through"></p>
                        <p id="produto-modal-preco" class="text-2xl font-semibold text-[#718B42]"></p>
                        <p id="produto-modal-parcelamento" class="text-sm text-[#A7B58A]"></p>
                    </div>

                    <div id="produto-modal-area-cores">
                        <p id="produto-modal-cor-nome" class="text-base text-[#888888] mb-3"></p>
                        <div id="produto-modal-cores" class="flex flex-wrap gap-2.5"></div>
                    </div>

                    <div id="produto-modal-area-tamanhos">
                        <p class="text-base text-[#888888] mb-3">Tamanho:</p>
                        <div id="produto-modal-tamanhos" class="flex flex-wrap gap-2.5"></div>
                    </div>
                </div>

                <div class="mt-1 border-t border-[#E9E5D8] pt-5 sm:col-span-2">
                    <h3 class="text-lg font-semibold mb-2">descrição</h3>
                    <p id="produto-modal-descricao" class="text-sm text-[#888888] leading-relaxed"></p>
                </div>
            </div>
        </section>
    </div>

    <script src="../assets/js/script.js?v=3"></script>
    <script src="../assets/js/product-modal.js?v=2"></script>

</body>

</html>

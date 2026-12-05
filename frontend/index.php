<?php

declare(strict_types=1); ?>
<!DOCTYPE html>
<html lang="pt-br" style="scroll-behavior: smooth;">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="../assets/styles/tailwind-output.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <title>KOMBI coffee</title>

    <!-- Ajustes responsivos da home (independem do CSS compilado). -->
    <style>
        .home-nav { column-gap: 20px; row-gap: 10px; }
        .home-cta-botao { padding: 14px 48px; font-size: 20px; }
        .home-historia-img { height: 260px; }
        .home-historia-texto { font-size: 17px; }
        .home-franqueado-texto { font-size: 18px; }
        .texto-justificado { text-align: left; }

        @media (min-width: 768px) {
            .home-nav { column-gap: 56px; }
            .home-cta-botao { padding: 18px 72px; font-size: 24px; }
            .home-historia-img { height: 400px; }
            .home-historia-texto { font-size: 20px; }
            .home-franqueado-texto { font-size: 24px; }
            .texto-justificado { text-align: justify; }
        }
    </style>
</head>

<body class="bg-[#F8F8D9] font-['Poppins'] text-[#8D4805]">

    <!-- HEADER -->
    <header class="w-full bg-[#F8F8D9] px-6 md:px-12 py-8">

        <div class="relative mx-auto flex w-full max-w-7xl items-center justify-center">

            <nav class="home-nav flex flex-wrap items-center justify-center text-sm text-[#8D4805]">

                <a href="#produtos" class="hover:text-[#E35336] transition">Produtos</a>
                <a href="#cardapio" class="hover:text-[#E35336] transition">Cardápio</a>
                <a href="#historia" class="hover:text-[#E35336] transition">História</a>
                <a href="#localidade" class="hover:text-[#E35336] transition">Localidade</a>
                <a href="#franqueado" class="hover:text-[#E35336] transition">Quer ser um franqueado?</a>

            </nav>

            <div class="absolute right-0 hidden h-16 w-16 shrink-0 md:block" style="right: 0;">

                <img
                    src="../assets/images/KOMBI (2) 2.png"
                    alt="Mascote KOMBI coffee"
                    class="w-full h-full object-contain">

            </div>

        </div>

    </header>


    <main>

        <section id="inicio" class="w-full overflow-hidden">

            <div class="slider relative w-full h-[300px] md:h-[550px] overflow-hidden">

                <img
                    src="../assets/images/banner1.png"
                    alt="Banner KOMBI coffee"
                    class="absolute inset-0 w-full h-full object-cover">

                <img
                    src="../assets/images/kombi kd.png"
                    alt="KOMBI coffee"
                    class="absolute inset-0 w-full h-full object-cover">

                <img
                    src="../assets/images/banner3.png"
                    alt="Banner KOMBI coffee"
                    class="absolute inset-0 w-full h-full object-cover">

                <img
                    src="../assets/images/kombii.png"
                    alt="KOMBI coffee"
                    class="absolute inset-0 w-full h-full object-cover">

                <img
                    src="../assets/images/banner5.png"
                    alt="Banner KOMBI coffee"
                    class="absolute inset-0 w-full h-full object-cover">

            </div>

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

        <section id="produtos" class="bg-[#F8F8D9] px-6 py-16 md:py-24">

            <div class="max-w-7xl mx-auto">

                <h2 class="text-3xl md:text-5xl text-center font-bold text-[#8D4805] mb-14">

                    kombi <span class="text-[#E35336]">style</span>

                </h2>


                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-x-6 gap-y-12">

                    <a href="../produto.html?item=bolsa" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275240.png"
                                alt="Bolsa KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                        <p class="text-[#8D4805] mt-4 font-semibold">Bolsa KOMBI</p>

                    </a>

                    <a href="../produto.html?item=bone" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275239.png"
                                alt="Boné KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                        <p class="text-[#8D4805] mt-4 font-semibold">Boné KOMBI</p>

                    </a>


                    <a href="../produto.html?item=camiseta" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275238.png"
                                alt="Camiseta KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                        <p class="text-[#8D4805] mt-4 font-semibold">Camiseta KOMBI</p>

                    </a>

                    <a href="../produto.html?item=caneca" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275236.png"
                                alt="Caneca KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                        <p class="text-[#8D4805] mt-4 font-semibold">Caneca KOMBI</p>

                    </a>


                    <!-- BABY LOOK -->
                    <a href="../produto.html?item=babylook" class="group text-left">

                        <div class="overflow-hidden">

                            <img
                                src="../assets/images/Group 1171275237.png"
                                alt="Baby look KOMBI"
                                class="w-full h-56 md:h-64 object-contain transition-transform duration-300 group-hover:scale-105">

                        </div>

                        <p class="text-[#8D4805] mt-4 font-semibold">Baby look KOMBI</p>

                    </a>

                </div>

            </div>

        </section>

        <section id="cardapio" style="
   position: relative;
width: 100%;
height: clamp(500px, 80vh, 720px);
margin: 32px 0 90px;
overflow: hidden;
">
            <img
                src="../assets/images/Rectangle 115 (1).png"
                alt="KOMBI coffee"
                style="
            position: absolute;
            width: 100%;
            height: 100%;
            inset: 0;
            object-fit: cover;
            object-position: center;
        ">

            <div style="
        position: absolute;
        inset: 0;
        background-color: rgba(248, 248, 217, 0.65);
    "></div>

            <!-- Conteúdo centralizado -->
            <div style="
        position: absolute;
        inset: 0;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 12px;
        z-index: 2;
    ">

                <h2 style="
            color: #E35336;
            font-size: clamp(36px, 4vw, 64px);
            font-weight: 500;
            text-align: center;
            margin: 0;
        ">
                    Acesse o nosso cardápio
                </h2>
                <a
                    href="./pages/cardapio.php"
                    class="home-cta-botao"
                    style="
                display: inline-block;
                background-color: #E35336;
                color: white;
                text-decoration: none;
                border-radius: 30px;
                font-weight: 500;
                transition: background-color 0.3s;
            "
                    onmouseover="this.style.backgroundColor='#8D4805'"
                    onmouseout="this.style.backgroundColor='#E35336'">
                    Acesse
                </a>

            </div>

        </section>

        <section id="historia" class="bg-[#F8F8D9] px-6 py-12 md:py-14 scroll-mt-10">

            <div class="max-w-5xl mx-auto">

                <h2 class="text-[#8D4805] text-2xl md:text-3xl font-semibold text-center mb-7">
                    A história por trás da xícara
                </h2>

                <div class="flex flex-col md:flex-row items-center justify-center gap-8 md:gap-12">
                    <img
                        src="../assets/images/Rectangle 112.png"
                        alt="História da KOMBI coffee"
                        class="home-historia-img w-full md:w-[40%] object-cover rounded-sm"
                        style="width: 600px; max-width: 100%; object-fit: cover;">

                    <p class="home-historia-texto texto-justificado w-full md:w-[38%] text-[#8D4805] leading-relaxed">
                        A nossa cafeteria nasceu de um sonho de infância
                        e de uma homenagem cheia de carinho. Fundada por
                        Sophia Vergara que cresceu vendo o pai transformar
                        a paixão pelo café.
                    </p>

                </div>

                <div class="mt-7 text-[#8D4805] text-base leading-relaxed">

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


        <section id="localidade" class="w-full px-6 py-12 md:py-14 scroll-mt-10">

            <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-center justify-center gap-10 md:gap-16"
                style="background-color: #84915B; border-radius: 10px; padding: 32px;">

                <div class="w-full max-w-[380px] shrink-0">

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=KOMBI+Coffee+Sao+Paulo"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group relative block w-full h-[150px] overflow-hidden rounded-md">

                        <img
                            src="../assets/images/banner4.png"
                            alt="Fachada da KOMBI coffee"
                            class="w-full h-full object-contain transition duration-500 group-hover:scale-105">


                        <div class="absolute inset-0 flex items-center justify-center bg-black/0 transition duration-300 group-hover:bg-black/45">

                            <span class="rounded-full bg-[#8D4805] px-6 py-2 text-sm font-medium text-white opacity-0 transition duration-300 group-hover:opacity-100">
                                Ver no Maps
                            </span>

                        </div>

                    </a>

                    <p class="mt-3 text-sm text-white">
                        Av. José Maria Whitaker, 370 - Vila Mariana, São Paulo - SP, 04057-000
                    </p>

                </div>

                <div class="w-full max-w-[300px] text-white">

                    <h2 class="mb-5 text-3xl font-semibold">
                        Localidade
                    </h2>

                    <p class="texto-justificado text-lg leading-relaxed">
                        Um espaço pensado para você dar uma pausa no dia,
                        encontrar amigos ou trabalhar com um bom café
                        ao lado.
                    </p>

                </div>

            </div>

        </section>

        <section id="franqueado" class="bg-[#F8F8D9] px-6 py-16 md:py-20" style="min-height: 95vh; scroll-margin-top: 0; display: flex; align-items: center;">

            <div class="w-full max-w-5xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-12 md:gap-24">

                <div class="w-full">

                    <h2 class="text-[#8D4805] text-3xl md:text-4xl font-semibold leading-tight mb-4"
                        style="font-size: clamp(32px, 3.2vw, 52px);">
                        quer ser um
                        <br>
                        franqueado?
                    </h2>

                    <p class="home-franqueado-texto text-[#8D4805] leading-relaxed text-left">
                        Na KOMBI Coffee, tradição e inovação caminham juntas.
                        Procuramos parceiros com visão de futuro, dedicados
                        a construir relacionamentos e a levar nossa paixão
                        pelo café e pelo bem-receber para novas cidades.
                    </p>

                </div>

                <form class="w-full flex flex-col gap-4">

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
                            class="w-full border border-[#B9A98E] bg-white/70 px-3 py-2.5 text-sm text-[#8D4805] outline-none focus:border-[#8D4805] placeholder:text-[#CFC5B8]" style="height: 64px; font-size: 16px; padding: 14px 16px;">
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
                            class="w-full border border-[#B9A98E] bg-white/70 px-3 py-2.5 text-sm text-[#8D4805] outline-none focus:border-[#8D4805] placeholder:text-[#CFC5B8]" style="height: 64px; font-size: 16px; padding: 14px 16px;">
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
                            class="w-full resize-none border border-[#B9A98E] bg-white/70 px-3 py-2.5 text-sm text-[#8D4805] outline-none focus:border-[#8D4805] placeholder:text-[#CFC5B8]"
                            style="height: 64px; font-size: 16px; padding: 14px 16px;"></textarea>
                    </div>

                    <button
                        type="submit"
                        class="self-end w-32 rounded-full bg-[#8D4805] px-6 py-2 text-sm text-white shadow-md transition duration-300 hover:bg-[#E35336] hover:scale-105"
                        style="width: 160px; height: 56px; font-size: 16px;">
                        Enviar
                    </button>

                </form>

            </div>

        </section>


        <footer class="bg-[#F8F8D9] border-t border-[#D8D4B8] px-6 py-8">

            <div class="max-w-5xl mx-auto flex flex-col md:flex-row items-start md:items-center justify-between gap-6">

                <div class="flex flex-col gap-3">

                    <p class="text-[#8D4805] text-sm font-medium">
                        team cafeína @ 2026 - Centro Universitário Senac Santo Amaro
                    </p>

                    <div class="flex items-center gap-2">
                        <span class="text-2xl">☕</span>
                        <span class="text-[#8D4805] font-semibold">
                            team cafeína
                        </span>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-2xl text-[#84915B]">☮</span>
                        <span class="text-[#84915B] font-semibold">
                            kombi coffee
                        </span>
                    </div>

                </div>

                <div class="flex items-center gap-5">

                    <a href="#" aria-label="Acessibilidade"
                        class="text-[#8D4805] text-xl hover:text-[#E35336] transition">
                        ♿
                    </a>

                    <a href="#" aria-label="Figma"
                        class="text-[#8D4805] text-xl hover:text-[#E35336] transition">
                        🎨
                    </a>

                    <a href="#" aria-label="GitHub"
                        class="text-[#8D4805] text-xl hover:text-[#E35336] transition">
                        ◉
                    </a>

                    <a href="#" aria-label="Notion"
                        class="text-[#8D4805] text-xl hover:text-[#E35336] transition">
                        ▣
                    </a>

                </div>

            </div>

        </footer>

    </main>

    <script src="../assets/js/script.js"></script>

</body>

</html>
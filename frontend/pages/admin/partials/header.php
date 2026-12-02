<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'KOMBI Coffee - Painel Administrativo') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        kombi: {
                            cream: '#F8F8D9',
                            brown: '#8D4805',
                            'brown-dark': '#6E3703',
                            mustard: '#E2A700',
                            terracotta: '#E35336',
                            moss: '#7E8C54',
                            'moss-dark': '#6B7846',
                            surface: '#FFFFFF',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-kombi-cream font-sans text-kombi-brown antialiased selection:bg-kombi-moss selection:text-white">
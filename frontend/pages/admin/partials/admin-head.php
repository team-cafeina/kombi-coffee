<?php
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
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
                            page: '#FDFDEC',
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
    <!-- Componentes visuais do painel (mesmo estilo dos protótipos). -->
    <style type="text/tailwindcss">
        @layer components {
            .k-panel { @apply rounded-2xl border border-gray-200/80 bg-white shadow-sm; }
            .k-card { @apply rounded-xl border border-gray-200 bg-white shadow-sm; }

            .k-label { @apply mb-1.5 block text-sm font-semibold text-gray-800; }
            .k-input { @apply w-full rounded-lg border border-gray-200 bg-white px-3.5 py-2.5 text-sm text-gray-800 shadow-sm placeholder:text-gray-400 focus:border-kombi-moss focus:outline-none focus:ring-2 focus:ring-kombi-moss/20; }

            .k-btn-primary { @apply inline-flex items-center justify-center gap-2 rounded-lg bg-kombi-moss px-5 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-kombi-moss-dark; }
            .k-btn-outline { @apply inline-flex items-center justify-center gap-2 rounded-lg border border-kombi-moss bg-white px-5 py-2.5 text-sm font-medium text-kombi-moss shadow-sm transition hover:bg-kombi-moss/5; }
            .k-btn-cancel { @apply inline-flex items-center justify-center gap-2 rounded-lg border border-kombi-brown/70 bg-white px-5 py-2.5 text-sm font-medium text-kombi-brown transition hover:bg-kombi-brown/5; }

            .k-icon-btn { @apply inline-flex h-7 w-7 items-center justify-center rounded-md bg-red-50 text-red-400 transition hover:bg-red-100 hover:text-red-500; }

            .k-table { @apply w-full border-collapse text-sm; }
            .k-table thead th { @apply whitespace-nowrap px-4 py-3.5 text-center font-semibold text-gray-800; }
            .k-table tbody td { @apply px-4 py-3 text-center text-gray-700; }
            .k-table tbody tr { @apply border-t border-gray-100 transition hover:bg-gray-50/70; }

            .k-badge { @apply inline-flex items-center whitespace-nowrap rounded-md border px-2.5 py-1 text-xs font-medium; }
            .k-badge-ok { @apply border-emerald-100 bg-emerald-50 text-emerald-500; }
            .k-badge-warn { @apply border-amber-100 bg-amber-50 text-amber-500; }
            .k-badge-danger { @apply border-red-100 bg-red-50 text-red-400; }
            .k-badge-info { @apply border-sky-100 bg-sky-50 text-sky-500; }
            .k-badge-neutral { @apply border-gray-200 bg-gray-50 text-gray-500; }
        }
    </style>
    <!-- Celular: cada linha das tabelas vira um card (rótulos vêm do <thead>, ver admin-layout-fim.php). -->
    <style>
        @media (max-width: 639px) {
            .k-table thead { display: none; }
            .k-table, .k-table tbody, .k-table tfoot { display: block; width: 100%; }
            .k-table tbody tr { display: block; padding: 12px 16px; }
            .k-table tbody td {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 12px;
                padding: 4px 0 !important;
                text-align: right !important;
            }
            .k-table tbody td[data-label]::before {
                content: attr(data-label);
                flex-shrink: 0;
                font-size: 12px;
                font-weight: 600;
                color: #6b7280;
                text-align: left;
            }
            .k-table tbody td:not([data-label]) { display: block; padding-bottom: 8px !important; text-align: left !important; }
            .k-table tbody td[colspan] { padding: 24px 0 !important; text-align: center !important; }
            .k-table tfoot tr { display: flex; justify-content: space-between; padding: 12px 16px; }
            .k-table tfoot th { display: block; padding: 0 !important; }
        }
    </style>
</head>
<body class="bg-kombi-page font-sans text-gray-800 antialiased selection:bg-kombi-moss selection:text-white">

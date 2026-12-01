<?php
$pageTitle = $pageTitle ?? 'Bil kassen';
$basePath = $basePath ?? '';

require_once dirname(__DIR__, 2) . '/backend/auth.php';

$userIsLoggedIn = isLoggedIn();

?>
<!DOCTYPE html>
<html lang="da">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?></title>

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --color-primary: #0f172a;
            --color-accent: #2563eb;
            --color-page: #f8fafc;
            --color-surface: #ffffff;
            --color-content: #1e293b;
            --color-danger: #dc2626;
            --color-success: #15803d;
        }
    </style>
    <style>
        /* Keep numeric input fields clean, and remove up and down arrows. */
        input[type="number"] {
            appearance: textfield;
            -moz-appearance: textfield;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            margin: 0;
            -webkit-appearance: none;
        }
    </style>
</head>
<body class="flex min-h-screen flex-col bg-page text-content">
    <header class="border-b border-white/10 bg-primary">
        <nav class="mx-auto flex max-w-7xl items-center justify-between px-4 py-2 sm:px-6">
            <a class="shrink-0" href="./" aria-label="Gå til forsiden">
                <img class="h-14 w-auto sm:h-16 md:h-20"
                     src="images/Logo%20-%20Bil%20kassen.png"
                     alt="Bil kassen">
            </a>

            <?php if ($userIsLoggedIn): ?>
                <!-- Desktop menu -->
                <div class="hidden items-center gap-5 md:flex">
                    <a class="font-semibold text-white/80 transition hover:text-white"
                       href="opret-annonce?seller=private">
                        Sælg bil
                    </a>
                    <a class="font-semibold text-white/80 transition hover:text-white"
                       href="profil">
                        Min profil
                    </a>
                    <a class="font-semibold text-white/80 transition hover:text-white"
                       href="saldo">
                        Min saldo
                    </a>
                    <a class="font-semibold text-white/80 transition hover:text-white"
                       href="min-virksomhed">
                        Min virksomhed
                    </a>

                    <form method="post" action="frontend/login.php">
                        <input type="hidden" name="action" value="logout">
                        <button class="rounded-lg bg-accent px-4 py-2 font-semibold text-white transition hover:bg-accent/80"
                                type="submit">
                            Log ud
                        </button>
                    </form>
                </div>

                <!-- Mobile menu -->
                <details class="relative md:hidden">
                    <summary class="flex cursor-pointer list-none items-center justify-center rounded-lg border border-white/20 p-2.5 text-white transition hover:bg-white/10"
                             aria-label="Åbn menu">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </summary>

                    <div class="absolute right-0 z-50 mt-3 w-64 overflow-hidden rounded-xl border border-primary/10 bg-white p-2 text-content shadow-xl">
                        <a class="block rounded-lg px-4 py-3 font-semibold transition hover:bg-primary/5 hover:text-accent"
                           href="opret-annonce?seller=private">Sælg bil</a>
                        <a class="block rounded-lg px-4 py-3 font-semibold transition hover:bg-primary/5 hover:text-accent"
                           href="profil">Min profil</a>
                        <a class="block rounded-lg px-4 py-3 font-semibold transition hover:bg-primary/5 hover:text-accent"
                           href="saldo">Min saldo</a>
                        <a class="block rounded-lg px-4 py-3 font-semibold transition hover:bg-primary/5 hover:text-accent"
                           href="min-virksomhed">Min virksomhed</a>

                        <form class="mt-1 border-t border-primary/10 pt-2" method="post" action="frontend/login.php">
                            <input type="hidden" name="action" value="logout">
                            <button class="w-full rounded-lg bg-accent px-4 py-3 text-left font-semibold text-white transition hover:bg-accent/80"
                                    type="submit">Log ud</button>
                        </form>
                    </div>
                </details>
            <?php else: ?>
                <a class="rounded-lg bg-accent px-4 py-2.5 font-semibold text-white transition hover:bg-accent/80"
                   href="login">
                    Log ind
                </a>
            <?php endif; ?>
        </nav>
    </header>

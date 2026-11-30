<?php

/** @var string $title */
/** @var string $content */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="flex min-h-screen flex-col bg-gray-100 text-gray-900">
    <header class="shrink-0">
        <?= $this->fetch('partials/nav.php') ?>
    </header>
    <main class="grow">
        <div class="mx-auto w-full max-w-5xl px-4 py-6">
            <?= $content ?>
        </div>
    </main>
    <footer class="shrink-0 border-t border-gray-200 bg-gray-200 py-4">
        <div class="mx-auto max-w-5xl px-4 text-center text-sm">
            <a
                class="text-blue-700 hover:underline"
                href="https://hexlet.io/pages/about"
                target="_blank"
                rel="noopener"
            >Hexlet</a>
        </div>
    </footer>
</body>
</html>

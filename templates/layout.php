<?php

/** @var string $title */
/** @var string $content */
/** @var \Slim\Flash\Messages|null $flash */

$flashMessages = $flash !== null ? $flash->getMessages() : [];

// Наборы классов уведомлений: тип flash-сообщения → цветовая схема.
$alertClasses = [
    'error' => 'border-red-300 bg-red-100 text-red-800',
    'success' => 'border-green-300 bg-green-100 text-green-800',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="stylesheet" href="/assets/css/main.css">
</head>
<body class="flex min-h-screen flex-col bg-gray-100 text-gray-900">
    <header class="shrink-0">
        <?= $this->fetch('partials/nav.php') ?>
    </header>
    <main class="grow">
        <div class="mx-auto w-full max-w-5xl px-4 py-6">
            <?php foreach ($flashMessages as $type => $messages) : ?>
                <?php $alertClass = $alertClasses[$type] ?? $alertClasses['success']; ?>
                <?php foreach ($messages as $message) : ?>
                    <div role="alert" class="mb-4 rounded-lg border px-4 py-3 <?= $alertClass ?>">
                        <?= htmlspecialchars((string) $message, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endforeach; ?>
            <?php endforeach; ?>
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

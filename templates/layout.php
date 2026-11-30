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
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
        crossorigin="anonymous"
    >
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="flex-shrink-0">
        <?= $this->fetch('partials/nav.php') ?>
    </header>
    <main class="flex-grow-1">
        <div class="container-lg mt-3">
            <?= $content ?>
        </div>
    </main>
    <footer class="footer mt-auto py-3 bg-light flex-shrink-0">
        <div class="container text-center">
            <a href="https://hexlet.io/pages/about" target="_blank" rel="noopener">Hexlet</a>
        </div>
    </footer>
    <script
        src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"
    ></script>
</body>
</html>

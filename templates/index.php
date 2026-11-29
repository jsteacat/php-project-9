<?php

/** @var string $title */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></title>
</head>
<body>
    <header>
        <a href="/"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></a>
    </header>
    <main>
        <h1><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Сайт анализирует указанные страницы на SEO-пригодность.</p>
    </main>
</body>
</html>

<?php

/** @var string $title */
/** @var list<string> $errors */
/** @var string $value */
$errors = $errors ?? [];
$value = $value ?? '';
?>
<div class="mx-auto max-w-3xl rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
        <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
    </h1>
    <p class="mt-3 text-lg text-gray-600">Бесплатно проверяйте сайты на SEO пригодность</p>
    <?php if ($errors) : ?>
        <?php foreach ($errors as $error) : ?>
            <p class="text-red-600" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p>
        <?php endforeach; ?>
    <?php endif; ?>
    <form action="/urls" method="post" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input
            type="text"
            name="url"
            value="<?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?>"
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-base
                focus:border-blue-500 focus:outline-none"
            placeholder="https://www.example.com"
            required
        >
        <input
            type="submit"
            value="Проверить"
            class="shrink-0 rounded-lg bg-blue-600 px-8 py-3 text-base font-semibold uppercase
                text-white hover:bg-blue-700"
        >
    </form>
</div>

<?php

/** @var string $title */
/** @var list<array{id:int, name:string, created_at:string, last_check_at:string|null, last_status_code:int|null}> $urls */
?>
<div class="mx-auto max-w-3xl rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
        <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
    </h1>
    <table data-test="urls" class="w-full border-collapse border border-gray-200 bg-white text-left text-sm">
        <thead>
            <tr>
                <th class="border border-gray-200 px-4 py-2">ID</th>
                <th class="border border-gray-200 px-4 py-2">Имя</th>
                <th class="border border-gray-200 px-4 py-2">Дата создания</th>
                <th class="border border-gray-200 px-4 py-2">Последняя проверка</th>
                <th class="border border-gray-200 px-4 py-2">Код ответа</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($urls as $url) : ?>
                <tr>
                    <td class="border border-gray-200 px-4 py-2"><?= (int) $url['id'] ?></td>
                    <td class="border border-gray-200 px-4 py-2">
                        <a
                            href="/urls/<?= (int) $url['id'] ?>"
                            class="text-blue-700 hover:underline"
                        >
                            <?= htmlspecialchars($url['name'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?= htmlspecialchars($url['created_at'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?php if ($url['last_check_at'] !== null) : ?>
                            <?= htmlspecialchars($url['last_check_at'], ENT_QUOTES, 'UTF-8') ?>
                        <?php endif; ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?php if ($url['last_status_code'] !== null) : ?>
                            <?= (int) $url['last_status_code'] ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
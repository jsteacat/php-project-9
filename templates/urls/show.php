<?php

/** @var string $title */
/** @var array{id:int, name:string, created_at:string} $url */
?>
<div class="mx-auto max-w-3xl rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
    <h1 class="text-4xl font-bold tracking-tight sm:text-5xl">
        <?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?>
    </h1>
    <table data-test="url" class="w-full border-collapse border border-gray-200 bg-white text-left text-sm">
        <tbody>
            <?php $rows = [
                ['ID', (int) $url['id']],
                ['Имя', htmlspecialchars($url['name'], ENT_QUOTES, 'UTF-8')],
                ['Дата создания', htmlspecialchars($url['created_at'], ENT_QUOTES, 'UTF-8')],
            ]; ?>

            <?php foreach ($rows as $index => $row) : ?>
                <tr class="<?= $index % 2 === 1 ? 'bg-gray-100' : '' ?>">
                    <th class="border border-gray-200 px-4 py-2" scope="row">
                        <?= htmlspecialchars($row[0], ENT_QUOTES, 'UTF-8') ?>
                    </th>
                    <td class="border border-gray-200 px-4 py-2"><?= $row[1] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
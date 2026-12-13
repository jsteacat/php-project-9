<?php

/** @var string $title */
/** @var array{id:int, name:string, created_at:string} $url */
/** @var list<array{id:int, status_code:int|null, h1:?string, title:?string, description:?string, created_at:string}> $checks */

$shorten = static function (?string $value): string {
    if ($value === null || $value === '') {
        return '';
    }

    if (mb_strlen($value) <= 200) {
        return $value;
    }

    return mb_substr($value, 0, 200) . '...';
};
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
    <form method="post" action="/urls/<?= (int) $url['id'] ?>/checks" class="mt-6">
        <input
            type="submit"
            value="Запустить проверку"
            class="rounded-lg bg-blue-600 px-8 py-3 text-base font-semibold text-white hover:bg-blue-700"
        >
    </form>
    <h2 class="mt-8 text-2xl font-bold">Проверки</h2>
    <table data-test="checks" class="mt-4 w-full border-collapse border border-gray-200 bg-white text-left text-sm">
        <thead>
            <tr>
                <th class="border border-gray-200 px-4 py-2">ID</th>
                <th class="border border-gray-200 px-4 py-2">Код ответа</th>
                <th class="border border-gray-200 px-4 py-2">h1</th>
                <th class="border border-gray-200 px-4 py-2">title</th>
                <th class="border border-gray-200 px-4 py-2">description</th>
                <th class="border border-gray-200 px-4 py-2">Дата создания</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($checks as $check) : ?>
                <tr>
                    <td class="border border-gray-200 px-4 py-2"><?= (int) $check['id'] ?></td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?php if ($check['status_code'] !== null) : ?>
                            <?= (int) $check['status_code'] ?>
                        <?php endif; ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?= htmlspecialchars($shorten($check['h1']), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?= htmlspecialchars($shorten($check['title']), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?= htmlspecialchars($shorten($check['description']), ENT_QUOTES, 'UTF-8') ?>
                    </td>
                    <td class="border border-gray-200 px-4 py-2">
                        <?= htmlspecialchars($check['created_at'], ENT_QUOTES, 'UTF-8') ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
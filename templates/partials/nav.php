<?php

/** @var PhpRenderer $this */

use Slim\Views\PhpRenderer;

?>
<nav class="bg-gray-800 text-white shadow">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-x-8 gap-y-2 px-4 py-3">
        <a class="text-lg font-semibold" href="/">Анализатор страниц</a>
        <ul class="flex flex-wrap items-center gap-2 text-sm">
            <li>
                <a class="rounded px-2 py-1 hover:bg-gray-700" href="/">Главная</a>
            </li>
            <li>
                <a class="rounded px-2 py-1 hover:bg-gray-700" href="/urls">Сайты</a>
            </li>
        </ul>
    </div>
</nav>

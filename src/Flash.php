<?php

declare(strict_types=1);

namespace App;

final class Flash
{
    public const string ERROR = 'error';
    public const string SUCCESS = 'success';

    public const string URL_ADDED = 'Страница успешно добавлена';
    public const string URL_EXISTS = 'Страница уже существует';
    public const string CHECK_SUCCESS = 'Страница успешно проверена';
    public const string CHECK_FAILED = 'Произошла ошибка при проверке, не удалось подключиться';
}

<?php

/** @var string $title */
?>
<div class="row">
    <div class="col-12 col-md-10 col-lg-8 mx-auto border rounded-3 bg-light p-5">
        <h1 class="display-3"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="lead">Бесплатно проверяйте сайты на SEO пригодность</p>
        <form action="/urls" method="post" class="d-flex flex-wrap flex-sm-nowrap">
            <input
                type="text"
                name="url[name]"
                value=""
                class="form-control form-control-lg"
                placeholder="https://www.example.com"
                required
            >
            <button type="submit" class="btn btn-primary btn-lg px-5 text-uppercase mx-sm-3 mt-1 mt-sm-0 flex-grow-1">
                Проверить
            </button>
        </form>
    </div>
</div>

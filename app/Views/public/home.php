<?php
/** @var array $services */
/** @var array $mechanics */
/** @var array $testimonials */
/** @var array $gallery */
/** @var array $slots */
/** @var array $stats */
foreach (['hero', 'sobre', 'servicos', 'motos', 'equipe', 'depoimentos', 'agendamento', 'contato'] as $partial) {
    require ROOT_PATH . '/app/Views/public/partials/' . $partial . '.php';
}

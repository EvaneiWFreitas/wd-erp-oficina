<?php
/** @var string $section */
$map = [
    'sobre' => ['sobre'],
    'servicos' => ['servicos', 'motos', 'agendamento'],
    'motos' => ['motos', 'veiculos'],
    'carros' => ['carros', 'veiculos'],
    'estrutura' => ['equipe', 'depoimentos'],
    'contato' => ['contato', 'agendamento'],
    'agendamento' => ['agendamento', 'contato'],
];
$partials = $map[$section] ?? [$section];
?>
<?php foreach ($partials as $p): ?>
  <?php require ROOT_PATH . '/app/Views/public/partials/' . $p . '.php'; ?>
<?php endforeach; ?>

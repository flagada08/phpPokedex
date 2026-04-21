<?php
$pokemon = $data['pokemon'];
$types = $data['types'];
?>

<h1>#<?= $pokemon->getNumero() ?> <?= $pokemon->getNom() ?></h1>

<ul>
  <?php foreach ($types as $type) : ?>
    <li style="color:#<?= $type->getColor() ?>">
      <?= $type->getName() ?>
    </li>
  <?php endforeach; ?>
</ul>
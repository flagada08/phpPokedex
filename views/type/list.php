<h1>Pokémons du type <?= $typeId ?></h1>

<div class="row justify-content-center">
  <?php foreach ($pokemons as $pokemon) : ?>

    <div class="card" style="width: 18rem;">
      <a href="<?= $router->url('pokemon.show', ['id' => $pokemon->getId()]) ?>">

        <img src="<?= $baseUri ?>/img/<?= $pokemon->getNumero() ?>.png"
          class="card-img-top"
          alt="<?= $pokemon->getNom() ?>">

        <h5 class="card-title">
          #<?= $pokemon->getNumero() ?> <?= $pokemon->getNom() ?>
        </h5>

      </a>
    </div>

  <?php endforeach; ?>
</div>
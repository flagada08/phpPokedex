<div class="row justify-content-center">
  <?php foreach ($pokemons as $pokemon) : ?>
    
    <?php
      $pokemonURL = $router->url('/pokemon/{id}', [
        'id' => $pokemon->getId()
      ]);
    ?>

    <div class="card" style="width: 18rem;">
      <a href="<?= $pokemonURL ?>">
        <img src="<?= $baseUri ?>/img/<?= $pokemon->getNumero() ?>.png"
             class="card-img-top"
             alt="<?= $pokemon->getNom() ?>"
             style="padding: 10px;">

        <h5 class="card-title">
          #<?= $pokemon->getNumero() ?> <?= $pokemon->getNom() ?>
        </h5>
      </a>
    </div>

  <?php endforeach; ?>
</div>
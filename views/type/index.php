<h5 class="types-title">Cliquer sur un type pour voir tous les Pokemons de ce type</h5>

<div class="types d-flex flex-wrap justify-content-around">
  <?php foreach ($types as $type) :
    $typeURL = $router->url('type.show', [
      'id' => $type->getId()
    ]);
  ?>
    <div>
      <h2 class="badge badge-types" style="background: #<?= $type->getColor() ?>">
        <a class="btn btn-types" href="<?= $typeURL ?>"><?= $type->getName() ?></a>
      </h2>
    </div>
  <?php endforeach ?>
</div>

<a href="<?= $router->url('home'); ?>" class="retour">Revenir à la liste</a>
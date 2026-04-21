<h1 class="detail-title">Détails de <?= $pokemon->getNom(); ?></h1>

<div class="row justify-content-center align-items-center">

  <div class="picture-card">
    <img src="<?= $baseUri ?>/img/<?= $pokemon->getNumero() ?>.png" class="card-img" alt="<?= $pokemon->getNumero() ?>" style="padding: 10px;">
  </div>

  <div class="card-stats col-md-6">

    <h5 class="card-title">#<?= $pokemon->getNumero() ?> <?= $pokemon->getNom() ?></h5>

    <div id="types">
      <?php foreach ($types as $type) :
        $typeURL = $router->url('type.show', [
          'id' => $type->getId()
        ]);
      ?>
        <span class="badge badge-detail" style="background: #<?= $type->getColor() ?>;">
          <a class="text-decoration-none text-white" href="<?= $typeURL ?>"><?= $type->getName() ?></a>
        </span>
      <?php endforeach; ?>
    </div>

    <h5 class="card-title">Stats</h5>

    <div class="stats d-flex justify-content-between">
      <div class="stats-text">
        <p>PV</p>
        <p>Attaque</p>
        <p>Défense</p>
        <p>Attaque Spé</p>
        <p>Défense Spé</p>
        <p>Vitesse</p>
      </div>

      <div class="values-text">
        <p><?= $pokemon->getPv() ?></p>
        <p><?= $pokemon->getAttaque() ?></p>
        <p><?= $pokemon->getDefense() ?></p>
        <p><?= $pokemon->getAttaque_Spe() ?></p>
        <p><?= $pokemon->getDefense_Spe() ?></p>
        <p><?= $pokemon->getVitesse() ?></p>
      </div>

      <div class="stats-progress-bar">
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getPv() * 100 / 255 ?>%;"></div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getAttaque() * 100 / 255 ?>%;"></div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getDefense() * 100 / 255 ?>%;"></div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getAttaque_Spe() * 100 / 255 ?>%;"></div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getDefense_Spe() * 100 / 255 ?>%;"></div>
        </div>
        <div class="progress">
          <div class="progress-bar" style="width: <?= $pokemon->getVitesse() * 100 / 255 ?>%;"></div>
        </div>
      </div>
    </div>

  </div>

</div>

<a href="<?= $router->url('home') ?>" class="retour">Revenir à la liste</a>
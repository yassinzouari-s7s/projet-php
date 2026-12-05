<div class="card card-body mx-auto auth-card">
  <h1 class="h4">Connexion</h1>
  <form method="post" action="<?= url('login') ?>">
    <?= csrf_field() ?>
    <input class="form-control mb-2" type="email" name="email" placeholder="E-mail" required>
    <input class="form-control mb-3" type="password" name="password" placeholder="Mot de passe" required>
    <button class="btn btn-brand w-100">Se connecter</button>
  </form>
</div>

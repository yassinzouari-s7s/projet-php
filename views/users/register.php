<div class="card card-body mx-auto auth-card">
  <h1 class="h4">Inscription</h1>
  <form method="post" action="<?= url('register') ?>">
    <?= csrf_field() ?>
    <input class="form-control mb-2" name="name" placeholder="Nom complet" maxlength="100" required>
    <input class="form-control" type="email" name="email" id="register-email" placeholder="E-mail" required>
    <div id="email-feedback" class="form-text mb-2"></div>
    <input class="form-control mb-3" type="password" name="password" placeholder="Mot de passe (8 caractères min.)" minlength="8" required>
    <button class="btn btn-brand w-100">Créer mon compte</button>
  </form>
</div>

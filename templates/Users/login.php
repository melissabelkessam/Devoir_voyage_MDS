<h2>Connexion</h2>
<?= $this->Form->create() ?>
    <?= $this->Form->control('name', ['label' => 'Nom d’utilisateur']) ?>
    <?= $this->Form->control('password', ['label' => 'Mot de passe', 'type' => 'password']) ?>
    <?= $this->Form->button('Se connecter') ?>
<?= $this->Form->end() ?>

<p>Pas encore inscrit ? <?= $this->Html->link('Créer un compte', ['action' => 'register']) ?></p>

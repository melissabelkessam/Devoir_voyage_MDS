<h2>Créer un compte</h2>

<?= $this->Flash->render() ?>

<?= $this->Form->create($user) ?>
    <?= $this->Form->control('name', ['label' => 'Nom d’utilisateur']) ?>
    <?= $this->Form->control('password', ['label' => 'Mot de passe', 'type' => 'password']) ?>
    <?= $this->Form->button('S\'inscrire') ?>
<?= $this->Form->end() ?>

<p>Déjà inscrit ? <?= $this->Html->link('Se connecter', ['action' => 'login']) ?></p>

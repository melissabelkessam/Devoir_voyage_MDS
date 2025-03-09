<h2>Mes voyages planifiés</h2>

<?= $this->Flash->render() ?>

<table>
    <thead>
        <tr>
            <th>Titre</th>
            <th>Date de création</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($trips as $trip): ?>
            <tr>
                <td><?= h($trip->title) ?></td>
                <td><?= h($trip->created) ?></td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<p><?= $this->Html->link('Planifier un nouveau voyage', ['action' => 'add']) ?></p>

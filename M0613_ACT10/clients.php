<?php

session_start();

require_once 'config.php';
require_once 'funcions.php';
require_once 'Client.php';

if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}

$clients = llegeixClients();

$titolPagina = 'Clients registrats';

require 'header.php';

?>

<h2>Clients registrats</h2>

<?php if (count($clients) === 0): ?>

    <p>No hi ha cap client registrat.</p>

    <p>
        <a href="<?= PAG_FORMULARI ?>">Anar al formulari</a>
    </p>

    <?php else: ?>

<p>Hi ha <?= count($clients) ?> clients registrats.</p>

<table>
    <tr>
        <th>Inicials</th>
        <th>Nom complet</th>
        <th>Correu</th>
        <th>Poblacio</th>
    </tr>
    <?php foreach ($clients as $client): ?>
        <tr>
            <td><?= htmlspecialchars($client->inicials()) ?></td>
            <td><?= htmlspecialchars($client->nomComplet()) ?></td>
            <td><?= htmlspecialchars($client->getCorreu()) ?></td>
            <td><?= htmlspecialchars($client->getPoblacio()) ?></td>
        </tr>
    <?php endforeach; ?>
</table>

<?php endif; ?>

<?php require 'footer.php'; ?>
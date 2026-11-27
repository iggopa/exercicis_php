<?php

session_start();

require_once 'config.php';
require_once 'funcions.php';

if (!isset($_SESSION['usuari'])) {
  header('Location: login.php');
  exit;
}

$titolPagina = 'La teva area privada';
require 'header.php';

?>

  <h2>Hola, <?= htmlspecialchars($_SESSION['nom']) ?></h2>

  <p>Has entrat a les <strong><?= $_SESSION['entrada'] ?></strong>.</p>

  <a class="tornar" href="sotrir.php">Tancar la sessió</a>

  <table>
    <?php foreach ($_SESSION as $clau => $valor): ?>
      <tr>
        <th><?= htmlspecialchars($clau) ?></th>
        <td><?= htmlspecialchars($valor) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>

<?php

require 'footer.php';
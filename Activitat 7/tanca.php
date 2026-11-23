<?php

session_start();

$_SESSION = [];
session_destroy();

echo 'Sessió tancada. <a href="sessio.php">Torna al contador</a>';

?>
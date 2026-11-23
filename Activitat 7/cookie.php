<?php

setCookie('ultimaVisita', date('H:i:s'), time() + 3600);

// Si existeix la última visita
if (isset($_COOKIE['ultimaVisita'])) {
  echo 'Hi eres a les ' . $_COOKIE['ultimaVisita'];
} else {
  echo 'Encara no hi ha cap cookie';
}

?>
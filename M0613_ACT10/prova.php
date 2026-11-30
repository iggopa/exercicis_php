<?php

require_once 'Client.php';

echo '<pre>';

$aina = new Client('Aina', 'Puig Serra', 'aina@example.cat');
var_dump($aina);

echo '</pre>';

$marc = new Client('Marc', 'Soler', 'marc@example.cat');
var_dump($marc);

// echo $aina->nom;

echo $aina->getNom() . ' / ' . $aina->getCorreu();

echo $aina->nomComplet();
echo $aina->inicials();
var_dump($marc->teTelefon());

print_r($aina->toArray());

$fila = ['nom' => 'Laia', 'cognoms' => 'Vidal', 'correu' => 'laia@example.cat'];

$laia = Client::desDeArray($fila);
echo $laia->nomComplet() . ' (' . $laia->inicials() . ')';
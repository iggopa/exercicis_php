<?php
/**
 * Configuració general del projecte.
 * Aquest fitxer NO escriu res a la pantalla.
 */

// Dades de la botiga
const BOTIGA_NOM = 'BotigaMolona';
const BOTIGA_LEMA = 'La teva botiga molona';
const BOTIGA_CORREU = 'info@botigamolona.cat';

// Regles de validació
const MIN_USUARI = 4;
const MIN_CLAU = 6;

// Rutes
const FULL_ESTILS = 'estils.css';
const PAG_FORMULARI = 'registre.php';

const USUARIS = [
  'aina' => [
    'nom' => 'Aina Puig',
    'hash' => '$2y$10$SVgbUUp71g0gsRWAmmdtSeygzrDh9O83/20NisIVyUHxg.PSvjEsi'
  ],
  'marc' => [
    'nom' => 'Marc Soler',
    'hash' => '$2y$10$iaH0G7VzAtXBrVeAh3Qi3OJOnt6fJPVZVJAil3GRabDwKl0VxWf02'
  ]
];

/**
 * Usuarios
 * 
 * Nombre: Ignacio González
 * Contraseña: nacho2006
 * 
 * Nombre: Emma Montero
 * Contraseña: emma2008
 */

const CARPETA_DADES = 'dades';
const FITXER_CSV = 'dades/clients.csv';
const FITXER_JSON = 'dades/clients.json';

/* Quin format es fa servir per desar: 'csv' o 'json' */
const FORMAT_DADES = 'json';

?>
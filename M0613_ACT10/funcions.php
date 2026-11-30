<?php

/**
 * Recull un camp del formulari ja net d'espais.
 *
 * @param string $camp Nom del camp a l'atribut name del formulari
 * @param string $defecte Valor si el camp no ha arribat
 * @return string Valor net
 */
function camp(string $camp, string $defecte = ''): string
{
    return trim($_POST[$camp] ?? $defecte);
}

/**
 * Converteix la clau de l'array en una etiqueta llegible.
 *
 * @param string $clau Clau de l'array
 * @return string Text llegible
 */
function etiqueta(string $clau): string
{
    $noms = [
        'nom' => 'Nom',
        'cognoms' => 'Cognoms',
        'naixement' => 'Data de naixement',
        'telefon' => 'Telèfon',
        'correu' => 'Correu electrònic',
        'correu2' => 'Confirmació correu electrònic',
        'user' => 'Nom d\'usuari',
        'carrer' => 'Carrer i número',
        'poblacio' => 'Població',
        'codiPostal' => 'Codi postal',
        'tipus' => 'Tipus de client',
        'origen' => 'Com ens has conegut',
        'butlleti' => 'Butlletí',
        'condicions' => 'Condicions'
    ];

    return $noms[$clau] ?? ucfirst($clau);
}

/**
 * Comprova un usuari i una contrasenya contra la llista d'usuaris
 * 
 * @param string $usuari Nom d'usuari escrit al formulari
 * @param string $clau   Contrasenya escrita al formulari
 * @return array|null    Dades de l'usuari o null si no són correctes
 */

function comprovaCredencials(string $usuari, string $clau): ?array {
    if (!isset(USUARIS[$usuari])) return null;

    if (!password_verify($clau, USUARIS[$usuari]['hash'])) return null;

    return USUARIS[$usuari];
}

/**
 * Afegeix un client al CSV.
 * 
 * @param array $client Array associatiu amb les dades del client
 * @return bool true si s'ha pogut desar
 */

function desaClientCsv(array $client): bool {
    if (!is_dir(CARPETA_DADES)) mkdir(CARPETA_DADES, 0777, true);

    $esNou = !file_exists(FITXER_CSV);

    $fitxer = fopen(FITXER_CSV, 'a');
    if ($fitxer === false) return false;

    // La fila de capçaleres només la primera vegada
    if ($esNou) fputcsv($fitxer, array_keys($client));

    fputcsv($fitxer, array_values($client));
    fclose($fitxer);

    return true;
}

function llegeixClientsCsv(): array {
    if (!file_exists(FITXER_CSV)) return [];

    $fitxer = fopen(FITXER_CSV, 'r');

    $capcaleres = fgetcsv($fitxer); // la primera linia

    $clients = [];
    while (($fila = fgetcsv($fitxer)) !== false) $clients[] = array_combine($capcaleres, $fila);

    fclose($fitxer);

    return $clients;
}

function llegeixClientsJson(): array {
    if (!file_exists(FITXER_JSON)) return [];

    $text = file_get_contents(FITXER_JSON);

    // El true fa que torni arrays associatius i no objectes
    $clients = json_decode($text, true);

    // Si el fitxer està malmes, json_encode torna null
    if (!is_array($clients)) return [];

    return $clients;
}

function desaClientJson(array $client): bool {
    if (!is_dir(CARPETA_DADES)) mkdir(CARPETA_DADES, 0777, true);

    // 1. llegir-ho tot
    $clients = llegeixClientsJson();

    // 2. afegir-hi el nou
    $clients[] = $client;

    // 3. reescriure-ho tot
    $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents(FITXER_JSON, $text) !== false;
}

function desaClient(Client $client): bool {
    // L'objecte es converteix en un array just abans d'anar al fitxer
    $dades = $client->toArray();

    if (FORMAT_DADES === 'json') return desaClientJson($dades);
    return desaClientCsv($dades);
}

/**
 * @return Client[] Llista d'objectes Client
 */
function llegeixClients(): array {
    if (FORMAT_DADES === 'json') $files = llegeixClientsJson();
    else $files = llegeixClientsCsv();

    $clients = [];
    foreach ($files as $fila) $clients[] = Client::desDeArray($fila);

    return $clients;
}

?>
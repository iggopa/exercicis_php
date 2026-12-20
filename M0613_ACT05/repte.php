<?php
declare(strict_types=1);

$productes = [
    ['nom' => 'Teclat mecanic RGB', 'categoria' => 'teclats',
     'preu' => 79.90, 'estoc' => 4],
    ['nom' => 'Ratoli vertical', 'categoria' => 'ratolins',
     'preu' => 29.95, 'estoc' => 7],
    ['nom' => 'Monitor 27" QHD', 'categoria' => 'monitors',
     'preu' => 289.00, 'estoc' => 0],
    ['nom' => 'Auriculars ANC', 'categoria' => 'audio',
     'preu' => 129.00, 'estoc' => 2],
    ['nom' => 'Hub USB-C 7 en 1', 'categoria' => 'accessoris',
     'preu' => 34.90, 'estoc' => 20],
    ['nom' => 'Suport per a portatil', 'categoria' => 'accessoris',
     'preu' => 24.50, 'estoc' => 0],
];

/**
 * Calcula el preu amb IVA. El tipus d'IVA és opcional.
 *
 * @param float $base Preu sense IVA
 * @param float $iva  Tipus d'IVA en format decimal (per defecte 0.21)
 * @return float Preu amb IVA, arrodonit a dos decimals
 */
function preuAmbIva(float $base, float $iva = 0.21): float
{
    return round($base * (1 + $iva), 2);
}

/**
 * Formata un preu a l'estil català: 1.234,50 EUR.
 *
 * @param float $preu Preu a formatar
 * @return string Preu formatat amb la paraula EUR
 */
function formatPreu(float $preu): string
{
    return number_format($preu, 2, ',', '.') . ' EUR';
}

/**
 * Indica l'estat de l'estoc d'un producte.
 *
 * @param int $estoc Unitats disponibles
 * @return string 'Esgotat', 'Últimes unitats' (3 o menys) o 'Disponible'
 */
function estatEstoc(int $estoc): string
{
    if ($estoc === 0) {
        return 'Esgotat';
    }
    if ($estoc <= 3) {
        return 'Últimes unitats';
    }
    return 'Disponible';
}

/**
 * Retorna els productes d'una categoria. Amb 'totes', el catàleg sencer.
 *
 * @param array  $productes Catàleg de productes
 * @param string $categoria Categoria a filtrar, o 'totes'
 * @return array Productes de la categoria indicada
 */
function filtraCategoria(array $productes, string $categoria = 'totes'): array
{
    if ($categoria === 'totes') {
        return $productes;
    }

    $res = [];
    foreach ($productes as $item) {
        if ($item['categoria'] === $categoria) {
            $res[] = $item;
        }
    }
    return $res;
}

/**
 * Calcula el valor de l'estoc (suma de preu per unitats).
 * Funció auxiliar per no repetir el càlcul a resumCataleg().
 *
 * @param array $productes Catàleg de productes
 * @return float Valor de l'estoc, amb dos decimals
 */
function valorEstoc(array $productes): float
{
    $total = 0.0;
    foreach ($productes as $item) {
        $total += $item['preu'] * $item['estoc'];
    }
    return round($total, 2);
}

/**
 * Retorna només els productes amb estoc.
 * Funció auxiliar per no repetir el filtre a resumCataleg().
 *
 * @param array $productes Catàleg de productes
 * @return array Productes amb estoc major que zero
 */
function nomesDisponibles(array $productes): array
{
    $res = [];
    foreach ($productes as $item) {
        if ($item['estoc'] > 0) {
            $res[] = $item;
        }
    }
    return $res;
}

/**
 * Genera el resum del catàleg.
 *
 * @param array $productes Catàleg de productes
 * @return array Array associatiu amb total, disponibles, esgotats i valor_estoc
 */
function resumCataleg(array $productes): array
{
    $total = count($productes);
    $disponibles = count(nomesDisponibles($productes));

    return [
        'total'       => $total,
        'disponibles' => $disponibles,
        'esgotats'    => $total - $disponibles,
        'valor_estoc' => valorEstoc($productes),
    ];
}

/**
 * Escriu l'HTML de la targeta d'un producte.
 *
 * @param array $producte Producte amb nom, categoria, preu i estoc
 * @return void Només escriu per pantalla
 */
function pintaTargeta(array $producte): void
{
    $estat = estatEstoc($producte['estoc']);
    $classeEstat = 'estat-' . strtolower(str_replace(' ', '-', str_replace('Ú', 'u', $estat)));

    echo '<div class="targeta">';
    echo '<p class="categoria">' . htmlspecialchars($producte['categoria']) . '</p>';
    echo '<h3>' . htmlspecialchars($producte['nom']) . '</h3>';
    echo '<p class="preu">' . formatPreu(preuAmbIva($producte['preu'])) . '</p>';
    echo '<p><span class="estat ' . $classeEstat . '">' . $estat . '</span> · '
        . $producte['estoc'] . ' unitats</p>';
    echo '</div>';
}

/**
 * Escriu la graella sencera cridant pintaTargeta() per a cada producte.
 * Si no hi ha productes, mostra un missatge.
 *
 * @param array $productes Productes a mostrar
 * @return void Només escriu per pantalla
 */
function pintaGraella(array $productes): void
{
    if (count($productes) === 0) {
        echo '<p class="buit">No hi ha cap producte en aquesta categoria.</p>';
        return;
    }

    echo '<div class="graella">';
    foreach ($productes as $producte) {
        pintaTargeta($producte);
    }
    echo '</div>';
}

$resum = resumCataleg($productes);
$etiquetes = [
    'total'       => 'Productes al catàleg',
    'disponibles' => 'Productes disponibles',
    'esgotats'    => 'Productes esgotats',
    'valor_estoc' => 'Valor de l\'estoc',
];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BitBazar · El catàleg</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <header>
        <h1>BitBazar</h1>
        <p>El catàleg de material informàtic</p>
    </header>

    <main>
        <section>
            <h2>Resum del catàleg</h2>
            <dl class="resum">
                <?php foreach ($resum as $clau => $valor): ?>
                    <dt><?= $etiquetes[$clau] ?></dt>
                    <dd><?= $clau === 'valor_estoc' ? formatPreu($valor) : $valor ?></dd>
                <?php endforeach; ?>
            </dl>
        </section>

        <section>
            <h2>Tots els productes</h2>
            <?php pintaGraella(filtraCategoria($productes, 'totes')); ?>
        </section>

        <section>
            <h2>Només accessoris</h2>
            <?php pintaGraella(filtraCategoria($productes, 'accessoris')); ?>
        </section>

        <section>
            <h2>Categoria que no existeix (impressores)</h2>
            <?php pintaGraella(filtraCategoria($productes, 'impressores')); ?>
        </section>
    </main>

    <footer>BitBazar &copy; <?= date('Y') ?></footer>
</body>
</html>
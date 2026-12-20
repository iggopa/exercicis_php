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
 * Calcula el valor total de l'estoc (suma de preu per unitats).
 *
 * @param array $productes Catàleg de productes
 * @return float Valor total de l'estoc, amb dos decimals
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
 * Compta quants productes tenen l'estoc a zero.
 *
 * @param array $productes Catàleg de productes
 * @return int Nombre de productes esgotats
 */
function quantsEsgotats(array $productes): int
{
    $esgotats = 0;
    foreach ($productes as $item) {
        if ($item['estoc'] === 0) {
            $esgotats++;
        }
    }
    return $esgotats;
}

/**
 * Calcula el preu mitjà del catàleg.
 *
 * @param array $productes Catàleg de productes
 * @return float Preu mitjà amb dos decimals (0 si l'array és buit)
 */
function preuMitja(array $productes): float
{
    if (count($productes) === 0) {
        return 0.0; // evita dividir entre zero
    }

    $suma = 0.0;
    foreach ($productes as $item) {
        $suma += $item['preu'];
    }
    return round($suma / count($productes), 2);
}

/**
 * Retorna només els productes que tenen estoc.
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
 * Retorna el producte sencer amb el preu més alt.
 *
 * @param array $productes Catàleg de productes
 * @return array Producte més car (array buit si no n'hi ha cap)
 */
function elMesCar(array $productes): array
{
    $mesCar = [];
    foreach ($productes as $item) {
        if ($mesCar === [] || $item['preu'] > $mesCar['preu']) {
            $mesCar = $item;
        }
    }
    return $mesCar;
}

/**
 * Genera un resum del catàleg.
 *
 * @param array $productes Catàleg de productes
 * @return array Array associatiu amb les claus total, disponibles i mes_car
 */
function resumCataleg(array $productes): array
{
    return [
        'total'       => count($productes),
        'disponibles' => count(nomesDisponibles($productes)),
        'mes_car'     => elMesCar($productes),
    ];
}

/**
 * Formata un número amb dos decimals a l'estil català.
 *
 * @param float $valor Valor a formatar
 * @return string Valor formatat
 */
function format2(float $valor): string
{
    return number_format($valor, 2, ',', '.');
}

$resum = resumCataleg($productes);
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 7 · Funcions que treballen amb arrays</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 7 · Funcions que treballen amb arrays</h1>

        <section>
            <h2>Exercici 1 · Funcions que tornen un valor</h2>
            <p class="resultat">Valor de l'estoc: <?= format2(valorEstoc($productes)) ?> EUR</p>
            <p class="resultat">Productes esgotats: <?= quantsEsgotats($productes) ?></p>
            <p class="resultat">Preu mitjà: <?= format2(preuMitja($productes)) ?> EUR</p>
            <p class="resultat">Preu mitjà d'un array buit (<code>[]</code>): <?= format2(preuMitja([])) ?> EUR</p>
        </section>

        <section>
            <h2>Exercici 2 · Funcions que tornen un array</h2>

            <h3>nomesDisponibles()</h3>
            <ul>
                <?php foreach (nomesDisponibles($productes) as $item): ?>
                    <li><?= htmlspecialchars($item['nom']) ?> (<?= $item['estoc'] ?> unitats)</li>
                <?php endforeach; ?>
            </ul>

            <h3>elMesCar()</h3>
            <?php $car = elMesCar($productes); ?>
            <p class="resultat"><?= htmlspecialchars($car['nom']) ?> · <?= format2($car['preu']) ?> EUR</p>

            <h3>resumCataleg()</h3>
            <dl class="resum">
                <?php foreach ($resum as $clau => $valor): ?>
                    <dt><?= htmlspecialchars(str_replace('_', ' ', $clau)) ?></dt>
                    <dd>
                        <?= is_array($valor)
                            ? htmlspecialchars($valor['nom']) . ' (' . format2($valor['preu']) . ' EUR)'
                            : $valor ?>
                    </dd>
                <?php endforeach; ?>
            </dl>
        </section>
    </main>
</body>
</html>
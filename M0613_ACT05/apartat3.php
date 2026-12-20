<?php
declare(strict_types=1);

/**
 * Escriu per pantalla el preu amb IVA (21 %). Amb echo, el valor ja
 * s'ha escrit i qui crida la funció no en pot fer res més.
 *
 * @param float $base Preu sense IVA
 * @return void No torna cap valor, només escriu
 */
function preuAmbIvaEcho(float $base): void
{
    echo $base * 1.21;
}

/**
 * Calcula el preu amb IVA (21 %) i el torna a qui la crida.
 *
 * @param float $base Preu sense IVA
 * @return float Preu amb IVA
 */
function preuAmbIva(float $base): float
{
    return $base * 1.21;
}

/**
 * Formata un preu amb dos decimals i la paraula EUR.
 *
 * @param float $preu Preu a formatar
 * @return string Preu formatat, per exemple "1.234,50 EUR"
 */
function formatPreu(float $preu): string
{
    return number_format($preu, 2, ',', '.') . ' EUR';
}

$preus = [79.90, 29.95, 129.00];
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 3 · return no és echo</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 3 · return no és echo</h1>

        <section>
            <h2>Exercici 1 · Les tres funcions</h2>
            <p class="resultat">Amb echo: <?php preuAmbIvaEcho(100.0); ?></p>
            <p class="resultat">Amb return: <?= preuAmbIva(100.0) ?></p>
            <p class="resultat">Amb return i format: <?= formatPreu(preuAmbIva(100.0)) ?></p>
        </section>

        <section>
            <h2>Exercici 2 · Treballar amb el valor tornat</h2>
            <?php
            $total = 0.0;
            foreach ($preus as $preu) {
                $total += preuAmbIva($preu);
            }
            ?>
            <p class="resultat">Total amb IVA: <?= formatPreu($total) ?></p>
            <p class="resultat">Preu més car amb IVA: <?= formatPreu(max(array_map(fn(float $p): float => preuAmbIva($p), $preus))) ?></p>

            <?php
            /*
             * EXPLICACIÓ: amb preuAmbIvaEcho() no es pot fer el mateix. Aquesta funció
             * torna void (és a dir, null): el valor ja ha anat directe a la pantalla i
             * no queda disponible a dins del programa. Per tant:
             *   - $total += preuAmbIvaEcho($preu); sumaria null (0) en lloc del preu,
             *     i a més escriuria el número per pantalla en un lloc inesperat.
             *   - formatPreu(preuAmbIvaEcho($preu)) donaria un TypeError, perquè
             *     formatPreu() espera un float i rep null.
             *   - max() no pot comparar valors que mai han arribat a existir.
             * Amb echo el resultat només es pot mirar; amb return es pot usar.
             */
            ?>
        </section>
    </main>
</body>
</html>
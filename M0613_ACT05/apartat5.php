<?php
declare(strict_types=1);

/**
 * Calcula l'àrea d'un rectangle.
 *
 * @param float $base   Base del rectangle
 * @param float $altura Altura del rectangle
 * @return float Àrea del rectangle
 */
function area(float $base, float $altura): float
{
    return $base * $altura;
}

/**
 * Indica si un producte està esgotat.
 *
 * @param int $unitats Unitats en estoc
 * @return bool true si no en queden unitats
 */
function esgotat(int $unitats): bool
{
    return $unitats === 0;
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 5 · Els tipus i strict_types</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 5 · Els tipus i strict_types</h1>

        <section>
            <h2>area() amb decimals i amb enters</h2>
            <p class="resultat">area(3.0, 4.0) = <?= area(3.0, 4.0) ?></p>
            <p class="resultat">area(3, 4) = <?= area(3, 4) ?> (un int on s'espera un float és vàlid)</p>
        </section>

        <section>
            <h2>area('3', 4.0) amb strict_types activat</h2>
            <?php
            try {
                echo '<p class="resultat">' . area('3', 4.0) . '</p>';
            } catch (TypeError $e) {
                echo '<p class="error">Error de tipus: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            /*
             * ERROR EXACTE que dona (el camí i la línia canvien segons el teu equip):
             *
             *   area(): Argument #1 ($base) must be of type float, string given,
             *   called in .../apartat5.php on line NN
             */
            ?>
        </section>

        <section>
            <h2>Arreglat amb (float)</h2>
            <p class="resultat">area((float) '3', 4.0) = <?= area((float) '3', 4.0) ?></p>

            <?php
            /*
             * EXPLICACIÓ: és millor que PHP t'avisi en lloc de convertir pel seu
             * compte perquè una conversió automàtica pot amagar errors: un text
             * com 'abc' es convertiria en 0 i el programa continuaria funcionant
             * amb dades falses, sense cap avís. Amb strict_types l'error surt
             * a l'acte, just on s'ha produït, i la conversió, si cal, la fas tu
             * de manera conscient i visible al codi.
             */
            ?>
        </section>

        <section>
            <h2>esgotat()</h2>
            <p class="resultat">esgotat(0) = <?= esgotat(0) ? 'true' : 'false' ?></p>
            <p class="resultat">esgotat(5) = <?= esgotat(5) ? 'true' : 'false' ?></p>
        </section>
    </main>
</body>
</html>
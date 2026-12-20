<?php
declare(strict_types=1);

/**
 * Calcula el preu amb IVA. L'IVA és opcional i val 0.21 per defecte.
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
 * Aplica un descompte percentual a un preu.
 *
 * @param float $preu        Preu original
 * @param int   $percentatge Percentatge de descompte (per defecte 10)
 * @return float Preu amb el descompte aplicat, arrodonit a dos decimals
 */
function aplicaDescompte(float $preu, int $percentatge = 10): float
{
    return round($preu * (1 - $percentatge / 100), 2);
}

/**
 * Crea un missatge de benvinguda. La salutació és opcional.
 *
 * @param string $nom        Nom de la persona
 * @param string $salutacio  Salutació inicial (per defecte "Hola")
 * @return string Missatge de benvinguda
 */
function benvinguda(string $nom, string $salutacio = 'Hola'): string
{
    return "$salutacio, $nom! Benvingut/da a BitBazar.";
}

/**
 * Dóna format a un número amb dos decimals a l'estil català.
 *
 * @param float $valor Valor a formatar
 * @return string Valor formatat
 */
function format2(float $valor): string
{
    return number_format($valor, 2, ',', '.');
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 4 · Valors per defecte</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 4 · Valors per defecte</h1>

        <section>
            <h2>Exercici 1 · preuAmbIva()</h2>
            <p class="resultat">100 EUR amb l'IVA per defecte (21 %): <?= format2(preuAmbIva(100)) ?> EUR</p>
            <p class="resultat">100 EUR amb IVA del 10 %: <?= format2(preuAmbIva(100, 0.10)) ?> EUR</p>
            <p class="resultat">100 EUR amb IVA del 4 %: <?= format2(preuAmbIva(100, 0.04)) ?> EUR</p>
        </section>

        <section>
            <h2>Exercici 2 · aplicaDescompte()</h2>
            <p class="resultat">200 EUR amb el descompte per defecte (10 %): <?= format2(aplicaDescompte(200)) ?> EUR</p>
            <p class="resultat">200 EUR amb un descompte del 25 %: <?= format2(aplicaDescompte(200, 25)) ?> EUR</p>
        </section>

        <section>
            <h2>Exercici 3 · benvinguda()</h2>
            <p class="resultat"><?= htmlspecialchars(benvinguda('Anna')) ?></p>
            <p class="resultat"><?= htmlspecialchars(benvinguda('Marc', 'Bon dia')) ?></p>

            <?php
            /*
             * PROVA: posar el paràmetre opcional el primer, així:
             *
             *   function benvinguda(string $salutacio = 'Hola', string $nom): string
             *
             * PHP (8.0 o superior) dona aquest avís:
             *
             *   Deprecated: Optional parameter $salutacio declared before required
             *   parameter $nom is implicitly treated as a required parameter
             *
             * EXPLICACIÓ: els paràmetres amb valor per defecte han d'anar SEMPRE al
             * final. Si n'hi ha un al mig, PHP no sabria quin valor va a quin
             * paràmetre i el converteix en obligatori, així que el valor per
             * defecte no serveix de res.
             *
             * (La prova està comentada perquè la pàgina no ha de donar avisos.
             * Ja ho he deixat bé: l'opcional $salutacio va l'últim.)
             */
            ?>
        </section>
    </main>
</body>
</html>
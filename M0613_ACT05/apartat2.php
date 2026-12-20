<?php
declare(strict_types=1);

/**
 * Mostra un missatge de benvinguda amb el nom indicat.
 *
 * @param string $nom Nom de la persona a saludar
 * @return void Només escriu per pantalla
 */
function saluda(string $nom): void
{
    echo '<p class="resultat">Benvingut/da a BitBazar, ' . htmlspecialchars($nom) . '!</p>';
}

/**
 * Mostra la fitxa d'un producte.
 *
 * @param string $nom   Nom del producte
 * @param float  $preu  Preu sense IVA
 * @param int    $estoc Unitats disponibles
 * @return void Només escriu per pantalla
 */
function targeta(string $nom, float $preu, int $estoc): void
{
    $preuFormatat = number_format($preu, 2, ',', '.');

    echo '<div class="targeta">';
    echo '<h3>' . htmlspecialchars($nom) . '</h3>';
    echo "<p>$preuFormatat EUR · $estoc unitats</p>";
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 2 · Els paràmetres</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 2 · Els paràmetres</h1>

        <section>
            <h2>Exercici 1 · saluda()</h2>
            <?php
            saluda('Anna');
            saluda('Marc');
            saluda('Laia');
            ?>
        </section>

        <section>
            <h2>Exercici 2 · targeta()</h2>
            <div class="graella">
                <?php
                targeta('Teclat mecanic RGB', 79.90, 4);
                targeta('Ratoli vertical', 29.95, 7);
                targeta('Auriculars ANC', 129.00, 2);
                ?>
            </div>
        </section>

        <section>
            <h2>Exercici 3 · Arguments en ordre equivocat</h2>
            <?php
            /*
             * Crida amb l'ordre canviat a posta: el preu (float) va on s'espera el nom
             * (string). Com que tenim strict_types activat, PHP llança un TypeError:
             * "targeta(): Argument #1 ($nom) must be of type string, float given".
             *
             * EXPLICACIÓ: els arguments s'assignen als paràmetres PER POSICIÓ, no pel
             * nom. El primer valor va al primer paràmetre, el segon al segon... Si
             * l'ordre no coincideix, els tipus no quadren (i sense strict_types PHP
             * convertiria el valor en silenci i mostraria dades sense sentit).
             */
            try {
                targeta(79.90, 'Teclat mecanic RGB', 4);
            } catch (TypeError $e) {
                echo '<p class="error">Error de tipus: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }
            ?>

            <p>Ara la crida ben feta:</p>
            <div class="graella">
                <?php targeta('Teclat mecanic RGB', 79.90, 4); ?>
            </div>
        </section>
    </main>
</body>
</html>
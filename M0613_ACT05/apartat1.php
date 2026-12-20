<?php
declare(strict_types=1);

/**
 * Mostra la capçalera de la botiga amb el nom i un subtítol.
 *
 * @return void Només escriu per pantalla
 */
function capcalera(): void
{
    echo '<header>';
    echo '<h1>BitBazar</h1>';
    echo '<p>Material informàtic per a tothom</p>';
    echo '</header>';
}

/**
 * Mostra el peu de pàgina amb el nom de la botiga i l'any actual.
 *
 * @return void Només escriu per pantalla
 */
function peu(): void
{
    echo '<footer>BitBazar &copy; ' . date('Y') . '</footer>';
}

/**
 * Funció declarada però que no es crida enlloc.
 *
 * @return void Només escriu per pantalla
 */
function funcioNoCridada(): void
{
    echo '<p>Aquest missatge no sortirà mai.</p>';
}

/*
 * EXPLICACIÓ: declarar una funció NO l'executa. PHP només la registra i
 * espera que algú la cridi pel seu nom. Com que funcioNoCridada() no es
 * crida enlloc, el seu codi no s'executa i no passa res a la pàgina.
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 1 · La primera funció</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <?php capcalera(); ?>

    <main>
        <h2>Apartat 1 · La primera funció</h2>
        <p>Mira el codi font amb Ctrl+U: el peu surt tres vegades, però només està escrit una.</p>
    </main>

    <?php
    peu();
    peu();
    peu();
    ?>
</body>
</html>
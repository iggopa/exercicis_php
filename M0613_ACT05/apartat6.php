<?php
declare(strict_types=1);

$botiga = 'BitBazar'; // variable global

/**
 * Intenta usar la variable global $botiga sense rebre-la (versió DOLENTA).
 * A posta: aquesta funció provoca un warning que es veu al log d'errors.
 *
 * @return string Text amb el nom de la botiga (buit, perquè no la veu)
 */
function mostra(): string
{
    return 'Som a ' . $botiga; // NO la veu: Warning
}

/**
 * Versió bona: el nom de la botiga entra per un paràmetre.
 *
 * @param string $nom Nom de la botiga
 * @return string Text amb el nom de la botiga
 */
function mostraBe(string $nom): string
{
    return "Som a $nom";
}

/**
 * Compta amb una variable local normal: es reinicia a cada crida.
 *
 * @return int Valor del comptador
 */
function comptaLocal(): int
{
    $n = 0;
    $n++;
    return $n;
}

/**
 * Compta amb una variable static: recorda el valor entre crides.
 *
 * @return int Valor del comptador
 */
function comptaStatic(): int
{
    static $n = 0;
    $n++;
    return $n;
}

/*
 * WARNING EXACTE que apareix al log d'errors (el camí i la línia canvien
 * segons el teu equip) quan es crida mostra():
 *
 *   Warning: Undefined variable $botiga in C:\wamp64\www\M0613_ACT05\apartat6.php on line 14
 *
 * EXPLICACIÓ: la variable $botiga existeix fora de la funció, però dins
 * de mostra() no es veu: una funció només té accés a les seves variables
 * locals. Per això PHP avisa que $botiga no està definida i el resultat
 * és només "Som a ".
 */
?>
<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apartat 6 · L'àmbit de les variables</title>
    <link rel="stylesheet" href="estils.css">
</head>
<body>
    <main>
        <h1>Apartat 6 · L'àmbit de les variables</h1>

        <section>
            <h2>Exercici 1 · Àmbit global i local</h2>
            <p class="resultat">Versió dolenta (genera un warning a posta): "<?= htmlspecialchars(mostra()) ?>"</p>
            <p class="resultat">Versió bona (amb paràmetre): "<?= htmlspecialchars(mostraBe($botiga)) ?>"</p>
        </section>

        <section>
            <h2>Exercici 2 · Variable normal contra static</h2>
            <p class="resultat">comptaLocal(): <?= comptaLocal() ?>, <?= comptaLocal() ?>, <?= comptaLocal() ?></p>
            <p class="resultat">comptaStatic(): <?= comptaStatic() ?>, <?= comptaStatic() ?>, <?= comptaStatic() ?></p>

            <?php
            /*
             * EXPLICACIÓ: comptaLocal() crea $n = 0 cada vegada que s'executa i la
             * variable mor quan la funció acaba, així que les tres crides donen
             * 1, 1, 1. A comptaStatic(), la variable static s'inicialitza només
             * la primera vegada i conserva el seu valor entre crides, així que
             * les tres crides donen 1, 2, 3.
             */
            ?>
        </section>
    </main>
</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Klassen en Objecten</title>
</head>
<body>
    <h2>Klassen en Objecten</h2>

    <?php
        require_once 'classes/Character.php';
        require_once 'classes/Game.php';

        $character = [
            'naam' => 'Mario',
            'levens' => 3,
            'munten' => 10
        ];

        $character1 = [
            'naam' => 'Peach',
            'levens' => 8,
            'munten' => 5
        ];

        echo "<p>De character {$character['naam']} heeft {$character['levens']} levens en {$character['munten']} munten</p>";
        echo "<p>De character {$character1['naam']} heeft {$character1['levens']} levens en {$character1['munten']} munten</p>";

        $mario = new Character();
        $mario->naam = 'Mario';
        $mario->setLevens(3);
        $mario->munten = 5;

        echo "<p>De character $mario->naam heeft {$mario->getLevens()} levens en $mario->munten munten</p>";

        $zelda = new Character();
        $zelda->naam = 'Zelda';
        $zelda->setLevens(8);
        $zelda->munten = 2;

        echo "<p>De character $zelda->naam heeft {$zelda->getLevens()} levens en $zelda->munten munten</p>";

        $luigi = new Character();
        $luigi->naam = 'Luigi';
        $luigi->setLevens(5);
        $luigi->munten = 2;

        echo "<p>De character $luigi->naam heeft {$luigi->getLevens()} levens en $luigi->munten munten</p>";

        $yoshi = new Character();
        $yoshi->naam = 'Yoshi';
        $yoshi->setLevens(9);
        $yoshi->munten = 15;

        echo $yoshi->gegevensCharacter();

        $wario = new Character('Wario', 12, 5);

        echo $wario->gegevensCharacter();

        echo "<hr>";

        $characters = [
            $mario,
            $zelda,
            $luigi,
            $yoshi,
            $wario
        ];

        foreach ($characters as $character) {
            echo $character->gegevensCharacter();
        }

        echo "<hr>";
        echo "<h3>Opdracht 1: levens verhogen of verlagen</h3>";

        $mario->veranderLevens(2);
        echo $mario->gegevensCharacter();

        $mario->veranderLevens(-4);
        echo $mario->gegevensCharacter();

        $luigi->veranderLevens(-10);
        echo $luigi->gegevensCharacter();

        echo "<h3>Opdracht 2: munten verhogen of verlagen</h3>";

        $yoshi->veranderMunten(10);
        echo $yoshi->gegevensCharacter();

        $yoshi->veranderMunten(-20);
        echo $yoshi->gegevensCharacter();

        $zelda->veranderMunten(-5);
        echo $zelda->gegevensCharacter();
        
        echo "<hr>";
        echo "<h3>Opdracht 3: mijn eigen class Game</h3>";

        $game1 = new Game('Minecraft', 'Sandbox', 10);
        echo $game1->gegevensGame();

        $game1->spelerToevoegen(5);
        echo $game1->gegevensGame();

        $game1->spelerVerwijderen(3);
        echo $game1->gegevensGame();

        $game2 = new Game('Minecraft', 'Survival', 20);
        $game2->spelerVerwijderen(25);
        echo $game2->gegevensGame();

        echo "<p>De game {$game1->naam} heeft nu {$game1->getSpelers()} spelers</p>";

    ?>
</body>
</html>

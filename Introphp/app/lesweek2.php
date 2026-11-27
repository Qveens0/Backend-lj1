<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>PHP Basics</title>
</head>

<body>

    <h1>Datatypen in PHP</h1>

    <?php

    $sport = 'Basketball';
    echo "<p>Mijn sport die ik altijd beoefen is: $sport</p>";

    $leeftijd = 18;
    echo "<p>Mijn leeftijd is: $leeftijd</p>";

    $gewicht = 35.5;
    echo "<p>Mijn gewicht is: $gewicht gram</p>";

    $prijs = -(6 * (6 * 67 * 7) * 7) * 0.67;
    echo "<p>Ik heb $prijs gewonnen in de loterij</p>";

    $ikBenMiljonair = false;

    if ($ikBenMiljonair) {
        echo "<p>Ik ben miljonair</p>";
    } else {
        echo "<p>Ik ben nog geen miljonair</p>";
    }


    $snoep = [
        "Chocolade",
        "Snoep",
        "Koekjes",
        "Chips",
        "Ijs",
        "Twix",
        "Nuts",
        "Brownies"
    ];

    echo "<p>==============================================</p>";
    echo "<p>Mijn snoeplijst bestaat uit: $snoep[0], $snoep[1], $snoep[2], $snoep[3], $snoep[4], $snoep[5], $snoep[6], $snoep[7]</p>";
    echo "<p>In mijn snoeplijst staat: $snoep[1]</p>";
    echo "<p>Op de eerste plaats van mijn snoeplijst staat: $snoep[0]</p>";


    $games = [
        "GTA",
        "FIFA",
        "NBA 2K",
        "Call of Duty",
        "Fortnite",
        "Minecraft",
        "Roblox",
        "Among Us",
        "Dota 2",
        "Counter Strike",
        "Brawl Stars"
    ];

    echo "<h3>Mijn favoriete games</h3>";
    echo "<p>==============================================</p>";
    echo "<p>Mijn gamelijst bestaat uit: $games[0], $games[1], $games[2], $games[3], $games[4], $games[5], $games[6], $games[7]</p>";
    echo "<p>In mijn gamelijst staat: $games[1]</p>";
    echo "<p>Op de eerste plaats van mijn gamelijst staat: $games[0]</p>";


    $Persoonsgegevens = [
        'voornaam' => 'Nazar',
        'achternaam' => 'Kerts',
        'straatnaam' => 'Houten Castellum',
        'huisnummer' => 30,
        'woonplaats' => 'Houten',
        'postcode' => '3994 KE'
    ];

    echo "<p>Mijn naam is: {$Persoonsgegevens['voornaam']} {$Persoonsgegevens['achternaam']}</p>";
    echo "<p>Ik woon in: {$Persoonsgegevens['straatnaam']} {$Persoonsgegevens['huisnummer']}</p>";
    echo "<p>Mijn woonplaats is: {$Persoonsgegevens['woonplaats']}</p>";
    echo "<p>Mijn postcode is: {$Persoonsgegevens['postcode']}</p>";


    $autoos = [
        'Bugatti Veyron' => 456,
        'Koenigsegg Agera' => 447,
        'Fiat Diablo' => 334,
        'SSC Tuatara' => 474,
        'Yang Wang U9' => 496
    ];

    echo "<p>===========================================================</p>";
    echo "<p>Top 5 snelste sportauto's ter wereld</p>";
    echo "<p>===========================================================</p>";

    echo "<p>1. Yang Wang U9 => {$autoos['Yang Wang U9']}</p>";
    echo "<p>2. SSC Tuatara => {$autoos['SSC Tuatara']}</p>";
    echo "<p>3. Bugatti Veyron => {$autoos['Bugatti Veyron']}</p>";
    echo "<p>4. Koenigsegg Agera => {$autoos['Koenigsegg Agera']}</p>";
    echo "<p>5. Fiat Diablo => {$autoos['Fiat Diablo']}</p>";


    echo "<p>=======================</p>";
    echo "<p class='snekers'> Mijn favoriete sneakers</p>";
    echo "<p>=======================</p>";

    $sneakers = [
        'New Balance' => 200,
        'Birkenstock' => 326,
        'Asics' => 110,
        'Nike' => 347,
        'Adidas' => 278
    ];

    echo "<p>1. New Balance => {$sneakers['New Balance']}$</p>";
    echo "<p>2. Birkenstock => {$sneakers['Birkenstock']}$</p>";
    echo "<p>3. Asics => {$sneakers['Asics']}$</p>";
    echo "<p>4. Nike => {$sneakers['Nike']}$</p>";
    echo "<p>5. Adidas => {$sneakers['Adidas']}$</p>";

    ?>

</body>

</html>

    


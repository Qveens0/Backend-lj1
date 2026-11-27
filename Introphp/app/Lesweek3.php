<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/style.css">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <title>Loops in PHP</title>

</head>

<body>

    <h2>Loops in PHP</h2>

    <?php

    echo "<p>1</p>";
    echo "<p>2</p>";
    echo "<p>3</p>";
    echo "<p>4</p>";
    echo "<p>5</p>";

    echo "<hr>";

    
    echo "<h3><u>For-loop</u></h3>";
    for ($i = 1; $i <= 10; $i++) {
        echo "<p>$i x 7 = " . ($i * 7) . "</p>";
    }
    
    echo "<hr>";

    echo "<h3>Sterrenpatroon</h3>";

    for ($i = 1; $i <= 5; $i++) {
        echo "<p>" . str_repeat("*", $i) . "</p>";
    }

    echo "<hr>";

    echo "<h3><u>Foreach-loop</u></h3>";

    $dieren = [
        "Hond",
        "Kat",
        "Paard",
        "Cavia",
        "Schaap",
        "Konijn",
        "Gerbil",
        "Goudvis"
    ];

    foreach ($dieren as $dier) {
        echo "<p>$dier</p>";
    }

    echo "<h4>Top 8 populairste huisdieren</h4>";
    echo "<ol>";
    foreach ($dieren as $dier) {
        echo "<li>$dier</li>";
    }

    echo "</ol>";
    echo "<hr>";

    
    echo "<h3><u>Snoep</u></h3>";

    $snoep = [
        "Mars",
        "Snickers",
        "Twix",
        "Bounty",
        "M&M's",
        "KitKat",
        "Milky Way"
    ];

    foreach ($snoep as $snoepje) {
        echo "<p>$snoepje</p>";
    }

    echo "<h4>Top 7 populairste snoepjes</h4>";
    echo "<ol>";
    foreach ($snoep as $Bar) {
        echo "<li>$Bar</li>";
    }

    echo "</ol>";
    echo "<hr>";

    echo "<h3><u>Associatief array</u></h3>";

    $leeftijden = [
        "Anton" => 18,
        "Nazar" => 18,
        "Milana" => 17,
        "Ilia" => 19
    ];

    foreach ($leeftijden as $naam => $leeftijd) {
        echo "<p>Mijn naam is $naam en ik ben $leeftijd jaar oud.</p>";
    }

    echo "<hr>";

    $voetbalclubs = [
        "Ajax" => "Amsterdam",
        "PSV" => "Eindhoven",
        "Feyenoord" => "Rotterdam",
        "AZ" => "Alkmaar",
        "FC Utrecht" => "Utrecht"
    ];

    echo "<h3>Uit welke stad komt de voetbalclub?</h3>";
    foreach ($voetbalclubs as $club => $stad) {
        echo "<p>De voetbalclub $club komt uit de stad $stad.</p>";
    }

    echo "<hr>";

    echo "<h3><u>While-loop</u></h3>";

    $dieren = [
        "Hond",
        "Kat",
        "Paard",
        "Cavia",
        "Schaap",
        "Konijn",
        "Gerbil",
        "Goudvis"
    ];

    $teller = 0;
    while ($teller < count($dieren)) {
        echo "<p>" . $dieren[$teller] . "</p>";
        $teller++;
    }

    echo "<hr>";

    echo "<h3><u>Do...while-loop</u></h3>";

    $snacks = [
        "Pizza",
        "Chips",
        "Hamburger",
        "Frikandel",
        "Patat",
        "Kipnuggets"
    ];

    $teller = 0;
    do {
        echo "<p>" . $snacks[$teller] . "</p>";
        $teller++;
    } while ($teller < count($snacks));

    echo "<hr>";

    echo "<h3><u>Break</u></h3>";
    for ($i = 1; $i <= 10; $i++)
         {
        if ($i == 6) {
            break;
        }
         echo "<p>Getal: $i</p>";
    }

    echo "<hr>";

    echo "<h3><u>Continue</u></h3>";

    $dieren = [
        "Hond",
        "Kat",
        "Paard",
        "Cavia",
        "Schaap",
        "kikker",
        "Gerbil",
        "Goudvis",
        "gerbil",
        "konijn",
    ];

    foreach ($dieren as $dier) {
        if ($dier == "Cavia") {
            continue;
        }
        echo "<p>$dier</p>";
    }

   $getal=0;
 while($getal < 10){
    echo "<p>$dieren[$getal]</p>";
    $getal++;
 }

 echo "<hr>";
 echo "<h3>De Do-While loop wordt minimaal 1 keer uitgevoerd</h3>";

 $getal=0;
 do {
    echo "<p>Ik word altijd een keer afgebeeld op het scherm</p>";
    $getal++;
 } while ($getal <=5);

 $snacks = [
    "Pizza",
    "Chips",
    "Hamburger",
    "Frikandel",
    "Patat",
    "Kipnuggets",
    "berehap",
    "kaassouffle",
 ];

 echo "<hr>";
 echo "<h3> Mijn favoriete snacks</h3>";
 echo "+++++++++++++++++++++++++";

 $teller = 0;
 do {
    echo "<p>" . $teller . ". " . $snacks[$teller] . "</p>";
    if ($teller ==2) {
        //break;
       // continue;
    }
    $teller++;
 } while($teller < count($snacks));
    ?>

</body>

</html>

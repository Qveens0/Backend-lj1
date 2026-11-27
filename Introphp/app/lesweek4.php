
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="../img/favicon.ico" type="image/x-icon">
    <link rel="stylesheet" href="../css/style.css">
    <title>PHP Basics</title>
</head>
<body>

    <h2><u>Controlestructuren in PHP</u></h2>

    <?php



    $getal = 8;

    if ($getal == 5) {
        echo "<p>De waarde is gelijk aan 5</p>";
    } elseif ($getal < 5) {
        echo "<p>De waarde is kleiner dan 5, namelijk $getal</p>";
    } else {
        echo "<p>De waarde is groter dan 5, namelijk $getal</p>";
    }



    $dagdeel = "ochtend";

    if ($dagdeel == "ochtend") {
        echo "<p>Ik wens je een hele goede morgen!</p>";
    } elseif ($dagdeel == "middag") {
        echo "<p>Ik wens je een hele goede middag!</p>";
    } elseif ($dagdeel == "avond") {
        echo "<p>Ik wens je een hele goede avond!</p>";
    } elseif ($dagdeel == "nacht") {
        echo "<p>Ik wens je een hele goede nacht!</p>";
    } else {
        echo "<p>Onbekend dagdeel. Controleer je invoer.</p>";
    }


   

    $userrole = "admin";

    switch ($userrole) {
        case "admin":
            echo "<p>Welkom terug op de admin homepage!</p>";
            break;

        case "klant":
            echo "<p>Welkom terug op de klant homepage!</p>";
            break;

        case "moderator":
            echo "<p>Welkom terug op de moderator homepage!</p>";
            break;

        case "hacker":
            echo "<p>Je bent niet zo welkom hacker!</p>";
            break;

        case "superuser":
            echo "<p>Welkom terug op de superuser homepage!</p>";
            break;

        default:
            echo "<p>Deze gebruikersrol is niet bekend in het systeem.</p>";
    }




    $diplomachecker = "VMBO TL";

    switch ($diplomachecker) {
        case "VMBO Basis":
            echo "<p>Ik heb mijn VMBO Basis diploma gehaald.</p>";
            break;

        case "VMBO Kader":
            echo "<p>Ik heb mijn VMBO Kader diploma gehaald.</p>";
            break;

        case "VMBO Gemengd":
            echo "<p>Ik heb mijn VMBO Gemengd diploma gehaald.</p>";
            break;

        case "VMBO TL":
            echo "<p>Ik heb mijn VMBO TL diploma gehaald.</p>";
            break;

        case "Havo":
            echo "<p>Ik heb mijn Havo diploma gehaald.</p>";
            break;

        case "VWO":
            echo "<p>Ik heb mijn VWO diploma gehaald.</p>";
            break;

        default:
            echo "<p>Uw opleiding is bij ons niet bekend.</p>";
    }



    $dag = "maandag";

    $boodschap = match ($dag) {
        "maandag" => "De week is begonnen, tijd om te knallen!",
        "dinsdag" => "Tweede dag van de week, goed bezig!",
        "woensdag" => "Het is woensdag, halverwege de week!",
        "donderdag" => "Nog even doorzetten, het weekend komt eraan!",
        "vrijdag" => "Vrijdag! Bijna weekend!",
        "zaterdag" => "Weekend! Tijd om te relaxen!",
        "zondag" => "Rustdag... of lekker gamen natuurlijk!",
        default => "Onbekende dag, controleer je invoer."
    };

    echo "<p>$boodschap</p>";


  

    $cijfer = 8;

    $beoordeling = match ($cijfer) {
        1, 2, 3, 4 => "Onvoldoende",
        5 => "Matig",
        6, 7 => "Voldoende",
        8, 9 => "Goed",
        10 => "Uitstekend",
        default => "Ongeldig cijfer"
    };

    echo "<p>Je hebt een $cijfer gehaald: $beoordeling</p>";

    ?>

</body>
</html>


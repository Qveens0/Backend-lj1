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
    <h2><u>Functions in PHP</u></h2>



    <?php
       $voornaam = "Nazar";
       $achternaam = "Kerts";

       echo "<p>Mijn naam is :$voornaam $achternaam</p>";

       $voornaam = "Tom"; 
       $tussenvoegsel = "van";
       $achternaam = "Beusekom"; 
       
       echo "<p> Mijn naam is : $voornaam $tussenvoegsel $achternaam</p>"; 

        function volledigeNaam(
            string $voornaam, 
            string $tussenvoegsel, 
            string $achternaam,
            string $geboortedatum,
            string $straatnaam,
            string $huisnummer,
            string $postcode,
            string $woonplaats) {
                return "<p> Mijn naam is : $voornaam $tussenvoegsel $achternaam</p>" .
                       "<p>ik ben geboerd op : $geboortedatum</p>".
                       "<p> Mijn adres is : $straatnaam $huisnummer $postcode $woonplaats</p>";
            }

          echo volledigeNaam("Tom", "van", "Beusekom", "12-12-2000", "Dorpsstraat", "123", "2345 AB", "Amsterdam"   );
          echo volledigeNaam("Nazar", "", "Kerts", "15-05-1995", "Stationsstraat", "456", "1234 CD", "Rotterdam");
          echo volledigeNaam("John", "de", "Vries", "22-08-1988", "Marktstraat", "789", "5678 EF", "Utrecht");
          echo  volledigeNaam("Mohamed", "", "Ali", "30-12-2000", "Oosterdok", "321", "9012 GH", "Den Haag");


          echo "hr";

          function berekening(int $getal1, int $getal2, string $teken) {
            if ($teken == '+'){
                 $som = $getal1 + $getal2; 
            return "<p>De som van $getal1 en $getal2 is: $som</p>";
            }  elseif ($teken == '-') {
                $verschil = $getal1 - $getal2;
                return "<p>Het verscgil van $getal1 en $getal2 is: $verschil</p>"; 
            }
          }

          echo berekening (4,5, '+');

          echo berekening (4,5, '-');
            ?>

</body>
</html>
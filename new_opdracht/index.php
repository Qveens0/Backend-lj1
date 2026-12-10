<?php
// Haal de inloggegevens op uit config.php.
require __DIR__ . '/config/config.php';

// Maak een PDO-verbinding met de MySQL-database.
$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
$pdo = new PDO($dsn, $dbUser, $dbPass);

// Haal de achtbanen op, van hoog naar laag.
$sql = "SELECT  RollerCoaster
               ,AmusementPark
               ,Country
               ,TopSpeed
               ,Height
               ,DATE_FORMAT(YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM Rollercoaster
        ORDER BY Height DESC";

// Voer de query uit en haal de records op als een array van objecten.
$statement = $pdo->prepare($sql);
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_OBJ);

// var_dump($result);
?>

<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD-Basics</title>
  <link rel="icon" type="image/x-icon" href="img/favicon (4).ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
  <main class="container mt-3">
    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <h1 class="h3">Hoogste achtbanen van Europa</h1>
      </div>
    </div>

    <div class="row justify-content-center">
      <div class="col-12 col-lg-10">
        <div class="table-responsive">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th scope="col">Naam Achtbaan</th>
                <th scope="col">Naam Pretpark</th>
                <th scope="col">Land</th>
                <th scope="col">Topsnelheid (km/u)</th>
                <th scope="col">Hoogte (m)</th>
                <th scope="col">Bouwjaar</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($result as $rollercoaster): ?>
                <tr>
                  <td><?= htmlspecialchars($rollercoaster->RollerCoaster) ?></td>
                  <td><?= htmlspecialchars($rollercoaster->AmusementPark) ?></td>
                  <td><?= htmlspecialchars($rollercoaster->Country) ?></td>
                  <td class="text-center"><?= htmlspecialchars($rollercoaster->TopSpeed) ?></td>
                  <td class="text-center"><?= htmlspecialchars($rollercoaster->Height) ?></td>
                  <td><?= htmlspecialchars($rollercoaster->YOFC) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
          integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu" crossorigin="anonymous"></script>
</body>
</html>

<?php

require __DIR__ . '/config/config.php';


$dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
$pdo = new PDO($dsn, $dbUser, $dbPass);


$sql = "SELECT  Id
               ,RollerCoaster
               ,AmusementPark
               ,Country
               ,TopSpeed
               ,Height
               ,DATE_FORMAT(YearOfConstruction, '%d-%m-%Y') AS YOFC
        FROM Rollercoaster
        ORDER BY Height DESC";


$statement = $pdo->prepare($sql);
$statement->execute();
$result = $statement->fetchAll(PDO::FETCH_OBJ);


?>

<!doctype html>
<html lang="nl">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CRUD-Basics</title>
  <link rel="icon" type="image/x-icon" href="img/favicon (4).ico">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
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
                <th scope="col" class="text-center">Verwijder</th>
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
                  <td class="text-center">
                    <a href="delete.php?id=<?= (int) $rollercoaster->Id ?>"
                       aria-label="Verwijder <?= htmlspecialchars($rollercoaster->RollerCoaster) ?>">
                      <i class="bi bi-x-square text-danger" aria-hidden="true"></i>
                    </a>
                  </td>
                </tr>
              <?php endforeach; ?>
              <?php if (!$result): ?>
                <tr>
                  <td colspan="7" class="text-center">Er zijn geen achtbanen meer.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>

</body>
</html>

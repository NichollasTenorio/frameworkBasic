<?php require_once __DIR__ . "/utilities/navbar.php"; ?>

<!DOCTYPE html>
<html lang="pt-br" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
</head>

<body>
    <div class="container-fluid">
        <div class="row justify-content-left mt-4">
            <h3 class="mb-4">Olá <?= $_SESSION['user']['userName']; ?></h3>
        </div>
    </div>
    </div>
</body>

</html>
<?php require_once __DIR__ . "/utilities/footer.php"; ?>
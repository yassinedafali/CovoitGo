<?php

require_once "config/database.php";

$sql = "SELECT * FROM trips";

$result = $con->query($sql);

while ($trip = $result->fetch_assoc()) {
    echo $trip['departure'] . " - ";
    echo $trip['destination'] . "<br>";
}

?>

<?php

require_once "config/database.php";

$departure = $_GET['departure'] ?? '';
$destination = $_GET['destination'] ?? '';

$sql = "SELECT * FROM trips
        WHERE departure LIKE ?
        AND destination LIKE ?";

$stmt = $con->prepare($sql);

$departureSearch = "%" . $departure . "%";
$destinationSearch = "%" . $destination . "%";

$stmt->bind_param("ss", $departureSearch, $destinationSearch);

$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trajets - CovoitGo</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    <header class="bg-white border-b">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-emerald-600">
                CovoitGo
            </a>
            <a href="index.php" class="text-sm font-medium hover:text-emerald-600">
                Retour à l'accueil
            </a>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-12">

        <div class="mb-10">
            <h1 class="text-3xl font-bold">Trouvez votre trajet</h1>
            <p class="text-slate-500 mt-2">
                Découvrez les trajets disponibles.
            </p>
        </div>

        <!-- Search -->
        <form method="GET" action="trips.php"
            class="bg-white p-5 rounded-2xl border grid md:grid-cols-3 gap-4 mb-10">

            <input type="text" name="departure" placeholder="Ville de départ"
                value="<?= htmlspecialchars($_GET['departure'] ?? '') ?>"
                class="border rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500">

            <input type="text" name="destination" placeholder="Ville d'arrivée"
                value="<?= htmlspecialchars($_GET['destination'] ?? '') ?>"
                class="border rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500">

            <button class="bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700">
                Rechercher
            </button>
        </form>

        <!-- Trips -->

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">

    <?php if ($result->num_rows > 0): ?>

        <?php while ($trip = $result->fetch_assoc()): ?>

            <div class="bg-white rounded-2xl shadow-md border border-gray-100 p-6 hover:shadow-xl transition">

                <!-- Cities -->
                <div class="flex items-center justify-between mb-6">

                    <div>
                        <p class="text-sm text-gray-500">Départ</p>
                        <h3 class="text-xl font-bold text-gray-800">
                            <?= htmlspecialchars($trip['departure']) ?>
                        </h3>
                    </div>

                    <span class="text-2xl text-blue-600">→</span>

                    <div class="text-right">
                        <p class="text-sm text-gray-500">Destination</p>
                        <h3 class="text-xl font-bold text-gray-800">
                            <?= htmlspecialchars($trip['destination'] ?? '') ?>
                        </h3>
                    </div>

                </div>

                <hr class="border-gray-100 mb-5">

                <!-- Trip information -->
                <div class="space-y-3 text-gray-600">

                    <p>
                        📅 Date :
                        <span class="font-medium text-gray-800">
                            <?= htmlspecialchars($trip['date']) ?>
                        </span>
                    </p>

                    <p>
                        🕒 Heure :
                        <span class="font-medium text-gray-800">
                            <?= htmlspecialchars($trip['time']) ?>
                        </span>
                    </p>

                    <p>
                        💺 Places disponibles :
                        <span class="font-medium text-gray-800">
                            <?= (int)$trip['available_seats'] ?>
                        </span>
                    </p>

                </div>

                <!-- Price and button -->
                <div class="flex items-center justify-between mt-6">

                    <div>
                        <p class="text-sm text-gray-500">Prix par personne</p>
                        <p class="text-2xl font-bold text-blue-600">
                            <?= number_format((float)$trip['price'], 2) ?> DH
                        </p>
                    </div>

                    <?php if ((int)$trip['available_seats'] > 0): ?>
                        <a href="#"
                           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-3 rounded-xl font-semibold transition">
                            Réserver
                        </a>
                    <?php else: ?>
                        <span class="bg-red-100 text-red-600 px-4 py-2 rounded-xl font-semibold">
                            Complet
                        </span>
                    <?php endif; ?>

                </div>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="col-span-full text-center py-16">
            <h3 class="text-xl font-bold text-gray-700">
                Aucun trajet trouvé
            </h3>
            <p class="text-gray-500 mt-2">
                Essayez avec une autre destination.
            </p>
        </div>

    <?php endif; ?>

</div>

    </main>

    <footer class="text-center py-8 text-slate-400">
        © 2026 CovoitGo
    </footer>

</body>
</html>

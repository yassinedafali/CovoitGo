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
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">

            <article class="bg-white rounded-2xl border overflow-hidden hover:shadow-lg transition">
                <div class="bg-emerald-50 p-6">
                    <div class="flex justify-between items-center">
                        <span class="text-emerald-700 font-semibold text-sm">Trajet disponible</span>
                        <span class="text-xl font-bold text-emerald-700">80 DH</span>
                    </div>

                    <div class="flex items-center justify-between mt-8">
                        <div>
                            <h2 class="text-xl font-bold">Safi</h2>
                            <p class="text-sm text-slate-500">Départ</p>
                        </div>

                        <div class="text-emerald-600 text-2xl">→</div>

                        <div class="text-right">
                            <h2 class="text-xl font-bold">Marrakech</h2>
                            <p class="text-sm text-slate-500">Arrivée</p>
                        </div>
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex justify-between text-sm text-slate-500 mb-3">
                        <span>📅 25/12/2026</span>
                        <span>🕘 09:30</span>
                    </div>

                    <div class="flex justify-between text-sm mb-6">
                        <span>Places disponibles</span>
                        <strong>3 places</strong>
                    </div>

                    <button class="w-full bg-emerald-600 text-white py-3 rounded-xl font-semibold hover:bg-emerald-700">
                        Voir le trajet
                    </button>
                </div>
            </article>

        </div>
    </main>

    <footer class="text-center py-8 text-slate-400">
        © 2026 CovoitGo
    </footer>

</body>
</html>

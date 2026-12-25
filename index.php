<?php

require_once "config/database.php";

echo "Bienvenue dans CovoitGo!";
echo "<br>";
echo "Connexion réussie!";?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo - Voyagez ensemble</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800">

    <!-- Navbar -->
    <header class="bg-white border-b border-slate-200">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <a href="index.php" class="text-2xl font-bold text-emerald-600">
                CovoitGo
            </a>

            <div class="hidden md:flex items-center gap-8 text-sm font-medium">
                <a href="index.php" class="text-emerald-600">Accueil</a>
                <a href="trips.php" class="hover:text-emerald-600">Trajets</a>
                <a href="#" class="hover:text-emerald-600">Connexion</a>
                <a href="#" class="bg-emerald-600 text-white px-5 py-2.5 rounded-xl hover:bg-emerald-700">
                    Inscription
                </a>
            </div>
        </nav>
    </header>

    <!-- Hero -->
    <main>
        <section class="bg-emerald-700 text-white">
            <div class="max-w-7xl mx-auto px-6 py-24">
                <div class="max-w-2xl">
                    <span class="bg-emerald-600 px-4 py-2 rounded-full text-sm">
                        Voyagez autrement
                    </span>

                    <h1 class="text-4xl md:text-6xl font-bold leading-tight mt-6">
                        Partagez la route,
                        <span class="text-emerald-200">réduisez les coûts.</span>
                    </h1>

                    <p class="text-emerald-100 mt-6 text-lg">
                        Trouvez votre prochain trajet et voyagez avec d'autres personnes.
                        Simple, économique et convivial.
                    </p>
                </div>

                <!-- Search Form -->
                <form action="trips.php" method="GET"
                    class="bg-white text-slate-800 rounded-2xl p-5 mt-12 grid grid-cols-1 md:grid-cols-3 gap-4 shadow-xl">

                    <div>
                        <label class="block text-sm font-semibold mb-2">Ville de départ</label>
                        <input type="text" name="departure" placeholder="Ex: Safi"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-2">Ville d'arrivée</label>
                        <input type="text" name="destination" placeholder="Ex: Marrakech"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>

                    <div class="flex items-end">
                        <button type="submit"
                            class="w-full bg-emerald-600 text-white font-semibold rounded-xl py-3 hover:bg-emerald-700 transition">
                            Rechercher un trajet
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Features -->
        <section class="max-w-7xl mx-auto px-6 py-20">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold">Pourquoi choisir CovoitGo ?</h2>
                <p class="text-slate-500 mt-3">Une nouvelle façon de voyager.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <article class="bg-white p-8 rounded-2xl border border-slate-200">
                    <div class="text-3xl mb-4">💰</div>
                    <h3 class="text-xl font-bold mb-3">Économique</h3>
                    <p class="text-slate-500">
                        Partagez les frais du voyage et réduisez vos dépenses.
                    </p>
                </article>

                <article class="bg-white p-8 rounded-2xl border border-slate-200">
                    <div class="text-3xl mb-4">🚗</div>
                    <h3 class="text-xl font-bold mb-3">Simple</h3>
                    <p class="text-slate-500">
                        Recherchez un trajet et réservez vos places facilement.
                    </p>
                </article>

                <article class="bg-white p-8 rounded-2xl border border-slate-200">
                    <div class="text-3xl mb-4">🤝</div>
                    <h3 class="text-xl font-bold mb-3">Convivial</h3>
                    <p class="text-slate-500">
                        Rencontrez des personnes et partagez vos expériences.
                    </p>
                </article>
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="bg-slate-900 text-slate-400 py-8">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="font-bold text-white text-xl mb-2">CovoitGo</p>
            <p>© 2026 CovoitGo. Tous droits réservés.</p>
        </div>
    </footer>

</body>
</html>

<?php
require_once __DIR__ . '/../config/database.php';

include_once __DIR__ . '/../includes/footer.php';
include_once __DIR__ . '/../includes/header.php';
include_once __DIR__ . '/../includes/nav.php';

?>



    <!-- Contenu principal de la page -->
<main class="container mx-auto px-4 py-8 flex-grow" role="main">
    <header class="mb-8">
        <h1 class="text-4xl font-bold text-gray-800 mb-2">
            catalogue des produits
        </h1>
        <p class="text-gray-600">
            fruit et legume disponible 
        </p>
    </header>
    <section>
        <? if (empty($produit)): ?>
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                <p class="font-bold">Aucun produit disponible</p>
                <p>Le marché ne contient actuellement aucun produit.</p>
            </div>
        <? else: ?>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <?php foreach ($produit as $produits): ?>
                    <div class="bg-white rounded-lg shadow-md overflow-hidden">
                        <img src="<?= htmlspecialchars($produits['image_url']) ?>" alt="<?= htmlspecialchars($produits['nom']) ?>" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h2 class="text-xl font-bold text-gray-800 mb-2"><?= htmlspecialchars($produits['nom']) ?></h2>
                            <p class="text-gray-600 mb-4"><?= htmlspecialchars($produits['description']) ?></p>
                            <span class="text-lg font-semibold text-green-600"><?= number_format($produits['prix'], 2, ',', ' ') ?> €</span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <? endif; ?>
    </section>
    
</body>
</html>
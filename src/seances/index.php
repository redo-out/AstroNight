<?php
session_start();
require __DIR__ . '/../config/database.php';

$stmt = $pdo->query('SELECT * FROM seances ORDER BY date_seance ASC');
$seances = $stmt->fetchAll();

// Message flash (confirmation après ajout, modification, suppression)
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NightFlow — Own the Night</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
</head>

<body class="bg-[#080611] text-white font-['Inter'] selection:bg-purple-500">

    <!-- NAVBAR -->
    <header class="sticky top-0 z-50 bg-[#080611]/90 backdrop-blur-xl border-b border-purple-500/20">
        <nav class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap justify-between items-center gap-5">

            <a href="#" class="text-2xl font-black tracking-tighter">
                ✦ Night<span class="text-purple-400">Flow.</span>
            </a>

            <div class="hidden md:flex items-center gap-9 text-sm text-gray-400">
                <a href="#" class="text-white">Accueil</a>
                <a href="#programme" class="hover:text-purple-400 transition">Programme</a>
                <a href="#reservation" class="hover:text-purple-400 transition">Réservation</a>
                <a href="#admin" class="hover:text-purple-400 transition">Administration</a>
            </div>

            <a href="#reservation"
                class="bg-purple-600 hover:bg-purple-500 shadow-lg shadow-purple-600/30 px-5 py-3 rounded-xl text-sm font-bold transition">
                Réserver maintenant ↗
            </a>
        </nav>
    </header>
    <!-- HERO -->
    <section class="relative min-h-[590px] flex items-center overflow-hidden border-b border-purple-500/20">

        <div class="absolute inset-0">
            <img
                src="https://images.unsplash.com/photo-1519608487953-e999c86e7455?w=1800"
                class="w-full h-full object-cover opacity-30"
                alt="Night city skyline">

            <div class="absolute inset-0 bg-gradient-to-r from-[#080611] via-[#080611]/85 to-purple-950/20"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#080611] via-transparent to-transparent"></div>
        </div>

        <div class="relative max-w-7xl mx-auto px-6 py-24 w-full grid md:grid-cols-2 gap-12 items-center">

            <div>
                <span class="inline-flex items-center gap-2 bg-purple-500/10 border border-purple-500/30 rounded-full px-4 py-2 text-xs text-purple-300 font-semibold">
                    <span class="w-2 h-2 bg-purple-400 rounded-full"></span>
                    YOUR NIGHT. YOUR RULES.
                </span>

                <h1 class="text-5xl md:text-7xl font-black leading-[1.08] tracking-tight mt-8">
                    Des soirées<br>
                    qui vous<br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-purple-300 via-fuchsia-400 to-purple-600">
                        ressemblent.
                    </span>
                </h1>

                <p class="text-gray-400 mt-7 max-w-lg leading-7">
                    Découvrez des expériences uniques, explorez les séances
                    et créez votre propre programme pour une nuit inoubliable.
                </p>

                <div class="flex flex-wrap items-center gap-5 mt-9">
                    <a href="#programme"
                        class="bg-purple-600 hover:bg-purple-500 shadow-xl shadow-purple-600/40 px-7 py-4 rounded-xl font-bold transition hover:-translate-y-1">
                        Explorer le programme →
                    </a>

                    <a href="#reservation" class="text-gray-300 hover:text-white text-sm">
                        ✦ Ma réservation
                    </a>
                </div>

                <div class="flex gap-10 mt-12">
                    <div>
                        <h3 class="text-3xl font-black text-purple-300">12+</h3>
                        <p class="text-xs text-gray-500 mt-1">Séances</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-purple-300">05</h3>
                        <p class="text-xs text-gray-500 mt-1">Activités</p>
                    </div>
                    <div>
                        <h3 class="text-3xl font-black text-purple-300">∞</h3>
                        <p class="text-xs text-gray-500 mt-1">Possibilités</p>
                    </div>
                </div>
            </div>

            <!-- HERO FEATURE CARD -->
            <div class="hidden md:block">
                <div class="max-w-sm ml-auto bg-[#130d23]/80 backdrop-blur-xl border border-purple-400/30 rounded-3xl p-7 shadow-2xl shadow-purple-900/40 rotate-2 hover:rotate-0 transition duration-500">

                    <div class="flex justify-between items-center">
                        <span class="text-xs text-purple-300 font-bold tracking-widest">TON EXPÉRIENCE</span>
                        <span class="text-2xl text-purple-400">✦</span>
                    </div>

                    <img
                        src="https://images.unsplash.com/photo-1470229722913-7c0e2dbbafd3?w=800"
                        alt="Concert lights"
                        class="w-full h-44 object-cover rounded-2xl mt-6">

                    <h3 class="text-2xl font-bold mt-5">Make tonight count.</h3>
                    <p class="text-gray-400 text-sm mt-2">
                        Une sélection d'activités pour transformer une soirée ordinaire en souvenir.
                    </p>

                    <div class="border-t border-purple-500/20 mt-6 pt-5 flex justify-between">
                        <span class="text-gray-400 text-xs">L'expérience commence ici</span>
                        <span class="text-purple-300 text-xs font-bold">NIGHTFLOW ✦</span>
                    </div>
                </div>
            </div>

        </div>
    </section>
<!-- PROGRAMME -->
    <main>
        <section id="programme" class="max-w-7xl mx-auto px-6 py-24">

            <div class="flex flex-wrap justify-between items-end gap-5 mb-10">
                <div>
                    <p class="text-purple-400 text-xs font-bold tracking-[4px]">01 — DISCOVER</p>
                    <h2 class="text-4xl md:text-5xl font-black mt-3 tracking-tight">
                        Notre <span class="text-purple-400">programme.</span>
                    </h2>
                    <p class="text-gray-500 mt-3">Choisissez votre prochaine expérience.</p>
                </div>

                <span class="text-xs text-purple-300 border border-purple-500/30 bg-purple-500/10 px-4 py-2 rounded-full">
                    ✦ Programme disponible
                </span>
            </div>

            <!-- SEARCH AND FILTER -->
            <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-4 flex flex-wrap gap-3 mb-10">

                <input type="search" placeholder="⌕ Rechercher une séance..."
                    class="flex-1 min-w-48 bg-[#0b0915] border border-white/10 rounded-xl px-4 py-3 text-sm outline-none focus:border-purple-500">

                <select class="flex-1 min-w-36 bg-[#0b0915] border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300">
                    <option>Toutes les activités</option>
                    <option>Musique</option>
                    <option>Danse</option>
                    <option>Jeux</option>
                    <option>Sport</option>
                </select>

                <select class="flex-1 min-w-36 bg-[#0b0915] border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300">
                    <option>Tous les niveaux</option>
                    <option>Débutant</option>
                    <option>Intermédiaire</option>
                    <option>Avancé</option>
                </select>

                <select class="flex-1 min-w-32 bg-[#0b0915] border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300">
                    <option>Tous les âges</option>
                    <option>18+</option>
                    <option>21+</option>
                </select>

                <button class="bg-purple-600 hover:bg-purple-500 px-6 py-3 rounded-xl text-sm font-bold shadow-lg shadow-purple-600/20">
                    ⚲ Filtrer
                </button>
	         </div>
        </section>
		<!-- carts -->
		<?php if ($flash): ?>
			<p class="message"><?= htmlspecialchars($flash) ?></p>
		<?php endif; ?>
		<a href="create.php" class="bg-purple-600 hover:bg-purple-500 shadow-xl shadow-purple-600/40 px-7 py-4 rounded-xl font-bold transition hover:-translate-y-1 flex ">+ Ajouter une seance</a>
		<?php if (empty($seances)): ?>
			<p>Aucune seance pour le moment.</p>
		<?php else: ?>
                  <div class="grid max-w-7xl mx-auto px-6 py-24 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                    <?php
            $images = array("https://images.unsplash.com/photo-1533294455009-a77b7557d2d1?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D", "https://images.unsplash.com/photo-1504333638930-c8787321eee0?q=80&w=1170&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D", "https://images.unsplash.com/photo-1761232007393-413514e712de?q=80&w=1074&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D", "https://images.unsplash.com/photo-1653089116335-137ea51598a9?q=80&w=1064&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=NHwxMjA3fDA%3D"); ?>
                <?php foreach ($seances as $s): ?>
                <?php shuffle($images); ?>
                <article class="group bg-[#120e20] border border-purple-500/20 rounded-2xl overflow-hidden hover:border-purple-400 hover:-translate-y-2 transition duration-300">

                    	<div class="relative h-52 overflow-hidden">
                        	<img src= <?= $images[0] ?>
                            	alt="Music concert"
                            	class="w-full h-full object-cover group-hover:scale-110 transition duration-700">

                        	<div class="absolute inset-0 bg-gradient-to-t from-[#120e20] via-transparent to-black/20"></div>

                        	<span class="absolute top-4 left-4 bg-black/70 backdrop-blur-md px-3 py-2 rounded-full text-xs">
                            	<?= htmlspecialchars($s['niveau']) ?>
                        	</span>

                        	<span class="absolute top-4 right-4 text-xl text-purple-500"><?= htmlspecialchars($s['capacite']) ?></span>
                    	</div>

                    	<div class="p-5">
                        	<p class="text-purple-400 text-xs font-semibold">◷ <?= htmlspecialchars($s['date_seance']) ?></p>
                        	<h3 class="font-bold text-lg mt-2"><?= htmlspecialchars($s['titre']) ?></h3>
                        	<p class="text-gray-500 text-xs leading-5 mt-2"><?= htmlspecialchars($s['description']) ?></p>

                        	<div class="flex gap-2 mt-4">
                            	<span class="bg-purple-500/10 text-purple-300 px-3 py-1 rounded-full text-xs"><span class="text-xs text-gray-400">AGE: </span><?= htmlspecialchars($s['age_minimum']) ?></span>
                            	<!-- <span class="bg-purple-500/10 text-purple-300 px-3 py-1 rounded-full text-xs"></span> -->
                        	</div>

                        	<div class="border-t border-white/10 mt-5 pt-4 flex justify-between items-center">
                            	<span class="text-xl font-black"><?= htmlspecialchars($s['prix']) ?> <span class="text-xs text-gray-400">DH</span></span>
                            	<a href="#reservation" class="bg-purple-600 hover:bg-purple-500 px-4 py-3 rounded-xl text-xs font-bold">
                                	Reserver
				</a>
				<a href="edit.php?id=<?= (int) $s['id'] ?>"  class="bg-green-600 hover:bg-green-500 px-4 py-3 rounded-xl text-xs font-bold">Modifier</a>
				<a href="delete.php?id=<?= (int) $s['id'] ?>" class="bg-red-600 hover:bg-red-500 px-4 py-3 rounded-xl text-xs font-bold">Deleter</a>
            </div>
		</article>
		<?php endforeach; ?>
    </main>
		<?php endif; ?>
                <!-- RESERVATION -->
        <section id="reservation" class="bg-gradient-to-b from-[#0d0919] to-[#100a1e] border-y border-purple-500/20">

            <div class="max-w-7xl mx-auto px-6 py-24">

                <div class="mb-12">
                    <p class="text-purple-400 text-xs font-bold tracking-[4px]">02 — YOUR SELECTION</p>
                    <h2 class="text-4xl font-black mt-3">Ma <span class="text-purple-400">réservation.</span></h2>
                    <p class="text-gray-500 mt-3">Tout ce qu'il faut pour préparer votre soirée.</p>
                </div>

                <div class="grid lg:grid-cols-3 gap-8">

                    <!-- SELECTED ITEMS -->
                    <div class="lg:col-span-2 space-y-4">

                        <div class="bg-[#151021] border border-purple-500/20 rounded-2xl p-5 flex flex-wrap items-center gap-5">

                            <img src="https://images.unsplash.com/photo-1501386761578-eac5c94b800a?w=200"
                                class="w-20 h-20 object-cover rounded-xl" alt="Music">

                            <div class="flex-1 min-w-32">
                                <h3 class="font-bold">Live Music Night</h3>
                                <p class="text-gray-500 text-xs mt-2">80 DH / séance</p>
                            </div>

                            <div class="flex items-center gap-3 bg-[#0b0915] rounded-xl p-2">
                                <button class="text-gray-400 px-2">−</button>
                                <span class="font-bold">1</span>
                                <button class="text-purple-400 px-2">+</button>
                            </div>

                            <strong>80 DH</strong>
                            <button class="text-red-400">✕</button>
                        </div>

                        <div class="bg-[#151021] border border-purple-500/20 rounded-2xl p-5 flex flex-wrap items-center gap-5">

                            <img src="https://images.unsplash.com/photo-1508700115892-45ecd05ae2ad?w=200"
                                class="w-20 h-20 object-cover rounded-xl" alt="Dance">

                            <div class="flex-1 min-w-32">
                                <h3 class="font-bold">Dance Experience</h3>
                                <p class="text-gray-500 text-xs mt-2">100 DH / séance</p>
                            </div>

                            <div class="flex items-center gap-3 bg-[#0b0915] rounded-xl p-2">
                                <button class="text-gray-400 px-2">−</button>
                                <span class="font-bold">2</span>
                                <button class="text-purple-400 px-2">+</button>
                            </div>

                            <strong>200 DH</strong>
                            <button class="text-red-400">✕</button>
                        </div>

                        <div class="border border-dashed border-purple-500/30 rounded-2xl p-6 text-center text-gray-500 text-sm">
                            ✦ Continuez à explorer pour ajouter d'autres expériences.
                            <br>
                            <a href="#programme" class="text-purple-400 inline-block mt-3">Voir le programme →</a>
                        </div>
                    </div>

                    <!-- TOTAL -->
                    <aside class="bg-[#171027] border border-purple-500/30 rounded-2xl p-7 h-fit shadow-xl shadow-purple-950/20">

                        <div class="flex justify-between items-center mb-8">
                            <h3 class="text-xl font-bold">Résumé</h3>
                            <span class="bg-purple-500/20 text-purple-300 text-xs px-3 py-2 rounded-full">3 articles</span>
                        </div>

                        <div class="space-y-5 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-400">Séances sélectionnées</span>
                                <strong>3</strong>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Sous-total</span>
                                <strong>280 DH</strong>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-400">Frais supplémentaires</span>
                                <strong>0 DH</strong>
                            </div>
                        </div>

                        <div class="border-t border-purple-500/20 mt-7 pt-7 flex justify-between items-center">
                            <span class="font-bold">Total</span>
                            <span class="text-3xl font-black text-purple-400">280 DH</span>
                        </div>

                        <button class="w-full mt-8 bg-gradient-to-r from-purple-600 to-fuchsia-600 hover:from-purple-500 hover:to-fuchsia-500 rounded-xl py-4 font-bold shadow-lg shadow-purple-600/20">
                            ✓ Confirmer la réservation
                        </button>

                        <p class="text-center text-gray-500 text-xs mt-5">
                            🔒 Votre sélection est conservée durant la navigation.
                        </p>
                    </aside>

                </div>
            </div>
        </section>

        <!-- ADMIN -->
        <section id="admin" class="max-w-7xl mx-auto px-6 py-24">

            <div class="flex flex-wrap justify-between items-end gap-5 mb-12">
                <div>
                    <p class="text-purple-400 text-xs font-bold tracking-[4px]">03 — CONTROL CENTER</p>
                    <h2 class="text-4xl font-black mt-3">Espace <span class="text-purple-400">animateur.</span></h2>
                    <p class="text-gray-500 mt-3">Gérez vos activités et gardez le programme à jour.</p>
                </div>

                <span class="text-green-400 text-xs bg-green-500/10 border border-green-500/20 px-4 py-2 rounded-full">
                    ● Système opérationnel
                </span>
            </div>

            <!-- STATS -->
            <div class="grid sm:grid-cols-3 gap-5 mb-8">

                <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7 hover:border-purple-400 transition">
                    <span class="text-gray-500 text-sm">Types d'activité</span>
                    <h3 class="text-4xl font-black text-purple-400 mt-4">05</h3>
                    <p class="text-gray-600 text-xs mt-2">Activités disponibles</p>
                </div>

                <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7 hover:border-purple-400 transition">
                    <span class="text-gray-500 text-sm">Tags</span>
                    <h3 class="text-4xl font-black text-purple-400 mt-4">12</h3>
                    <p class="text-gray-600 text-xs mt-2">Tags enregistrés</p>
                </div>

                <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7 hover:border-purple-400 transition">
                    <span class="text-gray-500 text-sm">Séances</span>
                    <h3 class="text-4xl font-black text-purple-400 mt-4">24</h3>
                    <p class="text-gray-600 text-xs mt-2">Séances programmées</p>
                </div>

            </div>

            <!-- MANAGEMENT -->
            <div class="grid md:grid-cols-2 gap-6 mb-6">

                <!-- ACTIVITIES -->
                <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7">

                    <div class="flex justify-between items-center mb-7">
                        <h3 class="text-lg font-bold">Types d'activité</h3>
                        <button class="bg-purple-600 hover:bg-purple-500 px-4 py-2 rounded-lg text-xs font-bold">
                            + Ajouter
                        </button>
                    </div>

                    <div class="space-y-2">
                        <div class="flex justify-between items-center border-b border-white/5 py-4 text-sm">
                            <span>♫ Musique</span>
                            <span class="text-purple-400">✎　<span class="text-red-400">✕</span></span>
                        </div>

                        <div class="flex justify-between items-center border-b border-white/5 py-4 text-sm">
                            <span>✧ Danse</span>
                            <span class="text-purple-400">✎　<span class="text-red-400">✕</span></span>
                        </div>

                        <div class="flex justify-between items-center border-b border-white/5 py-4 text-sm">
                            <span>♟ Jeux</span>
                            <span class="text-purple-400">✎　<span class="text-red-400">✕</span></span>
                        </div>

                        <div class="flex justify-between items-center py-4 text-sm">
                            <span>⚡ Sport</span>
                            <span class="text-purple-400">✎　<span class="text-red-400">✕</span></span>
                        </div>
                    </div>
                </div>

                <!-- TAG MANAGEMENT -->
                <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7">

                    <div class="flex justify-between items-center mb-7">
                        <h3 class="text-lg font-bold">Gestion des tags</h3>
                        <button class="bg-purple-600 hover:bg-purple-500 px-4 py-2 rounded-lg text-xs font-bold">
                            + Ajouter
                        </button>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">Débutant</span>
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">Avancé</span>
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">18+</span>
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">21+</span>
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">Intermédiaire</span>
                        <span class="bg-purple-500/10 border border-purple-500/20 text-purple-300 px-4 py-3 rounded-xl text-xs">Ambiance</span>
                    </div>

                    <p class="text-gray-600 text-xs mt-8">
                        Les tags permettent de classifier les séances.
                    </p>
                </div>
            </div>

            <!-- SESSION TABLE -->
            <div class="bg-[#120e20] border border-purple-500/20 rounded-2xl p-7">

                <div class="flex flex-wrap justify-between items-center gap-4 mb-7">
                    <div>
                        <h3 class="text-lg font-bold">Gestion des séances</h3>
                        <p class="text-gray-500 text-xs mt-2">Maintenez votre programme à jour.</p>
                    </div>

                    <button class="bg-purple-600 hover:bg-purple-500 px-5 py-3 rounded-xl text-xs font-bold">
                        + Nouvelle séance
                    </button>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left min-w-[650px]">
                        <thead>
                            <tr class="text-gray-500 text-xs border-b border-white/10">
                                <th class="p-4">Séance</th>
                                <th class="p-4">Activité</th>
                                <th class="p-4">Horaire</th>
                                <th class="p-4">Statut</th>
                                <th class="p-4">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="text-sm">
                            <tr class="border-b border-white/5">
                                <td class="p-4 font-semibold">Live Music Night</td>
                                <td class="p-4 text-gray-400">Musique</td>
                                <td class="p-4 text-gray-400">20:00</td>
                                <td class="p-4">
                                    <span class="bg-green-500/10 text-green-400 px-3 py-2 rounded-full text-xs">Active</span>
                                </td>
                                <td class="p-4 text-purple-400">✎　<span class="text-red-400">✕</span></td>
                            </tr>

                            <tr class="border-b border-white/5">
                                <td class="p-4 font-semibold">Dance Experience</td>
                                <td class="p-4 text-gray-400">Danse</td>
                                <td class="p-4 text-gray-400">21:00</td>
                                <td class="p-4">
                                    <span class="bg-green-500/10 text-green-400 px-3 py-2 rounded-full text-xs">Active</span>
                                </td>
                                <td class="p-4 text-purple-400">✎　<span class="text-red-400">✕</span></td>
                            </tr>

                            <tr>
                                <td class="p-4 font-semibold">Game Zone</td>
                                <td class="p-4 text-gray-400">Jeux</td>
                                <td class="p-4 text-gray-400">19:30</td>
                                <td class="p-4">
                                    <span class="bg-yellow-500/10 text-yellow-400 px-3 py-2 rounded-full text-xs">En attente</span>
                                </td>
                                <td class="p-4 text-purple-400">✎　<span class="text-red-400">✕</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- VALIDATION -->
            <div class="grid md:grid-cols-2 gap-5 mt-6">

                <div class="bg-green-500/5 border border-green-500/20 rounded-2xl p-5 flex gap-4">
                    <span class="text-green-400 text-2xl">✓</span>
                    <div>
                        <h4 class="text-green-400 font-bold text-sm">Opération réussie</h4>
                        <p class="text-gray-500 text-xs mt-2">Les informations ont été enregistrées avec succès.</p>
                    </div>
                </div>

                <div class="bg-red-500/5 border border-red-500/20 rounded-2xl p-5 flex gap-4">
                    <span class="text-red-400 text-2xl">!</span>
                    <div>
                        <h4 class="text-red-400 font-bold text-sm">Erreur de validation</h4>
                        <p class="text-gray-500 text-xs mt-2">Veuillez vérifier les informations saisies.</p>
                    </div>
                </div>

            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="border-t border-purple-500/20 bg-[#0c0818]">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-wrap justify-between items-center gap-6">

            <div>
                <a href="#" class="text-2xl font-black">
                    ✦ Night<span class="text-purple-400">Flow.</span>
                </a>
                <p class="text-gray-600 text-xs mt-2">Own the night. Create memories.</p>
            </div>

            <p class="text-gray-600 text-xs">© 2026 NightFlow. Tous droits réservés.</p>

            <a href="#" class="text-purple-400 text-sm hover:text-purple-300">
                Retour en haut ↑
            </a>

        </div>
    </footer>
</body>
</html>

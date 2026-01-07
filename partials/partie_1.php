<!-- =================================================================== -->
<!-- PARTIE 1 : CONCEVOIR UNE BASE DE DONNÉES -->
<!-- =================================================================== -->
<h2 class="text-3xl font-bold text-gray-800 border-b-2 border-gray-200 pb-2 mb-6">Partie 1 : Concevoir une base de données</h2>

<!-- ========== SECTION A : ANALYSER LE CAHIER DES CHARGES ========== -->
<section id="analyser-cdc" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-blue-600 text-white font-bold py-1 px-3 rounded">A</span>
        <h3 class="text-2xl font-semibold text-blue-800">Analyser le cahier des charges</h3>
    </div>

    <!-- 1. Introduction et Système d'Information -->
    <div class="mb-10">
        <h4 class="text-xl font-bold text-gray-800 mb-4 border-l-4 border-blue-500 pl-3">1. Introduction et Système d'Information</h4>
        
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6 text-justify">
            <p class="text-gray-700 mb-4">
                Dans chaque organisation, une quantité importante d'informations est échangée afin d'assurer le bon fonctionnement de cette organisation ainsi que la communication avec son environnement. 
                Ces informations ont pour but d'être utilisables dans les activités opérationnelles quotidiennes ou encore dans la prise de décision.
            </p>
            <p class="text-gray-700 font-medium">
                Ces informations doivent être bien organisées et stockées. Il est donc nécessaire pour chaque organisme d'avoir une structure fonctionnelle et technique de gestion de l'information.
            </p>
        </div>

        <div class="bg-blue-50 p-6 rounded-lg border border-blue-100 mb-8">
            <h5 class="text-lg font-bold text-blue-900 mb-3">Le Système d'Information (SI)</h5>
            <p class="text-gray-800 mb-4">
                Le système d'information représente l'ensemble des éléments participants aux activités d'acquérir, de stocker, de traiter et de communiquer les informations au sein d'une organisation.
            </p>
            
            <h6 class="font-semibold text-blue-800 mb-3 underline">Il se compose des acteurs suivants :</h6>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-4 rounded shadow-sm">
                    <div class="flex items-center mb-2">
                        <div class="bg-indigo-100 p-2 rounded-full mr-3 text-indigo-600">👤</div>
                        <span class="font-bold text-gray-800">Les individus</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        En plus des spécialistes des SI chargés de la conception, la mise en œuvre et la gestion du SI, cette catégorie comprend aussi les personnes qui utilisent ce dernier pour acquérir, communiquer, stocker ou traiter des informations.
                    </p>
                </div>
                <div class="bg-white p-4 rounded shadow-sm">
                    <div class="flex items-center mb-2">
                        <div class="bg-indigo-100 p-2 rounded-full mr-3 text-indigo-600">💻</div>
                        <span class="font-bold text-gray-800">Le matériel</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Il s'agit de tout dispositif physique permettant d'émettre, manipuler ou stocker l'information.
                    </p>
                </div>
                <div class="bg-white p-4 rounded shadow-sm">
                    <div class="flex items-center mb-2">
                        <div class="bg-indigo-100 p-2 rounded-full mr-3 text-indigo-600">⚙️</div>
                        <span class="font-bold text-gray-800">Les logiciels et les procédures</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Ce sont les programmes qui sont nécessaires au fonctionnement du SI ainsi que les procédures qui gèrent les traitements manuels et automatisés.
                    </p>
                </div>
                <div class="bg-white p-4 rounded shadow-sm">
                    <div class="flex items-center mb-2">
                        <div class="bg-indigo-100 p-2 rounded-full mr-3 text-indigo-600">📊</div>
                        <span class="font-bold text-gray-800">Les données</span>
                    </div>
                    <p class="text-sm text-gray-600">
                        Elles constituent la matière première des traitements, qu'elles soient saisies, déduites ou calculées.
                    </p>
                </div>
            </div>
            
            <div class="mt-6 p-4 bg-teal-50 border-l-4 border-teal-500 text-teal-900 text-sm">
                Dans le cadre d'un système d'information, un <strong>projet informatique</strong> a pour objectif de construire une application informatique (logiciel et base de données) qui va servir comme un support informatisé, inclus dans un système d'information organisationnel.
            </div>
        </div>
    </div>

    <!-- 2. Le Projet Informatique -->
    <div class="mb-10">
        <h4 class="text-xl font-bold text-gray-800 mb-4 border-l-4 border-blue-500 pl-3">2. Définitions : Un projet informatique</h4>
        <p class="text-gray-700 mb-4">
            Un projet informatique est un projet dont les livrables sont des outils ou services informatiques (logiciels, systèmes d'information, sites web, etc.). Il s'agit de projets généralement complexes, principalement dû à la grande diversité des intervenants (techniciens, responsables métier, marketeurs, gestionnaires, etc.) ainsi qu'à la difficulté de définir toutes les exigences.
        </p>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
                <h5 class="font-bold text-gray-800">Le processus de développement (5 phases)</h5>
            </div>
            <div class="divide-y divide-gray-100">
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mt-1">Phase 1</span>
                        <div class="ml-4">
                            <h6 class="font-bold text-gray-800">Elaboration du schéma directeur</h6>
                            <p class="text-gray-600 text-sm mt-1">Il s'agit d'une étude globale du système d'information à construire. Le but de cette étape est de réaliser le schéma directeur ainsi que le plan de développement informatique.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mt-1">Phase 2</span>
                        <div class="ml-4">
                            <h6 class="font-bold text-gray-800">Etude préalable</h6>
                            <p class="text-gray-600 text-sm mt-1">Il s'agit d'une étude critique de l'existant et de la définition des objectifs du nouveau système. Le but de cette étape est de produire un dossier d'étude et la prise de décision du choix de la solution.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mt-1">Phase 3</span>
                        <div class="ml-4">
                            <h6 class="font-bold text-gray-800">Etude détaillée</h6>
                            <p class="text-gray-600 text-sm mt-1">Il s'agit de fournir avec précision la description de la solution souhaitée : Définir logiquement les données et les traitements informatiques, les interfaces, le matériel, etc. et construire le planning de réalisation. Le but est de produire un <strong>cahier de charges fonctionnel et technique</strong>.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mt-1">Phase 4</span>
                        <div class="ml-4">
                            <h6 class="font-bold text-gray-800">Réalisation</h6>
                            <p class="text-gray-600 text-sm mt-1">Il consiste à la production du logiciel, l'implantation des bases de données et la mise en place de la solution.</p>
                        </div>
                    </div>
                </div>
                <div class="p-6 hover:bg-gray-50 transition">
                    <div class="flex items-start">
                        <span class="flex-shrink-0 bg-blue-100 text-blue-800 text-xs font-bold px-3 py-1 rounded-full mt-1">Phase 5</span>
                        <div class="ml-4">
                            <h6 class="font-bold text-gray-800">Mise en œuvre de la solution et maintenance</h6>
                            <p class="text-gray-600 text-sm mt-1">Adapter la solution aux évolutions de l'environnement.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION B : LE CAHIER DES CHARGES ========== -->
<section id="cahier-charges" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-blue-600 text-white font-bold py-1 px-3 rounded">B</span>
        <h3 class="text-2xl font-semibold text-blue-800">Le Cahier des Charges</h3>
    </div>

    <!-- Définition -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <p class="text-gray-700 mb-4">
            Le cahier de charges est un document essentiel à l'élaboration et la réalisation d'un projet. Il s'agit du document sur lequel les développeurs se basent pour concevoir et implémenter une base de données.
        </p>
        <p class="text-gray-700 mb-4">Il présente une description détaillée du besoin des utilisateurs à savoir :</p>
        <ul class="list-disc ml-6 text-gray-700 space-y-1 mb-6">
            <li>Le contexte général</li>
            <li>L'objectif du projet</li>
            <li>Les fonctionnalités attendues</li>
            <li>Les flux d'information et les processus métier</li>
            <li>Les règles de gestions des données</li>
        </ul>

        <div class="grid md:grid-cols-2 gap-6">
            <div class="bg-gray-50 p-5 rounded border-l-4 border-gray-500">
                <h5 class="text-gray-900 font-bold mb-2">Le cahier de charges technique (CDCT)</h5>
                <p class="text-sm text-gray-600 text-justify">
                    Il contient les exigences et contraintes techniques, économiques, industrielles, environnementales et matérielles d'un projet. Il sert à définir l'environnement technique : Architecture technique, les outils à utiliser, les technologies...
                </p>
            </div>
            <div class="bg-indigo-50 p-5 rounded border-l-4 border-indigo-500">
                <h5 class="text-indigo-900 font-bold mb-2">Le cahier de charges fonctionnel (CDCF)</h5>
                <p class="text-sm text-indigo-800 text-justify">
                    Il décrit la structure, les besoins et les fonctionnalités attendues du maître d'ouvrage. Il contient les informations qui permettent d'adresser les exigences liées au projet en précisant les conditions de réalisation. Le CDCF doit comporter assez de détails pour être compréhensible par tous les acteurs.
                </p>
            </div>
        </div>
    </div>

    <!-- Structure d'un CDC -->
    <div class="mb-12">
        <h4 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">La structure d'un cahier de charges</h4>
        
        <div class="space-y-8">
            <!-- 1. Contexte -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <div class="text-4xl font-black text-gray-200">01</div>
                    <h5 class="text-lg font-bold text-gray-800">Contexte et présentation du projet</h5>
                </div>
                <div class="md:w-2/3 bg-white p-5 rounded shadow-sm border">
                    <p class="text-sm text-gray-600 mb-3">On commence par présenter l'entreprise et l'importance du projet dans son plan stratégique. On définit aussi les acteurs cibles, les objectifs et le périmètre du projet. Cette partie contient aussi la description de l'existant.</p>
                    <div class="bg-green-50 p-4 rounded text-sm">
                        <strong class="text-green-800 block mb-1">Exemple : Hopital SantéPro</strong>
                        <ul class="list-none space-y-2 text-green-700">
                            <li><span class="font-semibold">Entreprise :</span> Le groupe se compose de 4 hôpitaux. Sa mission est de fournir des services de santé pour les habitants de la région.</li>
                            <li><span class="font-semibold">Projet :</span> Refonte du SI hospitalier pour augmenter la productivité, collecter plus d'infos et minimiser l'attente des patients.</li>
                            <li><span class="font-semibold">Périmètre :</span> Utilisé par les différents hôpitaux (>2000 utilisateurs journaliers).</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- 2. Graphique -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <div class="text-4xl font-black text-gray-200">02</div>
                    <h5 class="text-lg font-bold text-gray-800">Description graphique et ergonomique</h5>
                </div>
                <div class="md:w-2/3 bg-white p-5 rounded shadow-sm border">
                    <p class="text-sm text-gray-600">On y décrit la charte graphique ainsi que tous les éléments graphiques et ergonomiques exigés (logo, typographie, couleurs, illustrations...).</p>
                </div>
            </div>

            <!-- 3. Fonctionnelle -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <div class="text-4xl font-black text-gray-200">03</div>
                    <h5 class="text-lg font-bold text-gray-800">Description fonctionnelle et technique</h5>
                </div>
                <div class="md:w-2/3 bg-white p-5 rounded shadow-sm border">
                    <p class="text-sm text-gray-600 mb-3">Cette étape décrit les spécifications techniques et fonctionnelles des livrables.</p>
                    <ul class="text-sm text-gray-500 list-disc ml-4">
                        <li>Plateforme technique</li>
                        <li>Technologies de développement</li>
                        <li>Sécurité</li>
                        <li>Données à collecter</li>
                        <li>Règles de gestion</li>
                    </ul>
                </div>
            </div>

            <!-- 4. Résultats -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <div class="text-4xl font-black text-gray-200">04</div>
                    <h5 class="text-lg font-bold text-gray-800">Définition des résultats attendus</h5>
                </div>
                <div class="md:w-2/3 bg-white p-5 rounded shadow-sm border">
                    <p class="text-sm text-gray-600 mb-3">On présente dans ce stade toutes les prestations attendues à la fin du projet ainsi que les délais de livraison.</p>
                    <div class="text-xs text-gray-500 font-mono bg-gray-50 p-2 rounded">Exemples : Exécutables / packages, Serveur web configuré et installé...</div>
                </div>
            </div>

            <!-- 5. Budget -->
            <div class="flex flex-col md:flex-row gap-6">
                <div class="md:w-1/3">
                    <div class="text-4xl font-black text-gray-200">05</div>
                    <h5 class="text-lg font-bold text-gray-800">Budgétisation et fixation des délais</h5>
                </div>
                <div class="md:w-2/3 bg-white p-5 rounded shadow-sm border">
                    <p class="text-sm text-gray-600 mb-3">Cette phase concerne l'estimation du budget global permettant d'aiguiller les potentiels prestataires pour la réalisation de leurs devis.</p>
                    <div class="text-xs text-gray-500 font-mono bg-gray-50 p-2 rounded">Exemples : Délai de 200 jours ouvrables, Budget de 1M Dirhams.</div>
                </div>
            </div>
        </div>
    </div>
    <!-- EXERCICE -->
    <div class="mt-8 bg-white border-l-4 border-indigo-500 rounded-r-lg shadow-sm overflow-hidden">
        <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <h5 class="font-bold text-indigo-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Exercice d'application
            </h5>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Testez-vous</span>
        </div>
        <div class="p-5">
            <p class="text-gray-700 mb-4 font-medium">Parmi les éléments suivants, lequel appartient spécifiquement au <strong>Cahier des Charges Fonctionnel (CDCF)</strong> ?</p>
            <div class="text-sm">
                 <ul class="space-y-2 mb-4 text-gray-600 ml-4 list-[upper-alpha]">
                    <li>L'architecture serveur (Linux/Windows)</li>
                    <li>Le diagramme des cas d'utilisation (Besoins utilisateurs)</li>
                    <li>Le choix du langage de programmation (PHP/Java)</li>
                 </ul>
            </div>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : B</strong> (Le diagramme des cas d'utilisation).
                    <br><span class="text-xs mt-1 block">Le CDCF décrit le <strong>QUOI</strong> (besoins métier), tandis que le CDCT décrit le <strong>COMMENT</strong> (solutions techniques comme les serveurs ou langages).</span>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- ========== SECTION C : PÉRIMÈTRE DU PROJET ========== -->
<section id="perimetre" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-blue-600 text-white font-bold py-1 px-3 rounded">C</span>
        <h3 class="text-2xl font-semibold text-blue-800">Description des limites et Périmètre du projet</h3>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <h4 class="text-lg font-bold text-gray-800 mb-4">Description des limites</h4>
        <p class="text-gray-700 mb-4">Le cahier de charges représente les attentes, les besoins et les contraintes du client. En procédant à sa lecture, il faut définir :</p>
        <ul class="list-disc ml-6 text-gray-700 space-y-1 mb-4">
            <li>Le contexte du projet.</li>
            <li>L'ensemble des données que le système est supposé gérer et stocker.</li>
            <li>Les conditions et règles de gestion exprimées.</li>
        </ul>
        <div class="bg-red-50 p-4 rounded text-red-900 text-sm font-semibold">
            Il faut répondre à ces questions : Quels sont les éléments de données cités ? Qui fait quoi ? A-t-on tout pris en compte ? Quand s'arrêter ?
        </div>
    </div>

    <div>
        <h4 class="text-lg font-bold text-gray-800 mb-6">Définir le périmètre : 4 Étapes Clés</h4>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Etape 1 -->
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-indigo-500">
                <h5 class="font-bold text-indigo-700 mb-2">1. Définir les buts</h5>
                <p class="text-sm text-gray-600 mb-3">Il s'agit des objectifs à réaliser par le biais du projet.</p>
                <div class="bg-gray-100 p-3 rounded text-xs text-gray-700">
                    <strong>Exemple (Centre de Formation) :</strong> Créer des formulaires d'inscriptions pour simplifier les processus, la prise en charge des étudiants et assurer l'accès aux infos de gestion.
                </div>
            </div>

            <!-- Etape 2 -->
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-indigo-500">
                <h5 class="font-bold text-indigo-700 mb-2">2. Définir les livrables</h5>
                <p class="text-sm text-gray-600 mb-3">Identifier les résultats attendus (choses tangibles) pour détecter les dérivées des objectifs.</p>
                <div class="bg-gray-100 p-3 rounded text-xs text-gray-700">
                    <strong>Exemple :</strong> Le formulaire informatisé ainsi que la base de données des inscriptions.
                </div>
            </div>

            <!-- Etape 3 -->
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-indigo-500">
                <h5 class="font-bold text-indigo-700 mb-2">3. Définir les tâches et activités</h5>
                <p class="text-sm text-gray-600 mb-3">Moyens permettant la création des livrables (livrables découpés en tâches).</p>
                <div class="bg-gray-100 p-3 rounded text-xs text-gray-700">
                    <strong>Exemple :</strong> Choisir/Rédiger un exemplaire du formulaire, Développer l'interface, Créer la BD pour stocker les infos.
                </div>
            </div>

            <!-- Etape 4 -->
            <div class="bg-white p-6 rounded-lg shadow border-t-4 border-indigo-500">
                <h5 class="font-bold text-indigo-700 mb-2">4. Définir les contraintes</h5>
                <ul class="text-sm text-gray-600 space-y-2 mb-3">
                    <li><strong>Budget/Coût :</strong> Ressources financières (Matériel, Humain...).</li>
                    <li><strong>Temps :</strong> Calendrier de livraison/Phases.</li>
                    <li><strong>Portée :</strong> Objectifs/Fonctionnalités/Tâches.</li>
                </ul>
                <div class="bg-gray-100 p-3 rounded text-xs text-gray-700">
                    <strong>Exemples :</strong> Projet bouclé en 6 mois, Budget max 50 000 DH.
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== SECTION D : ANALYSE DES DONNÉES ========== -->
<section id="analyse-donnees" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-blue-600 text-white font-bold py-1 px-3 rounded">D</span>
        <h3 class="text-2xl font-semibold text-blue-800">Analyse des données et de la situation</h3>
    </div>

    <!-- Introduction BD -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <h4 class="text-xl font-bold text-gray-800 mb-4">Introduction et Définition</h4>
        <p class="text-gray-700 mb-4">
            On inclut souvent dans un projet informatique : les bases de données et le système informatique comprenant les ressources, infrastructures réseau, applications et sécurité. L'élaboration des bases de données est un pilier du livrable.
        </p>
        <div class="bg-blue-600 text-white p-6 rounded-lg shadow-md text-center">
            <h5 class="text-2xl font-bold mb-2">Une Base de Données</h5>
            <p class="text-blue-100 text-lg">Est une structure permettant de stocker un grand nombre d'informations afin d'en faciliter l'utilisation.</p>
        </div>
        <div class="mt-6 grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
            <div class="bg-gray-50 p-3 rounded font-semibold text-gray-700 text-sm">Centraliser le stockage</div>
            <div class="bg-gray-50 p-3 rounded font-semibold text-gray-700 text-sm">Faciliter l'accès</div>
            <div class="bg-gray-50 p-3 rounded font-semibold text-gray-700 text-sm">Assurer la cohérence (modifications)</div>
            <div class="bg-gray-50 p-3 rounded font-semibold text-gray-700 text-sm">Garantir intégrité & confidentialité</div>
        </div>
    </div>

    <!-- Phases de conception -->
    <div class="mb-12">
        <h4 class="text-xl font-bold text-gray-800 mb-6 text-center">Les Phases de Conception d'une Base de Données</h4>
        
        <div class="relative">
            <!-- Connecting Line -->
            <div class="absolute top-1/2 left-0 w-full h-1 bg-gray-200 transform -translate-y-1/2 hidden md:block z-0"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 relative z-10">
                <div class="bg-white p-6 rounded-lg shadow-lg text-center border-t-4 border-red-500">
                    <div class="w-10 h-10 bg-red-500 text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4">1</div>
                    <h5 class="font-bold text-gray-800 mb-2">Analyse</h5>
                    <p class="text-xs text-gray-600">Analyse du cahier de charges et clarification du besoin client.</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-lg text-center border-t-4 border-orange-500">
                    <div class="w-10 h-10 bg-orange-500 text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4">2</div>
                    <h5 class="font-bold text-gray-800 mb-2">Conception (MCD)</h5>
                    <p class="text-xs text-gray-600">Modèle Conceptuel représentant tous les éléments nécessaires.</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-lg text-center border-t-4 border-yellow-500">
                    <div class="w-10 h-10 bg-yellow-500 text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4">3</div>
                    <h5 class="font-bold text-gray-800 mb-2">Traduction (MLD)</h5>
                    <p class="text-xs text-gray-600">Passage du conceptuel au Modèle Logique.</p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-lg text-center border-t-4 border-green-500">
                    <div class="w-10 h-10 bg-green-500 text-white rounded-full flex items-center justify-center font-bold mx-auto mb-4">4</div>
                    <h5 class="font-bold text-gray-800 mb-2">Implémentation</h5>
                    <p class="text-xs text-gray-600">Création physique de la base de données (Solution).</p>
                </div>
            </div>
        </div>
    </div>

    <!-- EXERCICE -->
    <div class="mt-8 bg-white border-l-4 border-indigo-500 rounded-r-lg shadow-sm overflow-hidden">
        <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <h5 class="font-bold text-indigo-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Exercice d'application
            </h5>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Testez-vous</span>
        </div>
        <div class="p-5">
            <p class="text-gray-700 mb-4 font-medium">Remettez ces étapes de conception d'une base de données dans l'ordre chronologique :</p>
            <div class="text-sm">
                 <ul class="space-y-2 mb-4 text-gray-600 ml-4 list-decimal">
                    <li>Implémentation (SQL)</li>
                    <li>Analyse du besoin</li>
                    <li>Modèle Logique (MLD)</li>
                    <li>Modèle Conceptuel (MCD)</li>
                 </ul>
            </div>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : 2 ➔ 4 ➔ 3 ➔ 1</strong>
                    <br><span class="text-xs mt-1 block">On commence toujours par l'<strong>Analyse</strong>, on dessine le concept (<strong>MCD</strong>), on le traduit en tables (<strong>MLD</strong>) et enfin on le code (<strong>SQL</strong>).</span>
                </div>
            </details>
        </div>
    </div>

 

    <!-- Exemple Complet -->
    <div id="exemple-pratique" class="bg-slate-50 p-8 rounded-xl border border-slate-200">
        <h3 class="text-2xl font-bold text-slate-800 mb-6 flex items-center">
            <span class="bg-slate-800 text-white p-2 rounded mr-3 text-lg">Exemple</span>
             Cahier de charges : Gestion d'un centre de formation
        </h3>

        <div class="grid md:grid-cols-2 gap-8 mb-8">
            <div class="prose text-sm text-gray-700">
                <h5 class="font-bold text-gray-900 border-b pb-2 mb-2">Le Besoin</h5>
                <p class="mb-2">Un centre de formation désire stocker et gérer des données concernant les étudiants et les formations dans lesquelles ils sont inscrits.</p>
                <p>Le travail demandé est la <strong>modélisation des données persistantes</strong> et la représentation sous forme tabulaire de ces données telles qu'elles seront stockées.</p>
                
                <h5 class="font-bold text-gray-900 border-b pb-2 mb-2 mt-4">Processus Métier</h5>
                <ul class="list-disc ml-5 space-y-1">
                    <li>Gérer les données des étudiants.</li>
                    <li>Gérer les formations et sessions.</li>
                    <li>Gérer les inscriptions (Choix formation, session, paiement).</li>
                </ul>
            </div>
            
            <div class="bg-white p-5 rounded shadow-sm border text-sm">
                <h5 class="font-bold text-indigo-700 mb-3">Définition des Données (Dictionnaire)</h5>
                <ul class="space-y-3">
                    <li class="flex items-start">
                        <span class="font-bold min-w-[80px] text-gray-800">Étudiant :</span>
                        <span class="text-gray-600">CIN (Identifiant), Nom, Prénom, Date de naissance, Adresse, Ville, Niveau scolaire.</span>
                    </li>
                    <li class="flex items-start">
                        <span class="font-bold min-w-[80px] text-gray-800">Inscription :</span>
                        <span class="text-gray-600">Remplissage fiche, Choix Formation, Choix Session, Type cours (Présentiel/Distance).</span>
                    </li>
                    <li class="flex items-start">
                        <span class="font-bold min-w-[80px] text-gray-800">Formation :</span>
                        <span class="text-gray-600">Code, Titre, Durée, Prix, Spécialités (Code, Nom).</span>
                    </li>
                    <li class="flex items-start">
                        <span class="font-bold min-w-[80px] text-gray-800">Session :</span>
                        <span class="text-gray-600">Date début, Date fin.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200 mb-8">
            <h4 class="font-bold text-yellow-900 mb-3">Règles de Gestion (Contraintes)</h4>
            <div class="grid md:grid-cols-2 gap-4 text-sm text-yellow-900">
                <ul class="list-disc ml-5 space-y-2">
                    <li>Un étudiant peut être inscrit dans plusieurs sessions de formations.</li>
                    <li>La formation peut se tenir en plusieurs sessions.</li>
                    <li>Un étudiant <strong>ne peut pas</strong> être inscrit à plusieurs sessions de la même formation.</li>
                </ul>
                <ul class="list-disc ml-5 space-y-2">
                    <li>Une formation n'est ouverte que si il y a <strong>plus de 10 étudiants</strong> inscrits.</li>
                    <li>Une formation peut faire partie de plusieurs spécialités.</li>
                </ul>
            </div>
        </div>

        <div>
            <h4 class="font-bold text-gray-800 mb-4">Vers la Modélisation (Tables/Entités)</h4>
            <p class="text-sm text-gray-600 mb-4">
                Les règles de gestion ainsi que les informations collectées permettent de définir les éléments de la base de données qu'on va construire, les relations entre ces éléments et aussi d'assurer l'intégrité (Exhaustivité, Exactitude, Cohérence).
            </p>
            <div class="flex flex-wrap gap-4 justify-center">
                <div class="bg-white px-6 py-3 rounded-lg shadow border-2 border-slate-200">
                    <span class="block font-bold text-slate-600 text-xs uppercase tracking-wide">Table</span>
                    <span class="font-bold text-xl text-indigo-600">ÉTUDIANT</span>
                    <span class="block text-xs text-gray-500 mt-1">Nom, Prénom, Adresse...</span>
                </div>
                <div class="bg-white px-6 py-3 rounded-lg shadow border-2 border-slate-200">
                    <span class="block font-bold text-slate-600 text-xs uppercase tracking-wide">Table</span>
                    <span class="font-bold text-xl text-indigo-600">FORMATION</span>
                    <span class="block text-xs text-gray-500 mt-1">Titre, Durée...</span>
                </div>
                <div class="bg-white px-6 py-3 rounded-lg shadow border-2 border-slate-200">
                    <span class="block font-bold text-slate-600 text-xs uppercase tracking-wide">Table</span>
                    <span class="font-bold text-xl text-indigo-600">SESSION</span>
                    <span class="block text-xs text-gray-500 mt-1">Code Formation, Date, Lieu...</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ========== 1. LES FORMES NORMALES ========== -->
<section id="formes-normales" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-teal-600 text-white font-bold py-1 px-3 rounded">1</span>
        <h3 class="text-2xl font-semibold text-teal-800">Les Formes Normales (Normalisation)</h3>
    </div>

    <!-- Intro & Clarification Entité vs Relation -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <h4 class="font-bold text-gray-800 mb-2">Pourquoi normaliser ?</h4>
        <p class="text-gray-700 text-justify mb-4">
            Le but est de découper vos données pour éviter les répétitions inutiles (redondances) et les erreurs de mise à jour.
        </p>
        
        <!-- FAQ Pédagogique -->
        <div class="bg-yellow-50 p-4 rounded-lg border-l-4 border-yellow-500 mb-4">
            <h5 class="font-bold text-yellow-900 text-sm mb-1 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                Question fréquente : On normalise les Entités ou les Tables ?
            </h5>
            <p class="text-yellow-800 text-sm leading-relaxed">
                Stricto sensu, la normalisation s'applique aux <strong>Relations</strong> (c'est-à-dire aux futures <strong>Tables</strong> de votre base de données).
                <br>Cependant, pour gagner du temps, on essaie d'appliquer ces règles dès la conception des <strong>Entités</strong> dans le MCD. Si vos entités sont bien conçues, vos tables seront naturellement normalisées !
            </p>
        </div>
    </div>

    <div class="space-y-8">
        
        <!-- 1FN : NOUVEAU DESIGN (BLEU) -->
        <div class="bg-blue-50 rounded-xl shadow-md border-2 border-blue-200 overflow-hidden relative">
             <div class="absolute top-0 right-0 bg-blue-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider">Étape 1</div>
             <div class="px-6 py-4 border-b border-blue-200 bg-blue-100/50 flex items-center">
                <div class="bg-blue-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">1</div>
                <h4 class="font-bold text-blue-900 text-lg">Première Forme Normale (1FN) : Pas de listes !</h4>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-sm mb-4">
                    <strong>La règle simple :</strong> Une case = Une seule information.
                    <br>Interdit de mettre une liste de choses (ex: plusieurs téléphones, plusieurs prénoms) dans une seule colonne.
                </p>

                <div class="bg-white rounded-lg border border-blue-200 p-4 shadow-sm grid md:grid-cols-2 gap-6">
                    <!-- Incorrect -->
                    <div class="bg-red-50 p-3 rounded border border-red-100">
                        <div class="text-red-600 font-bold text-xs uppercase mb-2 flex items-center"><span class="text-lg mr-2">❌</span> Incorrect</div>
                        <p class="text-xs text-gray-600 italic mb-2">Table ETUDIANT</p>
                        <table class="w-full text-xs bg-white border">
                            <tr class="bg-gray-100 border-b"><th class="p-1">Nom</th><th class="p-1 text-red-600">Tél</th></tr>
                            <tr><td class="p-1 border-r">Ali</td><td class="p-1 font-mono text-red-600">0611... , 0622...</td></tr>
                        </table>
                        <p class="text-red-500 text-[10px] mt-1">Deux numéros dans une case.</p>
                    </div>
                    <!-- Correct -->
                    <div class="bg-green-50 p-3 rounded border border-green-100">
                        <div class="text-green-600 font-bold text-xs uppercase mb-2 flex items-center"><span class="text-lg mr-2">✅</span> Correct</div>
                         <p class="text-xs text-gray-600 italic mb-2">Solution</p>
                         <p class="text-xs text-gray-700">Soit on duplique la ligne (bof), soit mieux : on crée une autre table <strong>TELEPHONES</strong> liée à l'étudiant.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2FN : NOUVEAU DESIGN (VERT) -->
        <div class="bg-green-50 rounded-xl shadow-md border-2 border-green-200 overflow-hidden relative">
             <div class="absolute top-0 right-0 bg-green-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider">Étape 2</div>
             <div class="px-6 py-4 border-b border-green-200 bg-green-100/50 flex items-center">
                <div class="bg-green-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">2</div>
                <h4 class="font-bold text-green-900 text-lg">Deuxième Forme Normale (2FN) : Tout dépend de la clé entière</h4>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-sm mb-4">
                    <strong>Condition :</strong> Avoir une clé primaire composée (plusieurs colonnes).
                    <br><strong>La règle simple :</strong> Chaque colonne doit dépendre de TOUTE la clé, pas juste d'un morceau de la clé.
                </p>

                <div class="bg-white rounded-lg border border-green-200 p-4 shadow-sm">
                    <h5 class="text-sm font-bold text-gray-800 mb-2">Exemple : Table NOTE (<u>Etudiant</u>, <u>Matière</u>, Note, NomMatière)</h5>
                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="text-xs text-gray-600">
                            La clé est <strong>(Etudiant + Matière)</strong>.
                            <ul class="list-disc ml-4 mt-1 space-y-1">
                                <li>La <strong>Note</strong> dépend de l'Étudiant ET de la Matière. <span class="text-green-600 font-bold">OK</span></li>
                                <li>Le <strong>NomMatière</strong> dépend seulement de la Matière (pas de l'étudiant !). <span class="text-red-600 font-bold">PAS OK</span></li>
                            </ul>
                        </div>
                        <div class="bg-green-100 p-3 rounded text-xs text-green-900">
                            <strong>Solution : </strong>Sortir "NomMatière" dans une table MATIERE à part.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 3FN : NOUVEAU DESIGN (ORANGE) -->
        <div class="bg-orange-50 rounded-xl shadow-md border-2 border-orange-200 overflow-hidden relative">
             <div class="absolute top-0 right-0 bg-orange-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider">Étape 3</div>
             <div class="px-6 py-4 border-b border-orange-200 bg-orange-100/50 flex items-center">
                <div class="bg-orange-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">3</div>
                <h4 class="font-bold text-orange-900 text-lg">Troisième Forme Normale (3FN) : Pas de dépendance cachée</h4>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-sm mb-4">
                    <strong>La règle simple :</strong> Une colonne ne doit pas dépendre d'une autre colonne normale. Elle doit dépendre DIRECTEMENT de la clé.
                    <br><em>"La clé, toute la clé, rien que la clé."</em>
                </p>

                <div class="bg-white rounded-lg border border-orange-200 p-4 shadow-sm">
                    <h5 class="text-sm font-bold text-gray-800 mb-2">Exemple : Table VOITURE (<u>Immatriculation</u>, Marque, Modèle, Couleur)</h5>
                    <p class="text-xs text-gray-600 mb-2">Supposons que le modèle détermine automatiquement la marque (ex: si modèle="Clio", marque="Renault").</p>
                    
                    <div class="flex items-center space-x-2 text-xs font-mono mb-3 p-2 bg-gray-50 rounded">
                        <span>Immat.</span>
                        <span>➔</span>
                        <span class="text-orange-600 font-bold">Modèle</span>
                        <span>➔</span>
                        <span class="text-red-600 font-bold">Marque</span>
                    </div>
                    
                    <p class="text-xs text-gray-600">
                        Ici, <strong>Marque</strong> dépend de <strong>Modèle</strong>. C'est une dépendance transitive (A -> B -> C).
                        <br>
                        <strong>Risque :</strong> Si on se trompe en saisissant (Clio, Peugeot), on a une incohérence.
                        <br><br>
                        <strong>Solution :</strong> Créer une table MODELES (Modèle, Marque).
                    </p>
                </div>
            </div>
        </div>

        <!-- BCNF : NOUVEAU DESIGN (VIOLET) -->
        <div class="bg-purple-50 rounded-xl shadow-md border-2 border-purple-200 overflow-hidden relative">
             <div class="absolute top-0 right-0 bg-purple-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider">Expert</div>
             <div class="px-6 py-4 border-b border-purple-200 bg-purple-100/50 flex items-center">
                <div class="bg-purple-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">B</div>
                <h4 class="font-bold text-purple-900 text-lg">Forme Normale de Boyce-Codd (BCNF)</h4>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-sm mb-4">
                    C'est une 3FN renforcée. Elle corrige un cas rare mais embêtant.
                    <br><strong>Simple :</strong> Si une colonne normale (non-clé) détermine une partie de la clé, il faut diviser la table.
                </p>

                <div class="bg-white rounded-lg border border-purple-200 p-4 shadow-sm">
                    <h5 class="text-sm font-bold text-gray-800 mb-2">L'Exemple du Professeur Remplaçant</h5>
                    <p class="text-xs text-gray-600 mb-3">
                        Imaginons une table qui stocke quel professeur enseigne quelle matière à quel étudiant.
                        <br><code class="bg-gray-100 px-1 rounded text-purple-800">Table (Étudiant, Matière, Professeur)</code>
                    </p>
                    
                    <div class="grid md:grid-cols-2 gap-4 text-xs">
                        <div class="bg-red-50 p-2 rounded border border-red-100">
                            <strong>Le problème :</strong>
                            <ul class="list-disc ml-4 space-y-1">
                                <li>Clé = (Étudiant, Matière)</li>
                                <li>MAIS : 1 Professeur enseigne 1 seule matière.</li>
                                <li>Donc : <strong>Professeur ➔ Matière</strong> !</li>
                            </ul>
                            <p class="mt-2 text-red-700 font-bold">Un champ non-clé (Prof) détermine un bout de la clé (Matière).</p>
                        </div>
                        <div class="bg-green-50 p-2 rounded border border-green-100">
                            <strong>La conséquence grave :</strong>
                            Si Mr Dupont enseigne les Maths, et qu'on veut noter qu'il enseigne aussi la Physique... on ne peut pas sans changer la matière pour TOUS ses étudiants.
                            <br><strong>Solution :</strong> Créer une table PROFESSEURS (Prof, Matière).
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- 4FN : NOUVEAU DESIGN (ROSE) -->
        <div class="bg-pink-50 rounded-xl shadow-md border-2 border-pink-200 overflow-hidden relative">
             <div class="absolute top-0 right-0 bg-pink-600 text-white text-xs font-bold px-3 py-1 rounded-bl-lg uppercase tracking-wider">Expert</div>
             <div class="px-6 py-4 border-b border-pink-200 bg-pink-100/50 flex items-center">
                <div class="bg-pink-600 text-white w-8 h-8 rounded-full flex items-center justify-center font-bold mr-3">4</div>
                <h4 class="font-bold text-pink-900 text-lg">Quatrième Forme Normale (4FN)</h4>
            </div>
            <div class="p-6">
                <p class="text-gray-700 text-sm mb-4">
                    Traite le problème des "options multiples indépendantes".
                    <br><strong>Simple :</strong> Si vous avez deux listes d'options indépendantes pour un même objet, ne les mettez pas dans la même table.
                </p>

                <div class="bg-white rounded-lg border border-pink-200 p-4 shadow-sm">
                     <h5 class="text-sm font-bold text-gray-800 mb-2">Exemple : Options de Voiture</h5>
                     <p class="text-xs text-gray-600 mb-2">Une voiture (Modèle X) peut avoir plusieurs <strong>Couleurs</strong> (Rouge, Bleu) et plusieurs <strong>Moteurs</strong> (Diesel, Essence).</p>
                     
                     <div class="bg-red-50 p-2 rounded border border-red-100 mb-2 text-xs">
                         <span class="font-bold text-red-600">Mauvais :</span> Tout mettre dans une table (Modèle, Couleur, Moteur).
                         <br>Cela oblige à créer toutes les combinaisons : (X, Rouge, Diesel), (X, Rouge, Essence), (X, Bleu, Diesel)... 
                         <br>Si j'ajoute une couleur, je dois l'ajouter pour tous les moteurs ! C'est l'explosion.
                     </div>
                     
                     <div class="bg-green-50 p-2 rounded border border-green-100 text-xs">
                         <span class="font-bold text-green-600">Bon (4FN) :</span> Faire deux tables séparées.
                         <br>1. Table COULEURS_DISPO (Modèle, Couleur)
                         <br>2. Table MOTEURS_DISPO (Modèle, Moteur)
                         <br>Les deux sont indépendantes.
                     </div>
                </div>
            </div>
        </div>
    </div>
</section>
    
    <!-- EXERCICE -->
    <div class="mt-8 mb-16 bg-white border-l-4 border-indigo-500 rounded-r-lg shadow-sm overflow-hidden">
        <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <h5 class="font-bold text-indigo-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Exercice d'application
            </h5>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Testez-vous</span>
        </div>
        <div class="p-5">
            <p class="text-gray-700 mb-4 font-medium">Soit la table : <strong>COMMANDE (<u>ID_Cmd</u>, Date, ID_Client, Nom_Client)</strong>.<br>Laquelle de ces règles n'est pas respectée ?</p>
            <div class="text-sm">
                 <ul class="space-y-2 mb-4 text-gray-600 ml-4 list-[upper-alpha]">
                    <li>1FN (Atomicité)</li>
                    <li>3FN (Dépendance transitive)</li>
                 </ul>
            </div>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : B (3FN)</strong>
                    <br><span class="text-xs mt-1 block">Le <strong>Nom_Client</strong> dépend de <strong>ID_Client</strong>, qui n'est pas la clé primaire (ID_Cmd). C'est une dépendance transitive. Il faut sortir le client dans une autre table.</span>
                </div>
            </details>
        </div>
    </div>

<!-- ========== 2. PASSAGE MCD -> MLD ========== -->
<section id="passage-mld" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-teal-600 text-white font-bold py-1 px-3 rounded">2</span>
        <h3 class="text-2xl font-semibold text-teal-800">Règles de passage du MCD au MLD</h3>
    </div>

    <!-- Schéma Niveaux -->
    <div class="flex justify-center mb-10 overflow-x-auto">
        <div class="flex items-center space-x-4 bg-gray-800 p-4 rounded-lg shadow-lg text-white text-sm">
            <div class="text-center px-4">
                <div class="font-bold text-yellow-400">MCD</div>
                <div class="text-xs text-gray-400">Conceptuel</div>
                <div class="text-xs mt-1">Entités / Associations</div>
            </div>
            <div class="text-2xl">➔</div>
            <div class="text-center px-4">
                <div class="font-bold text-yellow-400">MLD</div>
                <div class="text-xs text-gray-400">Logique</div>
                <div class="text-xs mt-1">Tables / Clés Étrangères</div>
            </div>
            <div class="text-2xl">➔</div>
            <div class="text-center px-4">
                <div class="font-bold text-yellow-400">MPD (SQL)</div>
                <div class="text-xs text-gray-400">Physique</div>
                <div class="text-xs mt-1">Base de données réelle</div>
            </div>
        </div>
    </div>

    <!-- Règles -->
    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Règle 1 -->
        <div class="bg-white p-5 rounded-lg shadow border-l-4 border-blue-500">
            <h5 class="font-bold text-blue-900 mb-2">Règle 1 : Transformation des Entités</h5>
            <ul class="text-sm text-gray-600 list-disc ml-4 space-y-1">
                <li>L'entité devient une <strong>Table</strong>.</li>
                <li>L'identifiant devient la <strong>Clé Primaire</strong>.</li>
                <li>Les propriétés deviennent les <strong>Colonnes</strong>.</li>
            </ul>
        </div>

        <!-- Règle 2 -->
        <div class="bg-white p-5 rounded-lg shadow border-l-4 border-blue-500">
            <h5 class="font-bold text-blue-900 mb-2">Règle 2 : Association (1,1) - (0,n)</h5>
            <p class="text-sm text-gray-600 mb-2">Relation Père-Fils (Un élève a une classe, une classe a plusieurs élèves).</p>
            <div class="bg-blue-50 p-2 rounded text-xs text-blue-800">
                La clé primaire du côté (0,n) migre vers le côté (1,1) et devient une <strong>Clé Étrangère</strong>.
                <br><em>Ex: Session contient 'codeForm'.</em>
            </div>
        </div>

        <!-- Règle 3 -->
        <div class="bg-white p-5 rounded-lg shadow border-l-4 border-blue-500">
            <h5 class="font-bold text-blue-900 mb-2">Règle 3 : Association (0,n) - (0,n)</h5>
            <p class="text-sm text-gray-600 mb-2">Relation N à N (Un élève suit plusieurs cours, un cours a plusieurs élèves).</p>
            <div class="bg-blue-50 p-2 rounded text-xs text-blue-800">
                L'association devient une <strong>Table de Jointure</strong>.
                <br>Sa clé primaire est composée des clés des deux entités reliées.
                <br><em>Ex: Table 'Inscription' (CIN, codeSession).</em>
            </div>
        </div>

        <!-- Règle 4 -->
        <div class="bg-white p-5 rounded-lg shadow border-l-4 border-blue-500">
            <h5 class="font-bold text-blue-900 mb-2">Règle 4 : Cas Particuliers (1,1 - 1,1)</h5>
            <p class="text-sm text-gray-600 mb-2">Relations rares (ex: Homme-Femme mariés).</p>
            <div class="bg-blue-50 p-2 rounded text-xs text-blue-800">
                La clé étrangère peut aller dans l'une ou l'autre table (ou les deux fusionnent si c'est pertinent).
            </div>
        </div>
    </div>
</section>
    
    <!-- EXERCICE -->
    <div class="mt-8 mb-16 bg-white border-l-4 border-indigo-500 rounded-r-lg shadow-sm overflow-hidden">
        <div class="p-4 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
            <h5 class="font-bold text-indigo-700 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                Exercice d'application
            </h5>
            <span class="text-xs font-bold text-gray-400 uppercase tracking-wider">Testez-vous</span>
        </div>
        <div class="p-5">
            <p class="text-gray-700 mb-4 font-medium">Comment traduit-on une association <strong>(0,n) - (1,1)</strong> en MLD ?</p>
            <div class="text-sm">
                 <ul class="space-y-2 mb-4 text-gray-600 ml-4 list-[upper-alpha]">
                    <li>On crée une table de jointure.</li>
                    <li>On ajoute une clé étrangère dans la table du côté (0,n).</li>
                    <li>On ajoute une clé étrangère dans la table du côté (1,1).</li>
                 </ul>
            </div>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : C</strong>
                    <br><span class="text-xs mt-1 block">Le "fils" (celui qui a le 1,1) doit pointer vers son "père". Donc on met l'ID du père comme clé étrangère dans la table du fils.</span>
                </div>
            </details>
        </div>
    </div>

    <!-- SÉRIE D'EXERCICES PROGRESSIFS MLD -->
    <div class="mt-16 mb-16">
        <h3 class="text-2xl font-bold text-indigo-900 mb-6 border-b-2 border-indigo-200 pb-2 flex items-center">
            <span class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">TD</span>
            Travaux Dirigés : Passage au MLD (Avec Schéma Relationnel)
        </h3>
        
        <p class="text-gray-600 mb-8 italic">
            Pour chaque cas, visualisez la migration des clés (Flèches) et écrivez le schéma textuel.
            <br><em>Rappel : La flèche part de la Clé Étrangère et pointe vers la Clé Primaire qu'elle référence.</em>
        </p>

        <div class="grid grid-cols-1 gap-6">
            
            <!-- CAS 1 -->
            <div class="bg-white border rounded shadow-sm overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center">
                    <span class="font-bold text-gray-800">1. Employés (1,n - 1,1)</span>
                    <span class="text-xs bg-gray-200 px-2 py-1 rounded">Employé dans Département</span>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600 mb-3 italic">MCD: Employé (1,1) --- (0,n) Département</p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution</summary>
                        <div class="mt-3 space-y-3 animate-fade-in-down">
                            <!-- Graphique -->
                            <div class="bg-gray-50 border p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph LR
                                    EMP[EMPLOYE<br>#CodeDept]
                                    DEPT[DEPARTEMENT<br><u>CodeDept</u>]
                                    EMP -- Référence --> DEPT
                                    style EMP fill:#fff,stroke:#333
                                    style DEPT fill:#e0e7ff,stroke:#333
                                </pre>
                            </div>
                            <!-- Texte -->
                            <div class="bg-slate-800 text-white p-3 rounded font-mono text-sm">
                                DEPARTEMENT (<u>CodeDept</u>, NomDept, Etage, Budget)<br>
                                EMPLOYE (<u>Matricule</u>, Nom, Prénom, DateEmbauche, Salaire, <span class="text-yellow-400">#CodeDept</span>)
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 2 -->
            <div class="bg-white border rounded shadow-sm overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center">
                    <span class="font-bold text-gray-800">2. Client - Commande (Cascade)</span>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600 mb-3 italic">MCD: Client -(0,n)-(1,1)-> Commande -(0,1)-(1,1)-> Facture</p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution</summary>
                        <div class="mt-3 space-y-3 animate-fade-in-down">
                            <div class="bg-gray-50 border p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph LR
                                    CMD[COMMANDE<br>#idClient] --Ref--> CLI[CLIENT]
                                    FACT[FACTURE<br>#numCmd] --Ref--> CMD
                                    style FACT fill:#fff
                                    style CMD fill:#f0f9ff
                                    style CLI fill:#e0f2fe
                                </pre>
                            </div>
                            <div class="bg-slate-800 text-white p-3 rounded font-mono text-xs md:text-sm">
                                CLIENT (<u>idClient</u>, Nom, Adresse, Ville, Email, Tel)<br>
                                COMMANDE (<u>numCmd</u>, DateCmd, Statut, Total, <span class="text-yellow-400">#idClient</span>)<br>
                                FACTURE (<u>numFact</u>, DateFact, Echeance, ModePaiement, <span class="text-yellow-400">#numCmd</span>)
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 3 -->
            <div class="bg-white border rounded shadow-sm overflow-hidden">
                <div class="bg-gray-50 px-4 py-3 border-b flex justify-between items-center">
                    <span class="font-bold text-gray-800">3. Football (Arbre)</span>
                </div>
                <div class="p-4">
                    <p class="text-sm text-gray-600 mb-3 italic">Joueur dans Equipe, Equipe dans Division. Joueur a Agent.</p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution</summary>
                        <div class="mt-3 space-y-3 animate-fade-in-down">
                            <div class="bg-gray-50 border p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph LR
                                    J[JOUEUR] 
                                    EQ[EQUIPE]
                                    DIV[DIVISION]
                                    AG[AGENT]
                                    
                                    J --#codeEq--> EQ
                                    J --#refAg--> AG
                                    EQ --#idDiv--> DIV
                                </pre>
                            </div>
                            <div class="bg-slate-800 text-white p-3 rounded font-mono text-xs md:text-sm">
                                DIVISION (<u>idDiv</u>, NomDiv, Niveau)<br>
                                AGENT (<u>refAg</u>, NomAg, Tel, Commission)<br>
                                EQUIPE (<u>codeEq</u>, NomEq, Ville, Stade, <span class="text-yellow-400">#idDiv</span>)<br>
                                JOUEUR (<u>numJ</u>, Nom, Prénom, Poste, <span class="text-yellow-400">#codeEq</span>, <span class="text-yellow-400">#refAg</span>)
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 4 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-purple-50 flex justify-between items-center border-b border-purple-100">
                    <h5 class="font-bold text-purple-900">4. Bibliothèque (Multi-FK)</h5>
                </div>
                <div class="p-5">
                    <p class="text-sm text-gray-600 mb-3 italic">Livre relié à Auteur, Editeur, Rayon.</p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution</summary>
                        <div class="mt-3 space-y-3">
                             <div class="bg-gray-50 border p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph LR
                                    L[LIVRE]
                                    A[AUTEUR]
                                    E[EDITEUR]
                                    R[RAYON]
                                    
                                    L --> A
                                    L --> E
                                    L --> R
                                    R --> ALLEE
                                </pre>
                            </div>
                            <div class="bg-slate-800 text-white p-3 rounded font-mono text-xs md:text-sm">
                                AUTEUR (<u>idAut</u>, Nom, Prénom, Nationalité) | EDITEUR (<u>idEdit</u>, RaisonSoc, Adresse)<br>
                                ALLEE (<u>NumAllée</u>, Lettre, Eclairage) | RAYON (<u>CodeRay</u>, Theme, Capacité, <span class="text-yellow-400">#NumAllée</span>)<br>
                                LIVRE (<u>ISBN</u>, Titre, Année, NbPages, <span class="text-yellow-400">#idAut</span>, <span class="text-yellow-400">#idEdit</span>, <span class="text-yellow-400">#CodeRay</span>)
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 5 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-pink-50 flex justify-between items-center border-b border-pink-100">
                    <h5 class="font-bold text-pink-900">5. Location de Voiture (Central)</h5>
                </div>
                <div class="p-5">
                    <p class="text-sm text-gray-600 mb-3 italic">Le Contrat centralise Client, Voiture, Assurance et Agent.</p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution</summary>
                        <div class="mt-3 space-y-3">
                            <div class="bg-gray-50 border p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph TD
                                    CT[CONTRAT]
                                    CT --> CLIENT
                                    CT --> VOITURE
                                    CT --> ASSURANCE
                                    CT --> AGENT
                                    VOITURE --> AGENCE
                                </pre>
                            </div>
                            <div class="bg-slate-800 text-white p-3 rounded font-mono text-xs md:text-sm">
                                AGENCE (<u>CodeAg</u>, Nom, Ville)<br>
                                CLIENT (<u>NumPermis</u>, Nom, Prénom, Ville)<br>
                                ASSURANCE (<u>CodeAssur</u>, NomCie, Franchise)<br>
                                AGENT (<u>MatriculeAg</u>, Nom, Qualif)<br>
                                VOITURE (<u>Immat</u>, Marque, Modèle, Km, <span class="text-yellow-400">#CodeAg</span>)<br>
                                CONTRAT (<u>NumContrat</u>, DateDeb, DateFin, Caution, <span class="text-yellow-400">#Immat, #NumPermis, #CodeAssur, #MatriculeAg</span>)
                            </div>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 6 -->
            <div class="bg-gray-800 border-2 border-yellow-500 rounded shadow-md text-white">
                <div class="bg-gray-900 px-4 py-2 border-b border-gray-700 font-bold text-yellow-500">6. Hôtel (Boss - Table de Jointure)</div>
                <div class="p-4">
                    <p class="text-sm text-gray-300 mb-3 italic">Réservation, Facture et Consommations (Table de jointure).</p>
                    <details class="group">
                        <summary class="cursor-pointer text-yellow-400 font-semibold text-sm hover:underline select-none">Voir la solution complète</summary>
                        <div class="mt-3 space-y-3">
                            <div class="bg-gray-700 border border-gray-600 p-2 rounded overflow-x-auto">
                                <pre class="mermaid">
                                graph LR
                                    RES[RESERVATION] 
                                    RES --> CLI[CLIENT]
                                    RES --> CH[CHAMBRE]
                                    fact[FACTURE] --> RES
                                    
                                    CONS[CONSOMMER]
                                    CONS --#NumResa--> RES
                                    CONS --#CodePrest--> PREST[PRESTATION]
                                    
                                    style CONS fill:#be185d,stroke:#fff,color:#fff
                                </pre>
                            </div>
                            <div class="bg-gray-900 p-3 rounded font-mono text-xs md:text-sm text-gray-300 border border-gray-700">
                                <p class="mb-2 text-gray-500">// Tables de référence</p>
                                <p class="mb-1">CLIENT (<u>NumCli</u>, Nom, Prénom, Email, Tel)</p>
                                <p class="mb-1">TYPE_CHAMBRE (<u>CodeType</u>, Libellé, PrixBase)</p>
                                <p class="mb-4">PRESTATION (<u>CodePrest</u>, Libellé, PrixUnit)</p>
                                
                                <p class="mb-2 text-gray-500">// Tables avec FK simples</p>
                                <p class="mb-1">CHAMBRE (<u>NumCh</u>, Etage, Vue, <span class="text-yellow-500 font-bold">#CodeType</span>)</p>
                                <p class="mb-1">RESERVATION (<u>NumResa</u>, Dates, <span class="text-yellow-500 font-bold">#NumCli</span>, <span class="text-yellow-500 font-bold">#NumCh</span>)</p>
                                <p class="mb-4">FACTURE (<u>NumFact</u>, Date, Montant, <span class="text-yellow-500 font-bold">#NumResa</span>)</p>
                                
                                <p class="mb-2 text-pink-400 font-bold">// Association N,N -> Table Associative</p>
                                <p>CONSOMMER (<u><span class="text-yellow-500">#NumResa</span>, <span class="text-yellow-500">#CodePrest</span></u>, Quantité, DateConso)</p>
                            </div>
                        </div>
                    </details>
                </div>
            </div>

        </div>
    </div>

<!-- ========== 3. MLD FINAL EXEMPLE ========== -->
<section id="mld-final" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-teal-600 text-white font-bold py-1 px-3 rounded">3</span>
        <h3 class="text-2xl font-semibold text-teal-800">Le MLD Final du Centre de Formation</h3>
    </div>

        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h4 class="font-bold text-gray-800 mb-6 text-center">Le MLD Final du Centre de Formation </h4>
        

        <img style  = "margin:auto" src = "img/mld.png" title="Le MLD Final du Centre de Formation"/>
    </div>
    <!-- Visualisation Tables -->
    
</section>

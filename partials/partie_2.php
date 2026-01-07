<!-- =================================================================== -->
<!-- PARTIE 2 : MODÉLISER LES DONNÉES -->
<!-- =================================================================== -->
<h2 class="text-3xl font-bold text-gray-800 border-b-2 border-gray-200 pb-2 mb-6">Partie 2 : Modéliser les données</h2>

<!-- ========== 1. CONTRAINTES & RÈGLES DE GESTION ========== -->
<section id="contraintes-regles" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-indigo-600 text-white font-bold py-1 px-3 rounded">1</span>
        <h3 class="text-2xl font-semibold text-indigo-800">Contraintes déduites des règles de gestion</h3>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
        <p class="text-gray-700 mb-4 text-justify">
            Les règles de gestion fournies par le cahier des charges permettent d'identifier les éléments de données de la base à concevoir. Ces règles doivent être traduites en <strong>contraintes</strong> afin d'assurer l'intégrité des données et la validation des modèles à construire.
        </p>
        
        <div class="bg-indigo-50 p-4 rounded-lg border-l-4 border-indigo-500 mb-4">
            <h5 class="text-indigo-900 font-bold mb-2">Identification des éléments (Exemple Centre de Formation)</h5>
            <p class="text-indigo-800 text-sm">
                Les attributs des entités <strong>« ÉTUDIANT »</strong>, <strong>« FORMATION »</strong>, <strong>« SESSION »</strong> et <strong>« SPÉCIALITÉ »</strong> sont déduits du texte et des fiches de renseignements.
            </p>
        </div>
    </div>

    <div class="grid md:grid-cols-2 gap-8 mb-8">
        <div>
            <h4 class="font-bold text-gray-800 mb-3 border-b pb-1">Règles de Gestion Identifiées</h4>
            <ul class="list-disc ml-5 space-y-2 text-sm text-gray-700">
                <li>Un étudiant peut être inscrit dans <strong>plusieurs</strong> sessions.</li>
                <li>La formation peut se tenir en <strong>plusieurs</strong> sessions.</li>
                <li>Un étudiant <strong>ne peut pas</strong> être inscrit à plusieurs sessions de la <u>même</u> formation.</li>
                <li>Une formation n'ouvre que si <strong>> 10 étudiants</strong> inscrits.</li>
                <li>Une formation peut faire partie de <strong>plusieurs</strong> spécialités.</li>
            </ul>
        </div>
        
        <div class="bg-gray-50 p-4 rounded shadow-inner">
            <h4 class="font-bold text-gray-800 mb-3 text-center">Tableau de synthèse des règles</h4>
            <table class="w-full text-xs text-left text-gray-600 bg-white shadow-sm rounded overflow-hidden">
                <thead class="bg-gray-200 text-gray-700 uppercase font-semibold">
                    <tr>
                        <th class="px-3 py-2">N°</th>
                        <th class="px-3 py-2">Énoncé de la règle</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="px-3 py-2 font-bold text-center">1</td>
                        <td class="px-3 py-2">Un élément de l'entité <strong>ÉTUDIANT</strong> peut être associé à plusieurs éléments de l'entité <strong>SESSION</strong>.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold text-center">2</td>
                        <td class="px-3 py-2">Une <strong>SESSION</strong> concerne une <strong>FORMATION</strong> unique.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold text-center">3</td>
                        <td class="px-3 py-2">Une <strong>FORMATION</strong> peut être associée à plusieurs <strong>SESSIONS</strong>.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold text-center">4</td>
                        <td class="px-3 py-2">Une <strong>FORMATION</strong> peut être associée à une ou plusieurs <strong>SPÉCIALITÉS</strong>.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- ========== 2. DICTIONNAIRE DES DONNÉES ========== -->
<section id="dictionnaire-donnees" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-indigo-600 text-white font-bold py-1 px-3 rounded">2</span>
        <h3 class="text-2xl font-semibold text-indigo-800">Dictionnaire des données</h3>
    </div>

    <div class="mb-8">
        <h4 class="text-lg font-bold text-gray-800 mb-4">Concepts Clés : Distinguer les informations</h4>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- CARTE CONCEPT -->
            <div class="bg-white p-5 rounded-lg shadow border-t-4 border-blue-500">
                <div class="text-blue-600 font-bold uppercase tracking-wide text-xs mb-2">Objet complexe</div>
                <h5 class="text-xl font-bold text-gray-800 mb-2">Le Concept</h5>
                <p class="text-sm text-gray-600 mb-3">
                    Objets qui deviendront des "Entités". Ils sont décomposables en plusieurs données.
                </p>
                <div class="bg-blue-50 p-2 rounded text-xs text-blue-800 font-mono">
                    Ex: Étudiant, Formation, Session...
                </div>
            </div>

            <!-- CARTE DONNÉE -->
            <div class="bg-white p-5 rounded-lg shadow border-t-4 border-green-500">
                <div class="text-green-600 font-bold uppercase tracking-wide text-xs mb-2">Élémentaire</div>
                <h5 class="text-xl font-bold text-gray-800 mb-2">La Donnée</h5>
                <p class="text-sm text-gray-600 mb-3">
                    Information élémentaire indivisible, souvent liée à un concept.
                </p>
                <div class="bg-green-50 p-2 rounded text-xs text-green-800 font-mono">
                     Ex: CIN, Durée, Nom Session...
                </div>
            </div>

            <!-- CARTE VALEUR -->
            <div class="bg-white p-5 rounded-lg shadow border-t-4 border-gray-500">
                <div class="text-gray-500 font-bold uppercase tracking-wide text-xs mb-2">Instance</div>
                <h5 class="text-xl font-bold text-gray-800 mb-2">La Valeur</h5>
                <p class="text-sm text-gray-600 mb-3">
                    Occurrence ou exemple d'une donnée précise.
                </p>
                <div class="bg-gray-100 p-2 rounded text-xs text-gray-800 font-mono">
                    Ex: "G434568", "Tanger", "3000DH"
                </div>
            </div>
        </div>
    </div>

    <!-- DICTIONNAIRE TABLEAU -->
    <div class="bg-white rounded-lg shadow border border-gray-200 overflow-hidden mb-8">
        <div class="bg-gray-800 text-white px-6 py-4 flex justify-between items-center">
            <h4 class="font-bold text-lg">Exemple : Dictionnaire des données (Centre de Formation)</h4>
            <span class="text-xs bg-gray-600 px-2 py-1 rounded">Extrait</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-600">
                <thead class="bg-gray-100 text-gray-700 uppercase font-bold text-xs">
                    <tr>
                        <th class="px-4 py-3">Code Donnée</th>
                        <th class="px-4 py-3">Désignation</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Taille</th>
                        <th class="px-4 py-3">Observation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    <!-- Groupe ETUDIANT -->
                    <tr class="bg-blue-50/30"><td colspan="5" class="px-4 py-1 font-bold text-blue-800 text-xs">Entité : Etudiant</td></tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">numCINEtu</td>
                        <td class="px-4 py-2">Numéro CIN</td>
                        <td class="px-4 py-2">Alphanumérique</td>
                        <td class="px-4 py-2">9</td>
                        <td class="px-4 py-2 italic">Identifiant</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">nomEtu</td>
                        <td class="px-4 py-2">Nom de l'étudiant</td>
                        <td class="px-4 py-2">Alphabétique</td>
                        <td class="px-4 py-2">30</td>
                        <td class="px-4 py-2"></td>
                    </tr>
                    
                    <!-- Groupe FORMATION -->
                    <tr class="bg-blue-50/30"><td colspan="5" class="px-4 py-1 font-bold text-blue-800 text-xs">Entité : Formation</td></tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">codeForm</td>
                        <td class="px-4 py-2">Code de la formation</td>
                        <td class="px-4 py-2">Alphanumérique</td>
                        <td class="px-4 py-2">9</td>
                        <td class="px-4 py-2 italic">Identifiant</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">prixForm</td>
                        <td class="px-4 py-2">Prix de la formation</td>
                        <td class="px-4 py-2">Numérique</td>
                        <td class="px-4 py-2">5</td>
                        <td class="px-4 py-2"></td>
                    </tr>

                    <!-- Groupe SESSION -->
                    <tr class="bg-blue-50/30"><td colspan="5" class="px-4 py-1 font-bold text-blue-800 text-xs">Entité : Session</td></tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">codeSess</td>
                        <td class="px-4 py-2">Code de la session</td>
                        <td class="px-4 py-2">Alphanumérique</td>
                        <td class="px-4 py-2">9</td>
                        <td class="px-4 py-2 italic">Identifiant</td>
                    </tr>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-2 font-mono text-indigo-600 font-bold">dateDebutSess</td>
                        <td class="px-4 py-2">Date début</td>
                        <td class="px-4 py-2">Date</td>
                        <td class="px-4 py-2">-</td>
                        <td class="px-4 py-2"></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- ALERTE NETTOYAGE -->
    <div class="bg-yellow-50 p-6 rounded-lg border border-yellow-200">
        <h4 class="text-yellow-900 font-bold mb-3 flex items-center">
            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/></svg>
            Nettoyage des données (Contrôles à effectuer)
        </h4>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
            <div class="bg-white p-3 rounded shadow-sm text-yellow-800">
                <strong>1. Imprécisions :</strong> Évitez "Ville" tout court. Préférez "VilleEtudiant" pour être précis.
            </div>
            <div class="bg-white p-3 rounded shadow-sm text-yellow-800">
                <strong>2. Polysémies :</strong> Un même mot "Nom" pour l'étudiant et la session ? Renommez en "nomEtu" et "nomSess".
            </div>
            <div class="bg-white p-3 rounded shadow-sm text-yellow-800">
                <strong>3. Synonymes :</strong> "Code CIN" et "Numéro CIN" ? Gardez-en un seul.
            </div>
            <div class="bg-white p-3 rounded shadow-sm text-yellow-800">
                <strong>4. Données calculées :</strong> PRIX_TTC ? Ne pas stocker si on a PRIX_HT et le taux TVA. La base stocke la matière première, pas le résultat du calcul (sauf pour optimisation).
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
            <p class="text-gray-700 mb-4 font-medium">La donnée <strong>MontantTotal</strong> (obtenue par Prix x Quantité) doit-elle figurer dans le dictionnaire des données ?</p>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : NON</strong>
                    <br><span class="text-xs mt-1 block">C'est une <strong>donnée calculée</strong>. On ne stocke que les données brutes (élémentaires). Le total sera calculé à la volée par une requête.</span>
                </div>
            </details>
        </div>
    </div>
</section>

<!-- ========== 3. DEPENDANCES FONCTIONNELLES ========== -->
<section id="graphe-df" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-indigo-600 text-white font-bold py-1 px-3 rounded">3</span>
        <h3 class="text-2xl font-semibold text-indigo-800">Construction du graphe de dépendances fonctionnelles</h3>
    </div>

    <!-- DEFINITION -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <h4 class="font-bold text-gray-800 mb-2">Définition : Dépendance Fonctionnelle (DF)</h4>
        <p class="text-gray-700 mb-4">
            Une relation entre deux données A (source) et B (cible) telle que : la connaissance de la valeur de A permet de déterminer de manière <strong>unique</strong> la valeur de B.
        </p>
        <div class="flex justify-center items-center space-x-4 my-6">
            <div class="bg-gray-100 px-4 py-2 rounded border border-gray-300 font-mono text-gray-800 font-bold">A (Source)</div>
            <div class="text-gray-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </div>
            <div class="bg-indigo-100 px-4 py-2 rounded border border-indigo-300 font-mono text-indigo-800 font-bold">B (Cible)</div>
        </div>
        <div class="text-center text-sm text-gray-500 italic">
            "Si je connais A, je connais forcément B." (Ex: Si je connais le CIN, je connais le Nom).
        </div>
    </div>

    <!-- LISTE DF -->
    <div class="grid md:grid-cols-2 gap-8 mb-8">
        <div>
            <h4 class="font-bold text-gray-800 mb-3 border-b pb-2">Liste des Dépendances (Exemple)</h4>
            <div class="bg-slate-800 text-green-400 p-4 rounded-lg font-mono text-sm shadow-lg leading-relaxed">
                numCINEtu → nomEtu<br>
                numCINEtu → prenomEtu<br>
                numCINEtu → dateNaissEtu<br>
                <br>
                codeForm → titreForm<br>
                codeForm → prixForm<br>
                <br>
                codeSess → nomSess<br>
                codeSess → dateDebutSess<br>
                codeSess → codeForm <span class="text-gray-500 text-xs text-right float-right pt-1">// Une session appartient à une formation</span>
            </div>
        </div>
        <div class="space-y-4">
             <h4 class="font-bold text-gray-800 mb-3 border-b pb-2">Contre-exemples (Attention !)</h4>
             <div class="bg-red-50 p-3 rounded border-l-4 border-red-400">
                 <div class="font-bold text-red-900 text-sm mb-1 font-mono">numCINEtu &#8603; titreForm</div>
                 <p class="text-xs text-red-800">
                     Faux car un étudiant peut s'inscrire à <strong>plusieurs </strong>formations. Le CIN ne permet pas de déterminer UN SEUL titre de formation.
                 </p>
             </div>
             <div class="bg-red-50 p-3 rounded border-l-4 border-red-400">
                 <div class="font-bold text-red-900 text-sm mb-1 font-mono">nomEtu &#8603; titreForm</div>
                 <p class="text-xs text-red-800">
                     Aucun rapport direct. De plus, le nom n'est pas un identifiant (homonymes possibles).
                 </p>
             </div>
        </div>
    </div>


    <!-- GRAPHE VISUEL -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h4 class="font-bold text-gray-800 mb-6 text-center">Graphe des DFs simplifié</h4>
        <img style="margin:auto" src="img/graph.png" title="Graphe des DFs simplifié"/>
    </div>

    <!-- SÉRIE D'EXERCICES PROGRESSIFS -->
    <!-- SÉRIE D'EXERCICES PROGRESSIFS (DFs) -->
    <div class="mt-16">
        <h3 class="text-2xl font-bold text-indigo-900 mb-6 border-b-2 border-indigo-200 pb-2 flex items-center">
            <span class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">TD</span>
            Travaux Dirigés : Maîtriser les Dépendances Fonctionnelles
        </h3>
        
        <p class="text-gray-600 mb-8 italic">
            Entraînez-vous avec ces 6 cas d'études. Pour chaque cas, nous avons listé tous les champs du dictionnaire de données.
            <br>
            <strong>Votre mission :</strong> Tracez le Graphe des Dépendances Fonctionnelles (DF). Reliez chaque déterminant (Source) à ses dépendants (Cible).
        </p>

        <div class="space-y-6">
            
            <!-- CAS 1 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-green-50 flex justify-between items-center border-b border-green-100">
                    <h5 class="font-bold text-green-900">Niveau 1 : Gestion Employés (2 Entités)</h5>
                    <span class="px-2 py-1 bg-green-200 text-green-800 text-xs font-bold rounded uppercase">Débutant</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong class="text-indigo-600">Dictionnaire :</strong> Matricule, Nom, Prénom, DateEmbauche, Salaire, CodeDept, NomDept, Etage, Budget.<br>
                        <strong class="text-indigo-600">Règle :</strong> Un employé travaille dans un département précis. Un département a ses propres infos uniques.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution (Graphe)</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            graph LR
                                %% Source Departement
                                CodeDept --> NomDept
                                CodeDept --> Etage
                                CodeDept --> Budget
                                
                                %% Source Employé
                                Matricule --> Nom
                                Matricule --> Prénom
                                Matricule --> DateEmbauche
                                Matricule --> Salaire
                                
                                %% Relation (DFExterne)
                                Matricule -- Travaille --> CodeDept
                                
                                style Matricule fill:#d1fae5,stroke:#059669
                                style CodeDept fill:#d1fae5,stroke:#059669
                            </pre>
                            <p class="text-xs text-gray-500 mt-2 font-mono">Matricule détermine tout (ses infos + son département).</p>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 2 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-blue-50 flex justify-between items-center border-b border-blue-100">
                    <h5 class="font-bold text-blue-900">Niveau 2 : Client & Commande (3 Entités)</h5>
                    <span class="px-2 py-1 bg-blue-200 text-blue-800 text-xs font-bold rounded uppercase">Facile</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong class="text-indigo-600">Dictionnaire :</strong> idClient, Nom, Adresse, Ville, Email, Tel, numCmd, DateCmd, Statut, Total, numFact, DateFact, Echeance, ModePaiement.<br>
                        <strong class="text-indigo-600">Règles :</strong> Facture concerne une Commande. Commande concerne un Client.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution (Graphe)</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            graph LR
                                %% FACTURE
                                numFact --> DateFact & Echeance & ModePaiement
                                numFact -- DF Ext --> numCmd

                                %% COMMANDE
                                numCmd --> DateCmd & Statut & Total
                                numCmd -- DF Ext --> idClient

                                %% CLIENT
                                idClient --> Nom & Adresse & Ville & Email & Tel

                                style numFact fill:#dbeafe,stroke:#2563eb
                                style numCmd fill:#dbeafe,stroke:#2563eb
                                style idClient fill:#dbeafe,stroke:#2563eb
                            </pre>
                            <p class="text-xs text-gray-500 mt-2 font-mono">Une chaîne transitive parfaite.</p>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 3 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-indigo-50 flex justify-between items-center border-b border-indigo-100">
                    <h5 class="font-bold text-indigo-900">Niveau 3 : Ligue de Football (4 Entités)</h5>
                    <span class="px-2 py-1 bg-indigo-200 text-indigo-800 text-xs font-bold rounded uppercase">Moyen</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong class="text-indigo-600">Dictionnaire :</strong> numJ, Nom, Prénom, Poste, codeEq, NomEq, Ville, Stade, idDiv, NomDiv, Niveau, refAg, NomAg, Tel, Commission.<br>
                        <strong class="text-indigo-600">Règles :</strong> Joueur -> Equipe -> Division. Joueur -> Agent.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution (Graphe)</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            graph TD
                                %% JOUEUR
                                numJ --> Nom & Prénom & Poste
                                numJ -- Joue --> codeEq
                                numJ -- Représenté --> refAg
                                
                                %% EQUIPE
                                codeEq --> NomEq & Ville & Stade
                                codeEq -- Dans --> idDiv
                                
                                %% DIVISION & AGENT
                                idDiv --> NomDiv & Niveau
                                refAg --> NomAg & Tel & Commission

                                style numJ fill:#e0e7ff,stroke:#4f46e5
                                style codeEq fill:#e0e7ff,stroke:#4f46e5
                                style refAg fill:#c7d2fe,stroke:#4f46e5
                                style idDiv fill:#c7d2fe,stroke:#4f46e5
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 4 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-purple-50 flex justify-between items-center border-b border-purple-100">
                    <h5 class="font-bold text-purple-900">Niveau 4 : Bibliothèque (5 Entités)</h5>
                    <span class="px-2 py-1 bg-purple-200 text-purple-800 text-xs font-bold rounded uppercase">Avancé</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong class="text-indigo-600">Dictionnaire :</strong> ISBN, Titre, Année, NbPages, idAut, Nom, Prénom, Nat, idEdit, RaisonSoc, Adr, CodeRay, Thème, Capacité, NumAllée, Lettre, Eclairage.<br>
                        <strong class="text-indigo-600">Règles :</strong> Livre dépend de Auteur, Editeur, Rayon. Rayon dépend de Allée.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution (Graphe)</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            graph LR
                                %% LIVRE
                                ISBN --> Titre & Année & NbPages
                                ISBN --> idAut & idEdit & CodeRay
                                
                                %% DEPENDANCES
                                idAut --> Nom & Prénom & Nationalité
                                idEdit --> RaisonSoc & Adresse & Contact
                                CodeRay --> Thème & Capacité
                                CodeRay --> NumAllée
                                NumAllée --> Lettre & Eclairage

                                style ISBN fill:#f3e8ff,stroke:#9333ea
                                style idAut fill:#f3e8ff,stroke:#9333ea
                                style idEdit fill:#f3e8ff,stroke:#9333ea
                                style CodeRay fill:#f3e8ff,stroke:#9333ea
                                style NumAllée fill:#f3e8ff,stroke:#9333ea
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 5 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-pink-50 flex justify-between items-center border-b border-pink-100">
                    <h5 class="font-bold text-pink-900">Niveau 5 : Location de Voiture (6 Entités)</h5>
                    <span class="px-2 py-1 bg-pink-200 text-pink-800 text-xs font-bold rounded uppercase">Expert</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong class="text-indigo-600">Situation :</strong> Le Contrat (NumContrat, Dates, Caution) centralise tout : Client (Permis...), Voiture (Immat...), Assurance (Code...), Agent (Matricule...).
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir la solution (Graphe)</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            graph TD
                                NumContrat((NumContrat)) 
                                NumContrat --> DateDeb & DateFin & Caution
                                
                                %% ETOILE
                                NumContrat --> NumPermis --> Nom & Prénom & Ville
                                NumContrat --> CodeAssur --> NomCie & Franchise
                                NumContrat --> MatcAg --> NomAg & Qualif
                                
                                %% BRANCHE VOITURE
                                NumContrat --> Immat --> Marque & Modèle & Km
                                Immat --> CodeAg --> NomAg & VilleAg
                                
                                style NumContrat fill:#fbcfe8,stroke:#db2777,stroke-width:3px
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 6 (BOSS FINAL) -->
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow-lg border-2 border-yellow-500 transform hover:scale-[1.01] transition duration-300">
                <div class="p-5 bg-gray-900 border-b border-gray-700 flex justify-between items-center">
                    <div class="flex items-center">
                        <span class="text-2xl mr-3">👑</span>
                        <h5 class="font-bold text-yellow-500 text-lg">Boss Final : Gestion Complète Hôtel</h5>
                    </div>
                    <span class="px-3 py-1 bg-yellow-600 text-white text-xs font-bold rounded uppercase tracking-widest shadow-lg animate-pulse">Complexe</span>
                </div>
                <div class="p-6 text-gray-300">
                    <p class="text-sm mb-4 leading-relaxed">
                        Identifiez toutes les DFs, y compris celles de la table jointure "Consommer".
                        Données : Clients, Chambres, Types, Résas, Factures, Prestations... (voir suite MCD).
                    </p>
                    <hr class="border-gray-700 my-4">
                    <p class="text-sm font-bold text-white mb-2">Défi : Trouvez toutes les Dépendances Fonctionnelles (y compris les composées).</p>
                    
                    <details class="group">
                        <summary class="cursor-pointer bg-yellow-600 hover:bg-yellow-500 text-white font-bold py-3 px-6 rounded inline-flex items-center transition select-none shadow-lg">
                            <span class="mr-2">Révéler la Solution (Graphe)</span>
                            <svg class="w-5 h-5 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </summary>
                        <div class="mt-6 bg-gray-700 p-5 rounded-lg text-sm border border-gray-600 shadow-inner overflow-x-auto">
                            <pre class="mermaid">
                            graph LR
                                %% BRANCHE PRINCIPALE
                                NumFact --> DateEdit & Total
                                NumFact --> NumResa
                                
                                NumResa --> DateArr & DateDep & NbPers
                                NumResa --> NumCli --> Nom & Email
                                NumResa --> NumCh --> Etage & Vue
                                NumCh --> CodeType --> Prix & NbLits
                                
                                %% BRANCHE CONSO (COMPOSÉE)
                                C[NumResa + CodePrest] --> Quantité & DateConso
                                CodePrest --> Libellé & PrixUnit
                                C -.-> CodePrest

                                style C fill:#be185d,stroke:#fff,stroke-dasharray: 5 5
                            </pre>
                            <p class="text-xs text-yellow-200 mt-2 font-mono">
                                Notez la clé composée [NumResa + CodePrest] qui détermine la Quantité consommée.
                            </p>
                        </div>
                    </details>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========== 4. REGLES DE PASSAGE MCD (MERISE) ========== -->
<section id="regles-passage" class="mb-16">
    <div class="flex items-center space-x-2 mb-6">
        <span class="bg-indigo-600 text-white font-bold py-1 px-3 rounded">4</span>
        <h3 class="text-2xl font-semibold text-indigo-800">Règles de passage au Modèle Conceptuel (MCD)</h3>
    </div>

    <div class="bg-blue-900 text-white p-6 rounded-lg shadow-md mb-8">
        <h4 class="font-bold text-lg mb-2">Méthode MERISE</h4>
        <p class="text-blue-100 text-sm mb-4">
            Méthode française (années 70) séparant Données et Traitements. Elle propose 3 niveaux :
        </p>
        <div class="grid grid-cols-3 gap-4 text-center">
             <div class="bg-white/10 p-3 rounded backdrop-blur-sm">
                 <div class="font-bold text-yellow-400">1. Conceptuel</div>
                 <div class="text-xs opacity-75">Le QUOI (MCD)</div>
             </div>
             <div class="bg-white/10 p-3 rounded backdrop-blur-sm">
                 <div class="font-bold text-yellow-400">2. Logique</div>
                 <div class="text-xs opacity-75">Organisation (MLD)</div>
             </div>
             <div class="bg-white/10 p-3 rounded backdrop-blur-sm">
                 <div class="font-bold text-yellow-400">3. Physique</div>
                 <div class="text-xs opacity-75">Technique (MPD/SQL)</div>
             </div>
        </div>
    </div>

    <div class="space-y-6">
        <h4 class="font-bold text-gray-800 mb-4 text-center">Les 5 Règles de Passage (Graphe DF ➜ MCD)</h4>

        <!-- Règle 1 & 2 -->
        <div class="flex flex-col md:flex-row gap-4">
            <div class="bg-white p-4 rounded shadow border-l-4 border-slate-500 flex-1">
                <span class="text-xs font-bold text-slate-500 uppercase">Règles 1 & 2</span>
                <p class="font-semibold text-gray-800 mt-1">Source de DF = Entité + Identifiant</p>
                <p class="text-sm text-gray-600 mt-1">Toute donnée source devient identifiant d'une entité. Les données cibles deviennent des propriétés.</p>
                <div class="mt-2 bg-slate-100 p-2 text-xs font-mono rounded">numCIN -> nom, prenom <br>=> Entité ETUDIANT(numCIN, nom, prenom)</div>
            </div>
            
             <!-- Règle 3 -->
            <div class="bg-white p-4 rounded shadow border-l-4 border-slate-500 flex-1">
                <span class="text-xs font-bold text-slate-500 uppercase">Règle 3</span>
                <p class="font-semibold text-gray-800 mt-1">DF entre identifiants = Association simple</p>
                <p class="text-sm text-gray-600 mt-1">Si A -> B simple, alors Association non porteuse (1,1 -> 0,n).</p>
                <div class="mt-2 bg-slate-100 p-2 text-xs font-mono rounded">CodeSess -> CodeForm <br>=> Association "Concerne"</div>
            </div>
        </div>

        <!-- Règle 4 & 5 -->
        <div class="flex flex-col md:flex-row gap-4">
             <div class="bg-white p-4 rounded shadow border-l-4 border-slate-500 flex-1">
                <span class="text-xs font-bold text-slate-500 uppercase">Règle 4 (Association Porteuse)</span>
                <p class="font-semibold text-gray-800 mt-1">DF complexe (concaténée)</p>
                <p class="text-sm text-gray-600 mt-1">Si (A+B) -> C, alors C est une propriété portée par l'association entre A et B.</p>
                <div class="mt-2 bg-slate-100 p-2 text-xs font-mono rounded">(numCIN + codeSess) -> typeCours <br>=> Assoc "EstInscrit" (avec typeCours)</div>
            </div>
            
             <div class="bg-white p-4 rounded shadow border-l-4 border-slate-500 flex-1">
                <span class="text-xs font-bold text-slate-500 uppercase">Règle 5 (CIM)</span>
                <p class="font-semibold text-gray-800 mt-1">Relations N,N</p>
                <p class="text-sm text-gray-600 mt-1">Associations issues de dépendances non fonctionnelles (Plusieurs à Plusieurs).</p>
                <div class="mt-2 bg-slate-100 p-2 text-xs font-mono rounded">Formation <-> Spécialité <br>=> Plusieurs formations, plusieurs spécialités.</div>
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
            <p class="text-gray-700 mb-4 font-medium">Si on a la Dépendance Fonctionnelle : <strong>(CodeClient, RefProduit) ➔ DateAchat</strong>.</p>
            <p class="text-sm text-gray-600 mb-4">Cela veut dire que DateAchat est une propriété de :</p>
            <div class="text-sm">
                 <ul class="space-y-2 mb-4 text-gray-600 ml-4 list-[upper-alpha]">
                    <li>L'entité Client</li>
                    <li>L'entité Produit</li>
                    <li>L'association entre Client et Produit</li>
                 </ul>
            </div>
            <details class="group">
                <summary class="cursor-pointer bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-semibold py-2 px-4 rounded inline-flex items-center transition select-none">
                    <span class="mr-2">Voir la solution</span>
                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                </summary>
                <div class="mt-4 p-4 bg-green-50 text-green-800 rounded border border-green-200 text-sm animate-fade-in-down">
                    <strong>Réponse : C</strong>
                    <br><span class="text-xs mt-1 block">La clé est concaténée (Client + Produit). C'est donc une <strong>Propriété portée par l'association</strong> (Ex: Table Achat).</span>
                </div>
            </details>
        </div>
    </div>

<!-- ========== 5. CONSTRUCTION MCD ========== -->
<section id="construction-mcd" class="mb-16">
   <div class="flex items-center space-x-2 mb-6">
        <span class="bg-indigo-600 text-white font-bold py-1 px-3 rounded">5</span>
        <h3 class="text-2xl font-semibold text-indigo-800">Construction du Modèle Conceptuel de Données (MCD)</h3>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-8">
        <h4 class="font-bold text-gray-800 mb-4">Comprendre les Cardinalités</h4>
         <div class="overflow-x-auto">
            <table class="w-full text-sm text-gray-600 border border-gray-200">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-3 py-2 border-r">Card.</th>
                        <th class="px-3 py-2">Signification</th>
                        <th class="px-3 py-2">Exemple Contextuel</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <tr>
                        <td class="px-3 py-2 font-bold border-r text-center">0,1</td>
                        <td>Au plus un (optionnel)</td>
                        <td>Un employé peut avoir 0 ou 1 bureau.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold border-r text-center">1,1</td>
                        <td>Un et un seul (obligatoire)</td>
                        <td>Une Session concerne exactement 1 Formation.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold border-r text-center">0,n</td>
                        <td>Plusieurs (optionnel)</td>
                        <td>Une Formation peut avoir 0 (nouvelle) ou plusieurs Sessions.</td>
                    </tr>
                    <tr>
                        <td class="px-3 py-2 font-bold border-r text-center">1,n</td>
                        <td>Au moins un (obligatoire)</td>
                        <td>Une facture a au moins 1 ligne de commande.</td>
                    </tr>
                </tbody>
            </table>
         </div>
    </div>

    <!-- SCHEMA MCD FINAL -->
    <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h4 class="font-bold text-gray-800 mb-6 text-center">Le MCD correspondant au projet du «Centre de formation» </h4>
        

        <img style  = "margin:auto" src = "img/mcd.png" title="Le MCD correspondant au projet du «Centre de formation» "/>
    </div>

    <!-- SÉRIE D'EXERCICES PROGRESSIFS MCD -->
    <div class="mt-16">
        <h3 class="text-2xl font-bold text-indigo-900 mb-6 border-b-2 border-indigo-200 pb-2 flex items-center">
            <span class="bg-indigo-600 text-white rounded-full w-8 h-8 flex items-center justify-center text-sm mr-3">TD</span>
            Travaux Dirigés : Construction des MCD (Notation Merise)
        </h3>
        
        <p class="text-gray-600 mb-8 italic">
            Reprenez les 6 cas d'études. Cette fois, les entités sont détaillées. À partir du cahier des charges, dessinez le MCD complet avec tous les attributs et les cardinalités.
        </p>

        <div class="space-y-6">
            
            <!-- CAS 1 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-green-50 flex justify-between items-center border-b border-green-100">
                    <h5 class="font-bold text-green-900">Niveau 1 : Gestion Employés</h5>
                    <span class="px-2 py-1 bg-green-200 text-green-800 text-xs font-bold rounded uppercase">Simple</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong>Cahier des charges :</strong><br>
                        On souhaite gérer les salariés d'une entreprise.<br>
                        - Un <strong>Employé</strong> est défini par son Matricule, son Nom, son Prénom, sa Date d'embauche et son Salaire.<br>
                        - Un <strong>Département</strong> est défini par un CodeDept, un Nom (Marketing, IT...), un Étage et un Budget annuel.<br>
                        - Règle : Un employé travaille dans un seul département, mais un département compte plusieurs employés.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart LR
                                E1["<strong>EMPLOYE</strong><hr>Matricule<br>Nom<br>Prénom<br>DateEmbauche<br>Salaire"]
                                A1(("Travailler"))
                                E2["<strong>DEPARTEMENT</strong><hr>CodeDept<br>NomDept<br>Etage<br>Budget"]

                                E1 ---|"1,1"| A1
                                A1 ---|"0,n"| E2
                                
                                style E1 fill:#fff,stroke:#333,stroke-width:2px
                                style E2 fill:#fff,stroke:#333,stroke-width:2px
                                style A1 fill:#e0e7ff,stroke:#333,stroke-width:1px
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 2 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-blue-50 flex justify-between items-center border-b border-blue-100">
                    <h5 class="font-bold text-blue-900">Niveau 2 : Client & Commande</h5>
                    <span class="px-2 py-1 bg-blue-200 text-blue-800 text-xs font-bold rounded uppercase">Chaîne</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong>Cahier des charges :</strong><br>
                        Une application e-commerce gère ses ventes.<br>
                        - <strong>Client</strong> : idClient, Nom, Adresse, Ville, Email, Téléphone.<br>
                        - <strong>Commande</strong> : numCmd, DateCmd, Statut (En cours, Livrée), MontantTotal.<br>
                        - <strong>Facture</strong> : numFact, DateFact, DateEcheance, ModePaiement.<br>
                        Règles : Un client passe des commandes. Une commande génère une facture unique.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart LR
                                C["<strong>CLIENT</strong><hr>idClient<br>Nom<br>Adresse<br>Email<br>Tel"]
                                A1(("Passer"))
                                CMD["<strong>COMMANDE</strong><hr>numCmd<br>DateCmd<br>Statut<br>Total"]
                                A2(("Generer"))
                                F["<strong>FACTURE</strong><hr>numFact<br>DateFact<br>Echeance<br>MoyenPaiement"]

                                C ---|"0,n"| A1
                                A1 ---|"1,1"| CMD
                                CMD ---|"0,1"| A2
                                A2 ---|"1,1"| F

                                style C fill:#fff,stroke:#333,stroke-width:2px
                                style CMD fill:#fff,stroke:#333,stroke-width:2px
                                style F fill:#fff,stroke:#333,stroke-width:2px
                                style A1 fill:#e0e7ff,stroke:#333
                                style A2 fill:#e0e7ff,stroke:#333
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 3 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-indigo-50 flex justify-between items-center border-b border-indigo-100">
                    <h5 class="font-bold text-indigo-900">Niveau 3 : Ligue de Football</h5>
                    <span class="px-2 py-1 bg-indigo-200 text-indigo-800 text-xs font-bold rounded uppercase">Arborescence</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong>Cahier des charges :</strong><br>
                        Gestion d'un championnat.<br>
                        - <strong>Joueur</strong> : numJ, Nom, Prénom, Poste, DateNaissance, Nationalité.<br>
                        - <strong>Equipe</strong> : codeEq, NomEq, Ville, Stade, Couleurs.<br>
                        - <strong>Division</strong> : idDiv, NomDiv (Ligue 1, Ligue 2), Niveau.<br>
                        - <strong>Agent</strong> : refAg, NomAg, TelPro, PourcentageCom.<br>
                        Règles : Un joueur a un seul agent et joue dans une équipe. Une équipe est dans une division.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart TD
                                J["<strong>JOUEUR</strong><hr>numJ<br>Nom<br>Prénom<br>Poste"]
                                A1(("Jouer"))
                                E["<strong>EQUIPE</strong><hr>codeEq<br>NomEq<br>Ville<br>Stade"]
                                A2(("Appartenir"))
                                D["<strong>DIVISION</strong><hr>idDiv<br>NomDiv<br>Niveau"]
                                A3(("Avoir Agent"))
                                Ag["<strong>AGENT</strong><hr>refAg<br>NomAg<br>Tel<br>Commission"]

                                J ---|"1,1"| A1
                                A1 ---|"0,n"| E
                                E ---|"1,1"| A2
                                A2 ---|"0,n"| D
                                J ---|"1,1"| A3
                                A3 ---|"0,n"| Ag

                                style J fill:#fff,stroke:#333,stroke-width:2px
                                style E fill:#fff,stroke:#333,stroke-width:2px
                                style D fill:#fff,stroke:#333,stroke-width:2px
                                style Ag fill:#fff,stroke:#333,stroke-width:2px
                                style A1 fill:#e0e7ff,stroke:#333
                                style A2 fill:#e0e7ff,stroke:#333
                                style A3 fill:#e0e7ff,stroke:#333
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 4 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-purple-50 flex justify-between items-center border-b border-purple-100">
                    <h5 class="font-bold text-purple-900">Niveau 4 : Bibliothèque</h5>
                    <span class="px-2 py-1 bg-purple-200 text-purple-800 text-xs font-bold rounded uppercase">Relations Multiples</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong>Cahier des charges détaillé :</strong><br>
                        Modélisez le fonds documentaire d'une médiathèque :<br>
                        1. <strong>Livre</strong> : Identifié par ISBN. Titre, AnnéeParution, Résumé, NbPages.<br>
                        2. <strong>Auteur</strong> : idAut, Nom, Prénom, DateNaiss, Nationalité. Un livre a un auteur principal.<br>
                        3. <strong>Éditeur</strong> : idEdit, RaisonSociale, AdresseSiège, Tel, EmailContact.<br>
                        4. <strong>Rayon</strong> : CodeRay, Thème (ex: SF, Histoire), CapacitéMax.<br>
                        5. <strong>Allée</strong> : NumAllée, Lettre (A, B...), Eclairage (LED/Néon).<br>
                        Localisation : Un livre est dans un rayon. Un rayon se trouve dans une allée précise.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart LR
                                L["<strong>LIVRE</strong><hr>ISBN<br>Titre<br>Année<br>NbPages"]
                                Aut["<strong>AUTEUR</strong><hr>idAut<br>Nom<br>Prénom<br>Nationalité"]
                                Edit["<strong>EDITEUR</strong><hr>idEdit<br>RaisonSoc<br>Adresse<br>Tel"]
                                Ray["<strong>RAYON</strong><hr>CodeRay<br>Thème<br>Capacité"]
                                All["<strong>ALLEE</strong><hr>NumAllée<br>Lettre<br>Eclairage"]

                                A1(("Ecrire"))
                                A2(("Publier"))
                                A3(("Ranger"))
                                A4(("Situer"))

                                L ---|"1,1"| A1 ---|"0,n"| Aut
                                L ---|"1,1"| A2 ---|"0,n"| Edit
                                L ---|"1,1"| A3 ---|"0,n"| Ray
                                Ray ---|"1,1"| A4 ---|"0,n"| All

                                style L fill:#fff,stroke:#333,stroke-width:2px
                                style Aut fill:#fff,stroke:#333,stroke-width:2px
                                style Edit fill:#fff,stroke:#333,stroke-width:2px
                                style Ray fill:#fff,stroke:#333,stroke-width:2px
                                style All fill:#fff,stroke:#333,stroke-width:2px
                                style A1 fill:#e0e7ff,stroke:#333
                                style A2 fill:#e0e7ff,stroke:#333
                                style A3 fill:#e0e7ff,stroke:#333
                                style A4 fill:#e0e7ff,stroke:#333
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 5 -->
            <div class="bg-white border border-gray-200 rounded-lg overflow-hidden shadow-sm hover:shadow-md transition">
                <div class="p-4 bg-pink-50 flex justify-between items-center border-b border-pink-100">
                    <h5 class="font-bold text-pink-900">Niveau 5 : Location de Voiture</h5>
                    <span class="px-2 py-1 bg-pink-200 text-pink-800 text-xs font-bold rounded uppercase">Central</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-700 text-sm mb-3">
                        <strong>Cahier des charges détaillé :</strong><br>
                        Système de gestion de location type "RentCar" :<br>
                        - <strong>Voiture</strong> : Immat, Marque, Modèle, Couleur, Kilométrage, Année.<br>
                        - <strong>Agence</strong> : CodeAg, Nom, Adresse, Ville, ChefAgence.<br>
                        - <strong>Client</strong> : NumPermis, Nom, Prénom, Rue, Ville, Tel.<br>
                        - <strong>Assurance</strong> : CodeAssur, NomCompagnie, TypeCouverture, Franchise.<br>
                        - <strong>Agent</strong> : MatriculeAg, Nom, Qualification (Junior/Senior).<br>
                        - <strong>Contrat</strong> : NumContrat, DateDébut, DateFin, CautionVersée.<br>
                        Relations : Une voiture appartient à une agence. Le contrat est au centre : signé par un client, pour une voiture, géré par un agent, sous une assurance.
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-indigo-600 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-50 p-3 rounded text-sm border border-gray-200 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart TD
                                Contrat["<strong>CONTRAT</strong><hr>NumContrat<br>DateDeb<br>DateFin<br>Caution"]
                                Client["<strong>CLIENT</strong><hr>Permis<br>Nom<br>Prénom<br>Ville"]
                                Voit["<strong>VOITURE</strong><hr>Immat<br>Marque<br>Modèle<br>Km"]
                                Assur["<strong>ASSURANCE</strong><hr>Code<br>NomCie<br>Franchise"]
                                Agent["<strong>AGENT</strong><hr>Matricule<br>Nom<br>Qualif"]
                                Agence["<strong>AGENCE</strong><hr>CodeAg<br>NomAg<br>Ville"]

                                A1(("Signer"))
                                A2(("Concerner"))
                                A3(("Couvrir"))
                                A4(("Gerer"))
                                A5(("Appartenir"))

                                Contrat ---|"1,1"| A1 ---|"0,n"| Client
                                Contrat ---|"1,1"| A2 ---|"0,n"| Voit
                                Contrat ---|"1,1"| A3 ---|"0,n"| Assur
                                Contrat ---|"1,1"| A4 ---|"0,n"| Agent
                                Voit ---|"1,1"| A5 ---|"0,n"| Agence

                                style Contrat fill:#fff,stroke:#333,stroke-width:2px
                                style Client fill:#fff,stroke:#333,stroke-width:2px
                                style Voit fill:#fff,stroke:#333,stroke-width:2px
                                style Assur fill:#fff,stroke:#333,stroke-width:2px
                                style Agent fill:#fff,stroke:#333,stroke-width:2px
                                style Agence fill:#fff,stroke:#333,stroke-width:2px
                                style A1 fill:#e0e7ff,stroke:#333
                                style A2 fill:#e0e7ff,stroke:#333
                                style A3 fill:#e0e7ff,stroke:#333
                                style A4 fill:#e0e7ff,stroke:#333
                                style A5 fill:#e0e7ff,stroke:#333
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

            <!-- CAS 6 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden shadow-md border-2 border-yellow-500">
                <div class="p-4 bg-gray-900 flex justify-between items-center border-b border-gray-700">
                    <h5 class="font-bold text-yellow-500">Boss Final : Hôtel & Consommations</h5>
                    <span class="px-2 py-1 bg-yellow-600 text-white text-xs font-bold rounded uppercase animate-pulse">Complexe</span>
                </div>
                <div class="p-5">
                    <p class="text-gray-300 text-sm mb-3">
                        <strong>Cahier des charges complet :</strong><br>
                        - <strong>Client</strong> : NumCli, Nom, Prénom, Email, Tel, Nationalité.<br>
                        - <strong>Chambre</strong> : NumCh, Etage, Vue (Mer/Jardin), TelInterne, Statut (Propre/Sale).<br>
                        - <strong>TypeChambre</strong> : CodeType, Libellé (Suite, Double...), PrixBase, NbLits.<br>
                        - <strong>Réservation</strong> : NumResa, DateArr, DateDep, NbPersonnes, EtatArrhes.<br>
                        - <strong>Prestation</strong> : CodePrest, Libellé (Petit-Dej, Spa, MiniBar), PrixUnit, TauxTVA.<br>
                        - <strong>Facture</strong> : NumFact, DateEdit, MontantHT, MontantTTC, ModePaiement.<br>
                        Interactions : Client fait Réservation. Réservation concerne une Chambre (d'un Type). Facture solde Réservation. Réservation contient plusieurs Prestations consommées (avec Quantité et DateConso).
                    </p>
                    <details class="group">
                        <summary class="cursor-pointer text-yellow-400 font-semibold text-sm hover:underline select-none">Voir le MCD Merise</summary>
                        <div class="mt-3 bg-gray-700 p-3 rounded text-sm border border-gray-600 animate-fade-in-down overflow-x-auto">
                            <pre class="mermaid">
                            flowchart TD
                                CLI["<strong>CLIENT</strong><hr>NumCli<br>Nom<br>Email"]
                                RESA["<strong>RESERVATION</strong><hr>NumResa<br>DateArr<br>DateDep"]
                                CHAM["<strong>CHAMBRE</strong><hr>NumCh<br>Etage<br>Vue"]
                                TYPE["<strong>TYPE</strong><hr>CodeType<br>PrixBase<br>NbLits"]
                                FACT["<strong>FACTURE</strong><hr>NumFact<br>DateEdit<br>MontantTTC"]
                                PREST["<strong>PRESTATION</strong><hr>CodePrest<br>Libellé<br>PrixUnit"]

                                A1(("Effectuer"))
                                A2(("Concerner"))
                                A3(("Avoir Type"))
                                A4(("Cloturer"))
                                A5(("Consommer<hr>Quantité<br>DateConso"))

                                CLI ---|"0,n"| A1 ---|"1,1"| RESA
                                RESA ---|"1,1"| A2 ---|"0,n"| CHAM
                                CHAM ---|"1,1"| A3 ---|"0,n"| TYPE
                                RESA ---|"0,1"| A4 ---|"1,1"| FACT
                                RESA ---|"0,n"| A5 ---|"0,n"| PREST

                                style CLI fill:#fff,stroke:#333,stroke-width:2px
                                style RESA fill:#fff,stroke:#333,stroke-width:2px
                                style CHAM fill:#fff,stroke:#333,stroke-width:2px
                                style TYPE fill:#fff,stroke:#333,stroke-width:2px
                                style FACT fill:#fff,stroke:#333,stroke-width:2px
                                style PREST fill:#fff,stroke:#333,stroke-width:2px
                                
                                %% Associations
                                style A1 fill:#e0e7ff,stroke:#333
                                style A2 fill:#e0e7ff,stroke:#333
                                style A3 fill:#e0e7ff,stroke:#333
                                style A4 fill:#e0e7ff,stroke:#333
                                style A5 fill:#fbcfe8,stroke:#be185d,stroke-width:2px
                            </pre>
                        </div>
                    </details>
                </div>
            </div>

        </div>
    </div>
</section>

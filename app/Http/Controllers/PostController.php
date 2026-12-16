<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function home(){
        // Données de mise en avant pour la page d'accueil
        $accueilData = [
            'titre' => 'Bienvenue sur le portail de la République du Congo',
            'sous_titre' => 'Explorez la richesse culturelle, la faune unique et le dynamisme économique du Congo.',
            'image_banniere' => 'images/accueil_congo.jpg',

            // Des cartes de raccourcis vers les sections clés du site
            'sections_rapides' => [
                [
                    'titre' => 'Les Villes',
                    'description' => 'De Brazzaville la capitale à Pointe-Noire la dynamique.',
                    'route' => 'villes',
                    'btn_texte' => 'Explorer les villes'
                ],
                [
                    'titre' => 'La Faune & Le Python',
                    'description' => 'Parcs nationaux, gorilles et biodiversité exceptionnelle.',
                    'route' => 'animaux',
                    'btn_texte' => 'Voir les animaux'
                ],
                [
                    'titre' => 'Culture & Rumba',
                    'description' => 'Traditions, musiques inscrites à l\'UNESCO et gastronomie.',
                    'route' => 'culture',
                    'btn_texte' => 'Découvrir la culture'
                ],
                [
                    'titre' => 'Économie & Ressources',
                    'description' => 'Pétrole, bois, agriculture et port autonome.',
                    'route' => 'economie',
                    'btn_texte' => 'Voir l\'économie'
                ]
            ]
        ];

        return view('home', compact('accueilData'));
    }

    public function profil(){
        return view('profil');
    }

    public function presentation(){
        $infosPays = [
            'titre' => 'République du Congo : Aperçu Général',
            'sous_titre' => 'Un carrefour équatorial au cœur de l\'Afrique centrale',
            'description' => 'La République du Congo (souvent appelée Congo-Brazzaville) est un pays baigné par une nature luxuriante, traversé par l\'équateur et façonné par une riche diversité humaine et culturelle.',

            // Les points clés à afficher sous forme de cartes
            'points_cles' => [
                [
                    'titre' => 'Situation et Frontières',
                    'texte' => 'Situé en Afrique centrale, le pays est bordé par le Gabon au l\'ouest, le Cameroun et la République Centrafricaine au nord, la République Démocratique du Congo (RDC) à l\'est et au sud, ainsi que l\'océan Atlantique au sud-ouest.'
                ],
                [
                    'titre' => 'Démographie et Langues',
                    'texte' => 'Le français est la langue officielle. Le lingala et le kituba (ou monokutuba) sont les principales langues véhiculées à travers le pays.'
                ],
                [
                    'titre' => 'Les Symboles Nationaux',
                    'texte' => 'Le drapeau national est composé de bandes diagonales verte, jaune et rouge. La devise du pays est "Unité - Travail - Progrès".'
                ]
            ]
        ];

        return view('presentation', compact('infosPays'));
    }

    public function contact(){
        return view('contact');
    }

    // Traite les données du formulaire sans base de données
    public function envoyerContact(Request $request){
        // 1. Valider les champs du formulaire (optionnel mais fortement conseillé)
        $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|min:10',
        ]);

        // 2. Récupérer les données saisies par l'utilisateur
        $donneesFormulaire = [
            'nom' => $request->input('nom'),
            'email' => $request->input('email'),
            'message' => $request->input('message'),
        ];

        // 3. Sans base de données : on peut par exemple renvoyer une vue de succès
        // en lui transmettant les données pour les afficher à l'écran.
        return view('contact-succes', compact('donneesFormulaire'));
    }

    public function zones(){
        $donneesGeographiques = [
            'titre' => 'Zones Géographiques, Climat et Reliefs du Congo',
            'description' => 'Un pays marqué par sa position équatoriale, un vaste réseau hydrographique dominé par le fleuve Congo et des reliefs variés.',

            // Le Climat
            'climat' => [
                'type' => 'Climat équatorial',
                'details' => 'Caractérisé par des températures chaudes et constantes toute l\'année, ainsi qu\'une forte humidité. On distingue généralement deux grandes saisons des pluies (de mars à mai et d\'octobre à décembre) et deux saisons sèches (de juin à septembre et de janvier à février).'
            ],

            // Les Fleuves et l'Hydrographie
            'fleuves' => [
                [
                    'nom' => 'Le Fleuve Congo',
                    'description' => 'Deuxième plus grand fleuve du monde par le débit et la superficie de son bassin. C\'est une artère vitale de communication et de transport pour le pays.'
                ],
                [
                    'nom' => 'L\'Oubangui',
                    'description' => 'Principal affluent navigable du fleuve Congo, servant de frontière naturelle au nord avec la République Centrafricaine.'
                ],
                [
                    'nom' => 'Le Kouilou-Niari',
                    'description' => 'Fleuve côtier du sud du pays, qui prend sa source dans la vallée du Niari avant de se jeter dans l\'océan Atlantique.'
                ]
            ],

            // Les Reliefs et Régions Naturelles
            'reliefs' => [
                [
                    'nom' => 'Le Bassin Congolais',
                    'description' => 'Immense cuvette centrale recouverte par une vaste forêt dense et des zones marécageuses impénétrables.'
                ],
                [
                    'nom' => 'Les Massifs Côtiers et Montagneux',
                    'description' => 'Comprend le Mayombe (chaîne de montagnes boisées dans le sud-ouest) et le plateau des Cataractes au sud.'
                ],
                [
                    'nom' => 'Les Plateaux Batékés',
                    'description' => 'Vastes plateaux sablonneux couverts de savanes herbeuses situés au nord-est de Brazzaville.'
                ]
            ]
        ];

        return view('zones', compact('donneesGeographiques'));
    }

    public function culture(){
        $donneesCulture = [
            'titre' => 'Culture, Arts et Traditions du Congo',
            'description' => 'Un patrimoine culturel riche, vibrant et reconnu à l\'international, porté par sa musique, ses danses et son art de vivre.',

            'piliers' => [
                [
                    'titre' => 'La Rumba Congolaise',
                    'description' => 'Inscrite au patrimoine culturel immatériel de l\'UNESCO. Des figures mythiques comme Franco Luambo, Papa Wemba ou Koffi Olomidé ont fait rayonner les rythmes de Brazzaville et Kinshasa à travers le monde.',
                    'image' => 'images/rumba_congo.jpg'
                ],
                [
                    'titre' => 'Gastronomie et Art Culinaire',
                    'description' => 'Une cuisine savoureuse articulée autour du manioc (chikwangue), du madesu (haricots), du saka-saka (feuilles de manioc pilées cuites à l\'huile de palme) et du poisson fumé du fleuve.',
                    'image' => 'images/gastronomie_congo.jpg'
                ],
                [
                    'titre' => 'Arts Plastiques et Masques Traditionnels',
                    'description' => 'L\'artisanat congolais se distingue par la sculpture sur bois (masques Punu, statuettes Kota), témoignant de la spiritualité et des traditions ancestrales des différents peuples du pays.',
                    'image' => 'images/artisanat_congo.jpg'
                ]
            ]
        ];

        return view('culture', compact('donneesCulture'));
    }

    public function villes(){
        // Tableau contenant les grandes villes du Congo
        $villes = [
            [
                'nom' => 'Brazzaville',
                'role' => 'Capitale politique et administrative',
                'description' => 'Située au bord du fleuve Congo, face à Kinshasa, c\'est le cœur institutionnel, culturel et universitaire du pays.',
                'image' => 'images/brazzaville.jpg'
            ],
            [
                'nom' => 'Pointe-Noire',
                'role' => 'Capitale économique',
                'description' => 'Située sur la côte Atlantique, elle abrite le port autonome, les activités pétrolières et de formidables plages.',
                'image' => 'images/pointe_noire.jpg'
            ],
            [
                'nom' => 'Dolisie (Loubomo)',
                'role' => 'Carrefour commercial et agricole',
                'description' => 'Située dans la vallée du Niari, c\'est la troisième ville du pays, essentielle pour les échanges et l\'agriculture.',
                'image' => 'images/dolisie.jpg'
            ],
            [
                'nom' => 'Owando',
                'role' => 'Pôle du Nord Congo',
                'description' => 'Chef-lieu de la région de la Cuvette, carrefour traversé par la rivière Kouyou, riche en traditions et en pêche.',
                'image' => 'images/owando.jpg'
            ]
        ];

        // On envoie ce tableau vers la vue 'villes' via compact()
        return view('villes', compact('villes'));
    }

    public function showVille($nom){
        // Ton tableau global de villes (tu pourrais aussi le ranger dans une variable privée ou un fichier)
        $villes = [
            'brazzaville' => [
                'nom' => 'Brazzaville',
                'role' => 'Capitale politique et administrative',
                'description' => 'Description détaillée de Brazzaville, ses quartiers, son histoire...',
                'image' => 'images/brazzaville.jpg'
            ],
            'pointe-noire' => [
                'nom' => 'Pointe-Noire',
                'role' => 'Capitale économique',
                'description' => 'Description détaillée de Pointe-Noire, son port, ses plages...',
                'image' => 'images/pointe_noire.jpg'
            ],
            [
                'nom' => 'Dolisie (Loubomo)',
                'role' => 'Carrefour commercial et agricole',
                'description' => 'Située dans la vallée du Niari, c\'est la troisième ville du pays, essentielle pour les échanges et l\'agriculture.',
                'image' => 'images/dolisie.jpg'
            ],
            [
                'nom' => 'Owando',
                'role' => 'Pôle du Nord Congo',
                'description' => 'Chef-lieu de la région de la Cuvette, carrefour traversé par la rivière Kouyou, riche en traditions et en pêche.',
                'image' => 'images/owando.jpg'
            ]
        ];

        // Vérifie si la ville existe dans le tableau, sinon affiche une erreur 404
        if (!array_key_exists($nom, $villes)) {
            abort(404, 'Ville non trouvée');
        }

        $ville = $villes[$nom];

        // On envoie les détails de cette ville spécifique vers la vue 'ville-detail'
        return view('ville-detail', compact('ville'));
    }


    public function histoire(){
        $periodes = [
            [
                'epoque' => 'XIIIe - XVIIe siècle : Les Grands Royaumes',
                'titre' => 'Les royaumes Kongo, Loango et Téké (Anzico)',
                'description' => 'Bien avant l\'arrivée des Européens, la région est structurée autour de royaumes puissants et organisés, notamment le Royaume du Kongo au sud, le Royaume de Loango sur la côte Atlantique, et le Royaume Téké (Makoko) autour du Pool Malebo.',
                'image' => 'images/royaumes_congo.jpg'
            ],
            [
                'epoque' => 'Fin XIXe siècle - 1958 : La Période Coloniale',
                'titre' => 'Explorations et Afrique-Équatoriale française (AEF)',
                'description' => 'À partir de 1880, Pierre Savorgnan de Brazza signe un traité avec le roi Makoko Iloo Ier, posant les bases de la future Brazzaville. Le territoire devient ensuite le Moyen-Congo, capitale de l\'Afrique-Équatoriale française (AEF), et joue un rôle majeur lors de la Seconde Guerre mondiale (Brazzaville capitale de la France libre en 1940, Conférence de Brazzaville en 1944).',
                'image' => 'images/brazzaville_historique.jpg'
            ],
            [
                'epoque' => '15 Août 1960 : L\'Indépendance',
                'titre' => 'Accession à la souveraineté nationale',
                'description' => 'Après avoir obtenu le statut de République autonome en novembre 1958, la République du Congo proclame officiellement son indépendance le 15 août 1960, avec l\'abbé Fulbert Youlou comme premier président.',
                'image' => 'images/independance_1960.jpeg'
            ],
            [
                'epoque' => 'De 1960 à nos jours : Évolution Contemporaine',
                'titre' => 'Construction de l\'État moderne et démocratisation',
                'description' => 'L\'histoire post-indépendance est marquée par différentes phases politiques (dont la République populaire du Congo de 1969 à 1991), la Conférence nationale souveraine de 1991 instaurant le multipartisme, et les efforts actuels de développement des infrastructures et de modernisation du pays.',
                'image' => 'images/congo_moderne.jpg'
            ]
        ];

        return view('histoire', compact('periodes'));
    }

    // ... tes autres méthodes (comme animaux(), etc.)

    public function economie(){
        // Tableau de données économiques de la République du Congo
        $donneesEconomiques = [
            'titre' => 'Panorama de l\'Économie Congolaise',
            'description' => 'Un aperçu des grands secteurs d\'activité, des ressources naturelles stratégiques et des défis financiers.',

            // Les stocks de ressources et secteurs clés
            'ressources' => [
                [
                    'nom' => 'Pétrole et Hydrocarbures',
                    'role' => 'Principal produit d\'exportation et pilier historique des recettes d\'exportation, principalement exploité au large de Pointe-Noire.'
                ],
                [
                    'nom' => 'Bois et Forêts (Bois d\'œuvre)',
                    'role' => 'Le pays dispose d\'immenses massifs forestiers (okoumé, sipo) gérés dans le cadre de politiques d\'exploitation durable.'
                ],
                [
                    'nom' => 'Port Autonome de Pointe-Noire',
                    'role' => 'Pôle logistique maritime stratégique en eau profonde, agissant comme carrefour de transit pour toute l\'Afrique centrale.'
                ],
                [
                    'nom' => 'Agriculture et Minerais',
                    'role' => 'Potentiel important en cours de diversification (manioc, palmier à huile, cultures vivrières) et gisements miniers (fer, potasse).'
                ]
            ],

            // La partie sur la dette et les défis
            'defis_financiers' => [
                'sujet_dette' => 'Gestion de la dette publique et réformes macroéconomiques engagées avec les bailleurs internationaux.',
                'strategie' => 'Volonté affichée de diversifier l\'économie pour réduire la dépendance aux fluctuations des cours mondiaux du pétrole et stimuler l\'entrepreneuriat local.'
            ]
        ];

        // On envoie ce tableau vers la vue 'economie' grâce à compact()
        return view('economie', compact('donneesEconomiques'));
    }

    // Méthode pour afficher la page des animaux avec des données statiques
    public function animaux()
    {
        // Tableau contenant toutes les données de la faune congolaise
        $animaux = [
            [
                'nom' => 'Gorille des plaines de l\'Ouest',
                'parc' => 'Parc National d\'Odzala-Kokoua',
                'habitat' => 'Forêts denses et marécageuses',
                'description' => 'Le plus grand des primates, vit en groupes familiaux dirigés par un mâle au dos argenté.',
                'image' => 'images/gorille.jpg'
            ],
            [
                'nom' => 'Éléphant de forêt',
                'parc' => 'Parc National de Nouabalé-Ndoki',
                'habitat' => 'Forêt tropicale humide',
                'description' => 'Plus petit que l\'éléphant de savane, il joue un rôle clé dans la dispersion des graines.',
                'image' => 'images/elephant.jpg'
            ],
            [
                'nom' => 'Chimpanzé',
                'parc' => 'Sanctuaire de Tchimpounga / Parcs du Nord',
                'habitat' => 'Canopée et forêts',
                'description' => 'Très intelligent, partage près de 98% de son ADN avec l\'être humain.',
                'image' => 'images/chimpanze.jpg'
            ],
            [
                'nom' => 'Bongo',
                'parc' => 'Parc National d\'Odzala-Kokoua',
                'habitat' => 'Sous-bois forestiers denses',
                'description' => 'Magnifique antilope forestière au pelage roux strié de blanc et aux longues cornes spiralées.',
                'image' => 'images/bongo.jpg'
            ],
            [
                'nom' => 'Pangolin géant',
                'parc' => 'Forêts et savanes arborées du Congo',
                'habitat' => 'Zones forestières',
                'description' => 'Mammifère insectivore protégé, reconnaissable à ses larges écailles kératinisées.',
                'image' => 'images/pangolin.jpg'
            ],
            [
                'nom' => 'Le Python de Séba',
                'parc' => 'Forêts et savanes humides du Congo',
                'habitat' => 'Zones marécageuses, rivières et forêts',
                'description' => 'Un serpent constricteur impressionnant qui peut atteindre plusieurs mètres de long, jouant un rôle clé de régulateur dans l\'écosystème.',
                'image' => 'images/python.jpg'
            ]
        ];

        // On retourne la vue 'animaux' en lui envoyant le tableau
        return view('animaux', compact('animaux'));
    }



}



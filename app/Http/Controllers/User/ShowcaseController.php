<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\TypeContenu;

class ShowcaseController extends Controller
{
    public function recit(string $slug)
    {
        $recits = $this->getRecits();
        abort_unless(isset($recits[$slug]), 404);

        $recit = (object) $recits[$slug];
        $related = collect($recits)->except($slug)->take(3)->map(fn ($r, $k) => (object) array_merge($r, ['slug' => $k]));
        $typesContenus = TypeContenu::orderBy('nom_contenu')->get();

        return view('user.showcase.recit', compact('recit', 'related', 'typesContenus'));
    }

    public function territoire(string $slug)
    {
        $territoires = $this->getTerritoires();
        abort_unless(isset($territoires[$slug]), 404);

        $territoire = (object) $territoires[$slug];
        $recits = collect($this->getRecits())->take(3)->map(fn ($r, $k) => (object) array_merge($r, ['slug' => $k]));
        $autres = collect($territoires)->except($slug)->take(4)->map(fn ($t, $k) => (object) array_merge($t, ['slug' => $k]));
        $typesContenus = TypeContenu::orderBy('nom_contenu')->get();

        return view('user.showcase.territoire', compact('territoire', 'recits', 'autres', 'typesContenus'));
    }

    public function auteur(string $slug)
    {
        $auteurs = $this->getAuteurs();
        abort_unless(isset($auteurs[$slug]), 404);

        $auteur = (object) $auteurs[$slug];
        $recits = collect($this->getRecits())->take(3)->map(fn ($r, $k) => (object) array_merge($r, ['slug' => $k]));
        $typesContenus = TypeContenu::orderBy('nom_contenu')->get();

        return view('user.showcase.auteur', compact('auteur', 'recits', 'typesContenus'));
    }

    private function getRecits(): array
    {
        return [
            'palais-royaux-abomey' => [
                'titre' => 'Les Palais royaux d’Abomey : mémoire sculptée des rois du Danxomè',
                'categorie' => 'Patrimoine',
                'region' => 'Zou · Abomey',
                'date' => '24 Nov 2026',
                'lecture' => '6 min de lecture',
                'vues' => 1840,
                'auteur' => 'Sènakpon Houngbédji',
                'auteur_slug' => 'senakpon-houngbedji',
                'auteur_photo' => 'male.jpg',
                'image' => 'images/culture/abomey.jpg',
                'chapeau' => 'Bas-reliefs en terre polychrome, trônes sculptés et récits dynastiques : plongée au cœur de l’ancienne capitale royale classée à l’UNESCO.',
                'paragraphes' => [
                    'Fondée au XVIIe siècle, la cité d’Abomey fut pendant près de trois siècles le siège du puissant royaume du Danxomè. Douze souverains s’y sont succédé, chacun édifiant son propre palais à l’intérieur d’une vaste enceinte de terre battue de plus de quarante hectares.',
                    'Sur les murs des salles d’audience, les célèbres bas-reliefs en argile modelée et peinte avec des pigments naturels ne sont pas de simples ornements. Ils constituent de véritables archives visuelles : chaque symbole, chaque animal totémique et chaque scène de bataille consigne les hauts faits du règne et les devises royales.',
                    'Aujourd’hui encore, les cours intérieures résonnent des chants de louange transmis par les griots et les familles dépositaires de la mémoire dynastique. Restauré et préservé, le site demeure un repère vivant où l’architecture de terre dialogue avec la fierté contemporaine.',
                ],
                'citation' => 'Sur les murs d’Abomey, la terre parle : chaque bas-relief est une page d’histoire que le vent n’efface pas.',
                'medias' => [
                    ['type' => 'image', 'src' => asset('images/culture/abomey.jpg'), 'titre' => 'Façade des palais royaux', 'caption' => 'Bas-reliefs restaurés et cour intérieure du palais de Glèlè.'],
                    ['type' => 'image', 'src' => asset('images/culture-beninoise.jpg'), 'titre' => 'Savoir-faire royaux', 'caption' => 'Artisanat de cour et motifs traditionnels du plateau d’Abomey.'],
                    ['type' => 'video', 'src' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Vaudou_%C3%A0_Ouidah_%283%29.webm', 'poster' => asset('images/culture/ouidah.jpg'), 'titre' => 'Cérémonie & rythmes traditionnels', 'caption' => 'Extrait vidéo d’archives culturelles du Sud-Bénin (CC BY-SA 4.0).'],
                ],
            ],
            'ganvie-architecture-lacustre' => [
                'titre' => 'Ganvié sur le lac Nokoué : l’architecture lacustre des Tofinu',
                'categorie' => 'Reportage',
                'region' => 'Atlantique · Ganvié',
                'date' => '21 Nov 2026',
                'lecture' => '5 min de lecture',
                'vues' => 1420,
                'auteur' => 'Mahugnon Dossou',
                'auteur_slug' => 'senakpon-houngbedji',
                'auteur_photo' => 'male.jpg',
                'image' => 'images/culture/ganvie.jpg',
                'chapeau' => 'Comment tout un peuple a inventé sur pilotis une cité flottante rythmée par les pirogues et les marchés sur l’eau.',
                'paragraphes' => [
                    'À l’aube, une brume légère effleure les eaux calmes du lac Nokoué. Les premières pirogues glissent déjà entre les maisons de bois rouge et de bambou dressées sur des pilotis imputrescibles.',
                    'Née au XVIIIe siècle de la quête de liberté du peuple Tofinu, Ganvié est devenue la plus grande cité lacustre d’Afrique de l’Ouest. Ici, la rue est un canal, l’école et le marché se rejoignent à la pagaie, et les parcs à poissons traditionnels — les acadjas — témoignent d’une ingénierie écologique transmise de génération en génération.',
                    'Vivre sur l’eau façonne un rapport unique au temps et à la solidarité : chaque habitation est reconstruite collectivement, et les chants des pêcheurs accompagnent le rythme des saisons lacustres.',
                ],
                'citation' => 'À Ganvié, l’eau n’est pas une frontière ; c’est la place du village qui relie chaque foyer.',
                'medias' => [
                    ['type' => 'video', 'src' => 'https://commons.wikimedia.org/wiki/Special:Redirect/file/Vue_de_vie_quotidienne_sur_l%27eau_%C3%A0_ganvi%C3%A9_au_B%C3%A9nin.webm', 'poster' => asset('images/culture/ganvie.jpg'), 'titre' => 'Vie quotidienne sur le lac Nokoué', 'caption' => 'Navigation en pirogue entre les habitations sur pilotis (CC BY-SA 4.0).'],
                    ['type' => 'image', 'src' => asset('images/culture/ganvie.jpg'), 'titre' => 'Cité lacustre à l’aube', 'caption' => 'Maisons de bois rouge et canaux principaux de Ganvié.'],
                ],
            ],
            'ouidah-cite-spirituelle' => [
                'titre' => 'Ouidah, cité spirituelle : de la Route des Esclaves au Vodoun contemporain',
                'categorie' => 'Histoire',
                'region' => 'Littoral · Ouidah',
                'date' => '18 Nov 2026',
                'lecture' => '7 min de lecture',
                'vues' => 2190,
                'premium' => true,
                'prix' => '1 500 FCFA',
                'auteur' => 'Afiavi Glèlè',
                'auteur_slug' => 'afiavi-glele',
                'auteur_photo' => 'female.jpg',
                'image' => 'images/culture/ouidah.jpg',
                'chapeau' => 'Entre recueillement historique face à l’Atlantique et ferveur des couvents, Ouidah demeure le carrefour spirituel du Bénin.',
                'paragraphes' => [
                    'Sur la côte atlantique, la Porte du Non-Retour se dresse face à l’océan comme un monument de mémoire universelle. Chaque pas le long de la Route des Esclaves rappelle la dignité et la résilience de celles et ceux qui ont traversé ces sables.',
                    'À quelques encablures, la Forêt sacrée de Kpassè et le Temple des Pythons incarnent la continuité d’une spiritualité profondément ancrée dans le respect de la nature et des ancêtres. Chaque mois de janvier, les Vodun Days rassemblent des milliers de fidèles et de visiteurs venus du monde entier.',
                    'Ouidah est ainsi une ville double et unie : gardienne d’une mémoire douloureuse et foyer rayonnant d’une philosophie vivante de paix et d’harmonie.',
                ],
                'citation' => 'Regarder l’océan à Ouidah, c’est écouter à la fois le silence de l’histoire et le battement du présent.',
            ],
            'tata-somba-atacora' => [
                'titre' => 'Les Tata Somba de l’Atacora : forteresses de terre et cosmogonie',
                'categorie' => 'Architecture',
                'region' => 'Atacora · Natitingou',
                'date' => '15 Nov 2026',
                'lecture' => '5 min de lecture',
                'vues' => 980,
                'auteur' => 'Kouagou N’Tcha',
                'auteur_slug' => 'kouagou-ntcha',
                'auteur_photo' => 'male.jpg',
                'image' => 'images/culture/pendjari.jpg',
                'chapeau' => 'Dans les montagnes du nord-ouest, chaque tourelle d’argile raconte l’équilibre entre la famille, la terre et les ancêtres.',
                'paragraphes' => [
                    'Adossées aux reliefs verdoyants de la chaîne de l’Atacora, les habitations fortifiées des Bétammaribé — appelées Tata Somba — fascinent les architectes contemporains par leur ingéniosité bioclimatique.',
                    'Construites entièrement en terre pétrie et en bois de karité ou de néré, ces maisons à deux niveaux protégeaient autrefois les familles et le bétail au rez-de-chaussée, tout en offrant une terrasse ouverte et des greniers ventilés à l’étage.',
                    'Chaque élément de la façade possède une signification spirituelle : les autels d’argile placés devant l’entrée veillent sur la maison et rappellent le lien sacré qui unit les vivants à la terre nourricière.',
                ],
                'citation' => 'Le Tata Somba n’est pas un simple abri : c’est un corps vivant qui respire avec la montagne.',
            ],
            'rythmes-sakpata-zangbeto' => [
                'titre' => 'Les rythmes Sakpata et Zangbeto : gardiens nocturnes de Porto-Novo',
                'categorie' => 'Musique & Rites',
                'region' => 'Ouémé · Porto-Novo',
                'date' => '12 Nov 2026',
                'lecture' => '4 min de lecture',
                'vues' => 3420,
                'premium' => true,
                'prix' => '1 000 FCFA',
                'auteur' => 'Adjovi Akplogan',
                'auteur_slug' => 'benedicte-sodjinou',
                'auteur_photo' => 'female.jpg',
                'image' => 'images/culture-beninoise.jpg',
                'chapeau' => 'Au cœur des quartiers historiques d’Adjatchè, les tambours parlent encore la langue des anciens rois.',
                'paragraphes' => [
                    'Lorsque la nuit tombe sur les places ombragées de Porto-Novo, les percussions annoncent la sortie du Zangbeto. Sous sa haute silhouette de raphia coloré qui tournoie avec une précision stupéfiante, il veille sur l’ordre et la cohésion du quartier.',
                    'Plus qu’un spectacle saisissant, le Zangbeto est une institution communautaire séculaire qui régule la vie sociale par la musique, le chant et le respect partagé.',
                ],
                'citation' => 'Sous le raphia qui tournoie, c’est toute la vigilance d’une communauté qui s’exprime en musique.',
            ],
            'igname-pilee-sauces-royales' => [
                'titre' => 'L’art de l’igname pilée et des sauces royales du Sud-Bénin',
                'categorie' => 'Gastronomie',
                'region' => 'Collines · Savalou',
                'date' => '09 Nov 2026',
                'lecture' => '4 min de lecture',
                'vues' => 2870,
                'auteur' => 'Bénédicte Sodjinou',
                'auteur_slug' => 'benedicte-sodjinou',
                'auteur_photo' => 'female.jpg',
                'image' => 'images/connexion-culture-beninoise.jpg',
                'chapeau' => 'De la récolte célébrée à Savalou aux tables familiales de Cotonou, voyage culinaire au pays du goût.',
                'paragraphes' => [
                    'Chaque 15 août, la cité de Savalou célèbre la fête de l’igname nouvelle. Avant que le premier tubercule ne soit partagé, les familles remercient la terre et les ancêtres pour l’abondance des récoltes.',
                    'Pilée au mortier de bois jusqu’à obtenir une pâte souple et soyeuse — l’agoun — l’igname s’accompagne de sauces parfumées à la feuille de crincrin, à l’arachide grillée ou au poisson fumé du lac.',
                ],
                'citation' => 'Partager l’igname pilée, c’est renouveler le pacte d’hospitalité qui ouvre chaque maison béninoise.',
            ],
            'benin-50-langues' => [
                'titre' => 'Parler Fon, Yoruba, Bariba et Ditammari : le Bénin des 50 langues',
                'categorie' => 'Langues',
                'region' => 'Bénin',
                'date' => '05 Nov 2026',
                'lecture' => '5 min de lecture',
                'vues' => 2510,
                'auteur' => 'Tunde Adéwalé',
                'auteur_slug' => 'senakpon-houngbedji',
                'auteur_photo' => 'male.jpg',
                'image' => 'images/culture/ouidah.jpg',
                'chapeau' => 'Comment les proverbes et chants oraux préservent la sagesse et l’humour de chaque communauté.',
                'paragraphes' => [
                    'Du fongbé parlé sur le plateau d’Abomey au baatonum des plaines du Borgou, en passant par le dendi, le yorùbá, le goun ou le ditammari, le Bénin abrite une mosaïque linguistique d’une vitalité remarquable.',
                    'Chaque langue porte une manière singulière de nommer les saisons, les liens de parenté et les nuances de la pensée. Documenter ces langues en ligne permet aux plus jeunes générations de les lire, de les écouter et de les transmettre fièrement.',
                ],
                'citation' => 'Une langue qui s’écrit et se chante est une mémoire qui ne vieillit jamais.',
            ],
        ];
    }

    private function getTerritoires(): array
    {
        return [
            'zou-abomey' => [
                'nom' => 'Zou · Abomey',
                'description' => 'Cœur historique du royaume du Danxomè, palais royaux classés à l’UNESCO et haut lieu des arts de cour.',
                'image' => 'images/culture/abomey.jpg',
                'population' => '960 000 habitants',
                'superficie' => '5 243 km²',
                'langues' => ['Fongbé', 'Mahi', 'Français'],
                'contenus_count' => 24,
                'atouts' => [
                    ['titre' => 'Palais royaux d’Abomey', 'desc' => 'Site classé au patrimoine mondial de l’UNESCO'],
                    ['titre' => 'Tapisseries & bronzes', 'desc' => 'Savoir-faire royaux des ateliers d’artisans'],
                    ['titre' => 'Fêtes dynastiques', 'desc' => 'Cérémonies annuelles et récits des griots'],
                ],
            ],
            'littoral-cotonou-ouidah' => [
                'nom' => 'Littoral · Cotonou & Ouidah',
                'description' => 'Carrefour maritime, création contemporaine, mémoire atlantique et berceau des traditions vodoun.',
                'image' => 'images/culture/ouidah.jpg',
                'population' => '1 150 000 habitants',
                'superficie' => '79 km² (Cotonou)',
                'langues' => ['Fongbé', 'Goun', 'Xwla', 'Français'],
                'contenus_count' => 31,
                'atouts' => [
                    ['titre' => 'Route des Esclaves & Porte du Non-Retour', 'desc' => 'Lieu majeur de mémoire à Ouidah'],
                    ['titre' => 'Fondation Zinsou & arts visuels', 'desc' => 'Scène artistique contemporaine dynamique'],
                    ['titre' => 'Vodun Days', 'desc' => 'Rencontre culturelle et spirituelle internationale'],
                ],
            ],
            'atlantique-ganvie-allada' => [
                'nom' => 'Atlantique · Ganvié & Allada',
                'description' => 'Cité lacustre sur le lac Nokoué, marchés flottants et berceau historique du royaume d’Allada.',
                'image' => 'images/culture/ganvie.jpg',
                'population' => '1 400 000 habitants',
                'superficie' => '3 233 km²',
                'langues' => ['Tofin', 'Aïzo', 'Fongbé'],
                'contenus_count' => 19,
                'atouts' => [
                    ['titre' => 'Cité lacustre de Ganvié', 'desc' => 'Architecture sur pilotis unique en Afrique de l’Ouest'],
                    ['titre' => 'Forêt sacrée de Kpassè', 'desc' => 'Patrimoine écologique et spirituel'],
                    ['titre' => 'Allada', 'desc' => 'Cité mère des dynasties du Sud-Bénin'],
                ],
            ],
            'atacora-natitingou' => [
                'nom' => 'Atacora · Natitingou & Pendjari',
                'description' => 'Pays des Tata Somba, reliefs montagneux du nord-ouest et réserve naturelle de la Pendjari.',
                'image' => 'images/culture/pendjari.jpg',
                'population' => '772 000 habitants',
                'superficie' => '20 499 km²',
                'langues' => ['Ditammari', 'Waama', 'Berba'],
                'contenus_count' => 15,
                'atouts' => [
                    ['titre' => 'Tata Somba', 'desc' => 'Architecture fortifiée en terre des Bétammaribé'],
                    ['titre' => 'Parc national de la Pendjari', 'desc' => 'Biodiversité exceptionnelle et savanes'],
                    ['titre' => 'Chutes de Kota', 'desc' => 'Site naturel et traditions des montagnes'],
                ],
            ],
            'oueme-porto-novo' => [
                'nom' => 'Ouémé · Porto-Novo',
                'description' => 'Capitale historique aux architectures afro-brésiliennes, musées ethnographiques et gardiens Zangbeto.',
                'image' => 'images/culture-beninoise.jpg',
                'population' => '1 100 000 habitants',
                'superficie' => '1 281 km²',
                'langues' => ['Goungbé', 'Yorùbá', 'Tori'],
                'contenus_count' => 22,
                'atouts' => [
                    ['titre' => 'Musée Honmè', 'desc' => 'Ancien palais des rois de Hogbonou'],
                    ['titre' => 'Architecture afro-brésilienne', 'desc' => 'Grande Mosquée et demeures historiques'],
                    ['titre' => 'Festival des masques', 'desc' => 'Célébration des traditions Zangbeto et Egungun'],
                ],
            ],
            'borgou-parakou-nikki' => [
                'nom' => 'Borgou · Parakou & Nikki',
                'description' => 'Terre des royaumes baatonu, fête identitaire de la Gaani et traditions équestres royales.',
                'image' => 'images/connexion-culture-beninoise.jpg',
                'population' => '1 214 000 habitants',
                'superficie' => '25 856 km²',
                'langues' => ['Baatonum', 'Dendi', 'Fulfulde'],
                'contenus_count' => 14,
                'atouts' => [
                    ['titre' => 'Fête de la Gaani à Nikki', 'desc' => 'Grande célébration culturelle et équestre'],
                    ['titre' => 'Musée en plein air de Parakou', 'desc' => 'Mémoire des peuples du Septentrion'],
                    ['titre' => 'Tissage et poterie', 'desc' => 'Artisanat traditionnel du Nord-Bénin'],
                ],
            ],
        ];
    }

    private function getAuteurs(): array
    {
        return [
            'senakpon-houngbedji' => [
                'nom_complet' => 'Sènakpon Houngbédji',
                'titre' => 'Historien & essayiste culturel',
                'langue' => 'Fongbé · Français',
                'ville' => 'Abomey, Bénin',
                'depuis' => 'Mars 2025',
                'photo' => 'male.jpg',
                'bio' => 'Chercheur passionné par l’histoire des royaumes du Bénin et la conservation des archives orales, Sènakpon documente depuis plus de dix ans les palais royaux, les chants dynastiques et les savoir-faire artisanaux.',
                'stats' => ['total' => 14, 'articles' => 9, 'photos' => 4, 'videos' => 1],
            ],
            'afiavi-glele' => [
                'nom_complet' => 'Afiavi Glèlè',
                'titre' => 'Journaliste patrimoine & photographe',
                'langue' => 'Fongbé · Goun · Français',
                'ville' => 'Ouidah, Bénin',
                'depuis' => 'Mai 2025',
                'photo' => 'female.jpg',
                'bio' => 'Installée sur la côte atlantique, Afiavi explore les passerelles entre mémoire historique, spiritualités vivantes et création contemporaine au Bénin.',
                'stats' => ['total' => 11, 'articles' => 6, 'photos' => 5, 'videos' => 0],
            ],
            'kouagou-ntcha' => [
                'nom_complet' => 'Kouagou N’Tcha',
                'titre' => 'Architecte & passeur des traditions de l’Atacora',
                'langue' => 'Ditammari · Français',
                'ville' => 'Natitingou, Bénin',
                'depuis' => 'Juillet 2025',
                'photo' => 'male.jpg',
                'bio' => 'Spécialiste de l’architecture vernaculaire en terre crue, Kouagou met en lumière l’ingéniosité des Tata Somba et les récits des montagnes du nord-ouest.',
                'stats' => ['total' => 9, 'articles' => 5, 'photos' => 3, 'videos' => 1],
            ],
            'benedicte-sodjinou' => [
                'nom_complet' => 'Bénédicte Sodjinou',
                'titre' => 'Autrice culinaire & ethnographe',
                'langue' => 'Yorùbá · Fongbé · Français',
                'ville' => 'Porto-Novo, Bénin',
                'depuis' => 'Février 2025',
                'photo' => 'female.jpg',
                'bio' => 'Bénédicte recueille les recettes familiales, les rituels de table et les musiques populaires du Sud et du Centre-Bénin.',
                'stats' => ['total' => 16, 'articles' => 10, 'photos' => 4, 'videos' => 2],
            ],
        ];
    }
}

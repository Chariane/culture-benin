<?php

namespace Database\Seeders;

use App\Models\Region;
use Illuminate\Database\Seeder;

/**
 * Enrichit les fiches des douze départements sans écraser les données éditoriales
 * déjà renseignées par l'équipe.
 */
class TerritoireEditorialSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RegionSeeder::class);

        $territoires = [
            'Alibori' => [
                'chef_lieu' => 'Kandi',
                'localisation' => 'Nord-Est',
                'description' => 'Au nord-est du Bénin, l’Alibori s’étend entre espaces de savane, vallées et zones protégées. Kandi en est le chef-lieu. La vie du territoire se raconte aussi à travers ses marchés, ses mobilités et les relations entre communautés et paysages.',
                'presentation_culturelle' => 'L’Alibori est un territoire de circulations et de rencontres, à la croisée de plusieurs espaces sahéliens et soudaniens. Ses récits, ses langues et ses pratiques varient d’une commune à l’autre. La découverte du département gagne à écouter les habitants et à situer chaque tradition dans son contexte.',
                'repere_geographique' => 'Département du nord-est du Bénin, voisin du Niger et du Nigeria. Kandi est son chef-lieu. Une partie du complexe transfrontalier W-Arly-Pendjari se trouve dans cette région du pays.',
                'source_donnees' => 'https://whc.unesco.org/en/list/749/',
            ],
            'Atacora' => [
                'chef_lieu' => 'Natitingou',
                'localisation' => 'Nord-Ouest',
                'description' => 'L’Atacora se distingue par ses reliefs, ses vallées et ses paysages de savane au nord-ouest du Bénin. Natitingou, son chef-lieu, constitue un point de départ pour découvrir les patrimoines et les milieux du département.',
                'presentation_culturelle' => 'Les patrimoines de l’Atacora s’expriment dans des architectures, des savoir-faire, des langues et des pratiques qui ne se résument pas à une seule identité. Le territoire abrite notamment une partie du Koutammakou, paysage culturel transfrontalier associé aux communautés batammariba. Les récits doivent rester liés aux voix et aux contextes de celles et ceux qui les transmettent.',
                'repere_geographique' => 'Département du nord-ouest du Bénin, organisé autour de la chaîne de l’Atacora et frontalier du Togo et du Burkina Faso. Natitingou en est le chef-lieu.',
                'source_donnees' => 'https://whc.unesco.org/en/list/1712/',
            ],
            'Atlantique' => [
                'chef_lieu' => 'Allada',
                'localisation' => 'Sud',
                'description' => 'Entre le littoral, les lagunes et les terres de l’intérieur, l’Atlantique réunit des espaces urbains et lacustres. Allada en est le chef-lieu. Ouidah, Abomey-Calavi et les rives du lac Nokoué donnent à voir des histoires et des usages très divers.',
                'presentation_culturelle' => 'L’Atlantique est marqué par des patrimoines vivants, des lieux de mémoire et des paysages habités. Ouidah porte une histoire liée aux échanges atlantiques et à la mémoire de l’esclavage ; les zones lacustres racontent d’autres rapports à l’eau, au travail et à la mobilité. Ces histoires se complètent sans se confondre.',
                'repere_geographique' => 'Département du sud du Bénin, bordé par le littoral et comprenant notamment Ouidah et Abomey-Calavi. Allada en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/projects/11/projets-phares__autres-projets/home',
            ],
            'Borgou' => [
                'chef_lieu' => 'Parakou',
                'localisation' => 'Nord-Est',
                'description' => 'Le Borgou est un vaste département du nord-est dont Parakou est le chef-lieu. Carrefour de circulation et d’échanges, il relie plusieurs paysages et bassins de vie du centre et du nord du Bénin.',
                'presentation_culturelle' => 'Le Borgou rassemble des mémoires, des langues et des pratiques diverses, portées notamment par les communautés qui vivent autour de Parakou, Nikki et des autres communes. Les fêtes, les marchés, les arts et les récits dynastiques constituent des portes d’entrée, à documenter avec leurs acteurs et leurs variantes locales.',
                'repere_geographique' => 'Département du nord-est du Bénin, au contact de l’Alibori, de l’Atacora, de la Donga et des Collines. Parakou en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Collines' => [
                'chef_lieu' => 'Dassa-Zoumé',
                'localisation' => 'Centre',
                'description' => 'Au centre du Bénin, le département des Collines associe reliefs, plaines et axes de circulation entre le sud et le nord. Dassa-Zoumé en est le chef-lieu. Ses communes offrent des paysages et des histoires qui se découvrent à l’échelle locale.',
                'presentation_culturelle' => 'Les Collines sont un espace de rencontres entre communautés, langues et pratiques. Les récits familiaux, les marchés, les savoir-faire et les formes de vie religieuse composent un patrimoine vivant pluriel. Une présentation attentive distingue les traditions de chaque lieu plutôt que de les attribuer indistinctement à tout le département.',
                'repere_geographique' => 'Département du centre du Bénin, entre le Borgou au nord et le Zou au sud. Dassa-Zoumé en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Couffo' => [
                'chef_lieu' => 'Aplahoué',
                'localisation' => 'Sud-Ouest',
                'description' => 'Le Couffo se situe dans le sud-ouest du Bénin, entre le Mono, le Zou et l’Atlantique. Aplahoué en est le chef-lieu. Les paysages agricoles, les bourgs et les marchés racontent un territoire habité et en mouvement.',
                'presentation_culturelle' => 'Les pratiques culturelles du Couffo se transmettent dans les familles, les communautés et les lieux de rassemblement. Les langues, les musiques, les cérémonies et les savoir-faire y connaissent des expressions locales variées. Leur documentation doit préciser les communes et les personnes qui en sont les sources.',
                'repere_geographique' => 'Département du sud-ouest du Bénin, frontalier du Togo et proche du littoral. Aplahoué en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Donga' => [
                'chef_lieu' => 'Djougou',
                'localisation' => 'Nord-Ouest',
                'description' => 'La Donga se trouve au nord-ouest du Bénin, entre l’Atacora et le Borgou. Djougou, son chef-lieu, est un important centre de circulation. Le département relie des espaces de savane, des terres agricoles et des communautés aux histoires diverses.',
                'presentation_culturelle' => 'La Donga porte une pluralité de langues et de pratiques, façonnée par les échanges entre communes et générations. Les récits de vie, les métiers, les musiques et les traditions orales permettent d’aborder le territoire sans réduire ses habitants à une identité unique.',
                'repere_geographique' => 'Département du nord-ouest du Bénin, entre l’Atacora et le Borgou. Djougou en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Littoral' => [
                'chef_lieu' => 'Cotonou',
                'localisation' => 'Sud – façade maritime',
                'description' => 'Le Littoral correspond au département de Cotonou, grande ville côtière et principal centre urbain du pays. Entre quartiers, marchés, lieux de création et espaces portuaires, la ville révèle un patrimoine vivant qui se transforme au quotidien.',
                'presentation_culturelle' => 'À Cotonou, les héritages se croisent avec les pratiques contemporaines : arts, musique, artisanat, cuisine, langues et sociabilités urbaines. Les quartiers ont leurs propres mémoires et usages. Les documenter demande de situer les témoignages et de reconnaître la diversité des expériences citadines.',
                'repere_geographique' => 'Département côtier du sud du Bénin, constitué de la ville de Cotonou et bordé par l’Atlantique et le lac Nokoué.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Mono' => [
                'chef_lieu' => 'Lokossa',
                'localisation' => 'Sud-Ouest',
                'description' => 'Le Mono s’étend dans le sud-ouest du Bénin, entre le Couffo, l’Atlantique et la frontière togolaise. Lokossa en est le chef-lieu. Les milieux côtiers, les cours d’eau, les terres cultivées et les villes dessinent un territoire aux paysages contrastés.',
                'presentation_culturelle' => 'Les cultures du Mono se vivent dans des environnements variés, des villes aux espaces de lagune et de campagne. Les savoir-faire, les traditions orales, les pratiques de pêche et d’agriculture prennent des formes propres aux communautés et aux saisons. Les récits publiés doivent rendre visibles ces contextes.',
                'repere_geographique' => 'Département du sud-ouest du Bénin, frontalier du Togo et ouvert sur le golfe de Guinée. Lokossa en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Ouémé' => [
                'chef_lieu' => 'Porto-Novo',
                'localisation' => 'Sud-Est',
                'description' => 'L’Ouémé s’organise autour de Porto-Novo et de la basse vallée du fleuve qui lui donne son nom. Le département relie quartiers historiques, plaines inondables, villages et espaces lacustres où les mobilités et les activités suivent aussi les rythmes de l’eau.',
                'presentation_culturelle' => 'Porto-Novo et les communes de l’Ouémé font vivre des héritages architecturaux, artistiques et linguistiques multiples. Les récits urbains, les pratiques religieuses, les arts et les savoir-faire s’inscrivent dans des histoires locales distinctes. La ville de Porto-Novo figure sur la liste indicative du patrimoine mondial de l’UNESCO.',
                'repere_geographique' => 'Département du sud-est du Bénin, organisé autour de la basse vallée de l’Ouémé et de Porto-Novo, son chef-lieu.',
                'source_donnees' => 'https://whc.unesco.org/en/tentativelists/862/',
            ],
            'Plateau' => [
                'chef_lieu' => 'Pobè',
                'localisation' => 'Sud-Est',
                'description' => 'Le Plateau se situe au sud-est du Bénin, au contact du Nigeria et de l’Ouémé. Pobè en est le chef-lieu. Les échanges frontaliers et les activités agricoles participent aux dynamiques de ses communes.',
                'presentation_culturelle' => 'Les communautés du Plateau partagent des liens culturels transfrontaliers et des histoires locales façonnées par les échanges. Les langues, les arts, les marchés et les traditions cérémonielles varient d’un lieu à l’autre. Les contenus éditoriaux gagnent à nommer les personnes et les communautés qui en parlent.',
                'repere_geographique' => 'Département du sud-est du Bénin, frontalier du Nigeria et voisin de l’Ouémé. Pobè en est le chef-lieu.',
                'source_donnees' => 'https://tourisme.gouv.bj/',
            ],
            'Zou' => [
                'chef_lieu' => 'Abomey',
                'localisation' => 'Centre-Sud',
                'description' => 'Le Zou occupe une position centrale dans le sud du Bénin. Abomey, son chef-lieu, abrite les palais royaux inscrits au patrimoine mondial de l’UNESCO. Villes, campagnes et sites historiques donnent à lire plusieurs strates de l’histoire du département.',
                'presentation_culturelle' => 'Le Zou est étroitement associé à l’histoire du royaume du Danxomè et aux palais royaux d’Abomey. Ce patrimoine matériel s’inscrit dans des mémoires, des savoir-faire et des pratiques vivantes. Les récits doivent articuler les sources historiques, les objets, les espaces et les paroles des communautés concernées.',
                'repere_geographique' => 'Département du centre-sud du Bénin. Abomey en est le chef-lieu et se trouve au cœur du site des palais royaux inscrits par l’UNESCO.',
                'source_donnees' => 'https://whc.unesco.org/en/list/323/',
            ],
        ];

        $placeholders = [
            'Région côtière comprenant plusieurs communes importantes.',
            'Région urbaine abritant la ville de Cotonou.',
            'Grande région du nord-est du Bénin.',
            'Région frontalière du Nigeria et du Niger.',
            'Région rurale avec une importante activité agricole.',
        ];

        $images = [
            'Alibori' => 'images/territoires/alibori-kandi.jpg',
            'Atacora' => 'images/culture/pendjari.jpg',
            'Atlantique' => 'images/culture/ouidah.jpg',
            'Borgou' => 'images/territoires/borgou-parakou.jpg',
            'Collines' => 'images/territoires/collines-dassa.jpg',
            'Couffo' => 'images/territoires/couffo-aplahoue.jpg',
            'Donga' => 'images/territoires/donga-djougou.jpg',
            'Littoral' => 'images/territoires/littoral-cotonou.jpg',
            'Mono' => 'images/territoires/mono-lokossa.jpg',
            'Ouémé' => 'images/territoires/oueme-porto-novo.jpg',
            'Plateau' => 'images/territoires/plateau-ketou.jpg',
            'Zou' => 'images/culture/abomey.jpg',
        ];
        $imageCredits = [
            'Alibori' => ['Abords du marché de Kandi', 'Ross.Patrick · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Abords_du_March%C3%A9_de_Kandi_vue_de_loin.jpg'],
            'Borgou' => ['Place de la municipalité de Parakou', 'UXrocks · CC BY 3.0', 'https://commons.wikimedia.org/wiki/File:Parakou2.jpg'],
            'Collines' => ['Chaos granitique à Dassa-Zoumé', 'Richedor LALEYE · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Chaos_granitique_Dassa.jpg'],
            'Couffo' => ['Mairie d’Aplahoué', 'Adoscam · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Mairie_Aplahou%C3%A9_vue_de_face.jpg'],
            'Donga' => ['Marché de Djougou', 'Abdsamad28 · CC0', 'https://commons.wikimedia.org/wiki/File:March%C3%A9_de_Djougou_01.jpg'],
            'Littoral' => ['Vue urbaine de Cotonou', 'Fadelkora · CC0', 'https://commons.wikimedia.org/wiki/File:La_ville_de_Cotonou.jpg'],
            'Mono' => ['Scène de rue à Lokossa', 'Ji-Elle · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Lokossa-Sc%C3%A8ne_de_rue_(1).jpg'],
            'Ouémé' => ['Vue de Porto-Novo', 'Henri Agbod · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Porto-Novo2023.jpg'],
            'Plateau' => ['Paysage observé à Kétou', 'Gloria SOSSA · CC BY-SA 4.0', 'https://commons.wikimedia.org/wiki/File:Paysage_observ%C3%A9_%C3%A0_K%C3%A9tou.jpg'],
        ];
        $legacyIllustrations = [
            'images/territoires/alibori.svg',
            'images/territoires/borgou.svg',
            'images/territoires/collines.svg',
            'images/territoires/couffo.svg',
            'images/territoires/donga.svg',
            'images/territoires/littoral.svg',
            'images/territoires/mono.svg',
            'images/territoires/oueme.svg',
            'images/territoires/plateau.svg',
        ];

        foreach ($territoires as $nom => $data) {
            $region = Region::where('nom_region', $nom)->first();
            if (! $region) {
                continue;
            }

            $changes = [];
            foreach (['chef_lieu', 'presentation_culturelle', 'repere_geographique', 'source_donnees'] as $field) {
                if (blank($region->{$field})) {
                    $changes[$field] = $data[$field];
                }
            }

            if (blank($region->description) || in_array($region->description, $placeholders, true)) {
                $changes['description'] = $data['description'];
            }

            if (blank($region->image_couverture)
                || $region->image_couverture === 'images/culture-beninoise.jpg'
                || in_array($region->image_couverture, $legacyIllustrations, true)) {
                $changes['image_couverture'] = $images[$nom];
                if (isset($imageCredits[$nom])) {
                    $changes['image_description'] = $imageCredits[$nom][0];
                    $changes['image_credit'] = $imageCredits[$nom][1];
                    $changes['image_source_url'] = $imageCredits[$nom][2];
                }
            }

            if (blank($region->localisation) || in_array($region->localisation, ['Sud', 'Nord', 'Nord-Est', 'Sud-Ouest'], true)) {
                $changes['localisation'] = $data['localisation'];
            }

            if ($changes) {
                $region->forceFill($changes)->save();
            }
        }
    }
}

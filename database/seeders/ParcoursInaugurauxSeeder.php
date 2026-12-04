<?php

namespace Database\Seeders;

use App\Models\Contenu;
use App\Models\ParcoursCulturel;
use App\Models\Region;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

/** Quelques itinéraires éditoriaux initiaux, modifiables ensuite dans l’administration. */
class ParcoursInaugurauxSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasTable('parcours_culturels') || ! Schema::hasTable('etapes_parcours')) {
            return;
        }

        $journeys = [
            [
                'region' => 'Atlantique',
                'titre' => 'Ouidah, mémoire et patrimoine vivant',
                'slug' => 'ouidah-memoire-et-patrimoine-vivant',
                'accroche' => 'Une journée pour parcourir les lieux de mémoire et écouter les histoires de la cité, avec attention et respect.',
                'description' => 'Ce parcours propose une découverte à pied et avec un guide local des lieux de mémoire et de patrimoine de Ouidah. Il relie des repères historiques à des espaces toujours habités et fréquentés. L’ordre des étapes et leur accessibilité doivent être confirmés avant le départ, car certains sites peuvent connaître des travaux ou des règles de visite particulières.',
                'duree_minutes' => 480,
                'point_depart' => 'Centre de Ouidah — point exact à confirmer avec un guide local',
                'conseils_pratiques' => 'Les horaires, tarifs et conditions d’accès peuvent évoluer. Vérifiez l’ouverture des sites auprès des interlocuteurs locaux ou de l’office de tourisme avant le déplacement. Certains aménagements patrimoniaux de Ouidah sont concernés par des projets de réhabilitation. Demandez l’autorisation avant de photographier les personnes et les espaces de culte.',
                'steps' => [
                    ['categorie' => 'visite', 'titre' => 'Prendre ses repères dans la cité historique', 'lieu' => 'Centre historique de Ouidah', 'heure_debut' => '08:30', 'duree_minutes' => 60, 'description' => 'Commencez par situer les lieux et le contexte de la visite avec un guide. Cette première étape aide à aborder les mémoires de la ville sans réduire son histoire à un seul récit.'],
                    ['categorie' => 'visite', 'titre' => 'Découvrir la forêt sacrée de Kpassè', 'lieu' => 'Forêt sacrée de Kpassè, Ouidah', 'heure_debut' => '09:45', 'duree_minutes' => 75, 'description' => 'Parcourez ce lieu avec les personnes habilitées et suivez les consignes locales. Les règles de visite et de photographie doivent être demandées sur place.'],
                    ['categorie' => 'visite', 'titre' => 'Explorer les repères du patrimoine de Ouidah', 'lieu' => 'Temple des Pythons et environs, Ouidah', 'heure_debut' => '11:15', 'duree_minutes' => 75, 'description' => 'Découvrez les lieux et leurs significations à travers les explications des responsables ou d’un guide local. La visite dépend des conditions d’accès du jour.'],
                    ['categorie' => 'repas', 'titre' => 'Pause déjeuner en ville', 'lieu' => 'Ouidah', 'heure_debut' => '12:45', 'duree_minutes' => 60, 'description' => 'Prévoyez une pause dans un établissement choisi sur place. Les disponibilités, les menus et les horaires varient selon le jour.'],
                    ['categorie' => 'visite', 'titre' => 'Suivre le parcours mémoriel vers le littoral', 'lieu' => 'Ouidah – secteur de Djègbadji', 'heure_debut' => '14:00', 'duree_minutes' => 120, 'description' => 'Cette étape relie les repères mémoriels de la ville au littoral. Vérifiez avant le départ l’itinéraire ouvert, les travaux éventuels et les consignes du site. Prenez le temps d’écouter les interprétations proposées par les guides et les communautés.'],
                    ['categorie' => 'pause', 'titre' => 'Temps de retour et de partage', 'lieu' => 'Ouidah', 'heure_debut' => '16:30', 'duree_minutes' => 45, 'description' => 'Gardez un moment pour revenir sur la visite, poser vos questions au guide et noter les sources ou les récits à approfondir.'],
                ],
            ],
            [
                'region' => 'Zou',
                'titre' => 'Abomey, lire les palais et leurs mémoires',
                'slug' => 'abomey-palais-et-memoires',
                'accroche' => 'Une journée autour des palais royaux, de leur architecture et des récits qui donnent sens au site.',
                'description' => 'À Abomey, l’architecture des palais royaux permet d’aborder l’histoire du royaume du Danxomè et la manière dont le pouvoir s’inscrivait dans l’espace. Ce parcours alterne visite accompagnée, temps de pause et lecture attentive des lieux. Il distingue les éléments observables, les interprétations historiques et les mémoires portées par les communautés.',
                'duree_minutes' => 420,
                'point_depart' => 'Entrée des palais royaux d’Abomey — accès à confirmer avant la visite',
                'conseils_pratiques' => 'Les palais royaux d’Abomey sont inscrits au patrimoine mondial de l’UNESCO. Confirmez les horaires, les conditions d’accès et les règles concernant les photos auprès du site avant votre visite. Privilégiez un guide autorisé et prévoyez de l’eau ainsi qu’une protection contre le soleil.',
                'content_title' => 'Les cours d’Abomey : lire l’espace avant les objets',
                'content_step' => 1,
                'steps' => [
                    ['categorie' => 'visite', 'titre' => 'Visiter les palais royaux d’Abomey', 'lieu' => 'Palais royaux d’Abomey, Abomey', 'heure_debut' => '09:00', 'duree_minutes' => 150, 'description' => 'Explorez le site avec un guide et observez l’organisation des cours, des bâtiments et des passages. Les explications permettent de replacer les espaces et les collections dans leur contexte historique.'],
                    ['categorie' => 'pause', 'titre' => 'Faire une pause et reprendre ses notes', 'lieu' => 'Abomey', 'heure_debut' => '11:45', 'duree_minutes' => 45, 'description' => 'Prenez un temps de repos après la visite. Notez les questions qui restent ouvertes et les éléments que vous souhaitez vérifier dans les sources historiques.'],
                    ['categorie' => 'repas', 'titre' => 'Déjeuner à Abomey', 'lieu' => 'Centre-ville d’Abomey', 'heure_debut' => '12:30', 'duree_minutes' => 60, 'description' => 'Choisissez un lieu de restauration en fonction des horaires et disponibilités du jour. Demandez les spécialités et produits proposés par les personnes qui les préparent.'],
                    ['categorie' => 'rencontre', 'titre' => 'Prolonger la visite par les voix locales', 'lieu' => 'Abomey — rencontre à organiser avec un guide ou un acteur culturel', 'heure_debut' => '14:00', 'duree_minutes' => 90, 'description' => 'Complétez la découverte par un échange préparé avec un guide, un médiateur ou un acteur culturel local. Cette rencontre est à organiser à l’avance et ne constitue pas une prestation garantie par la plateforme.'],
                ],
            ],
            [
                'region' => 'Atlantique',
                'titre' => 'Ganvié, découvrir un territoire d’eau',
                'slug' => 'ganvie-territoire-deau',
                'accroche' => 'Une sortie lacustre guidée pour comprendre les paysages, les circulations et les vies autour du lac Nokoué.',
                'description' => 'Cette proposition invite à découvrir Ganvié depuis l’eau, en compagnie d’un guide ou d’un opérateur local. Le parcours met l’accent sur les usages quotidiens du lac et sur les manières de rencontrer un territoire habité avec respect. Il ne s’agit pas d’observer les habitants comme un décor : demandez leur accord avant toute photo ou enregistrement.',
                'duree_minutes' => 300,
                'point_depart' => 'Embarcadère de Abomey-Calavi — confirmer le point de départ avec l’opérateur',
                'conseils_pratiques' => 'Réservez auprès d’un opérateur local et confirmez le tarif, la durée, le point d’embarquement, les conditions météo et les équipements de sécurité. Les conditions de navigation et les infrastructures peuvent évoluer. Respectez les zones de vie et demandez l’accord avant de photographier les personnes.',
                'content_title' => 'Ganvié au quotidien : habiter un paysage d’eau',
                'content_step' => 3,
                'steps' => [
                    ['categorie' => 'rencontre', 'titre' => 'Préparer la sortie avec un guide local', 'lieu' => 'Abomey-Calavi — embarcadère à confirmer', 'heure_debut' => '08:30', 'duree_minutes' => 30, 'description' => 'Retrouvez votre opérateur, vérifiez les consignes de sécurité et échangez sur le déroulement de la sortie et les règles de respect des lieux habités.'],
                    ['categorie' => 'activite', 'titre' => 'Naviguer vers Ganvié', 'lieu' => 'Lac Nokoué', 'heure_debut' => '09:00', 'duree_minutes' => 90, 'description' => 'La navigation offre un premier regard sur les chenaux, les activités du lac et les liens entre l’eau et les déplacements. Le trajet exact dépend de l’opérateur et des conditions du jour.'],
                    ['categorie' => 'visite', 'titre' => 'Découvrir Ganvié avec ses habitants', 'lieu' => 'Ganvié, lac Nokoué', 'heure_debut' => '10:30', 'duree_minutes' => 90, 'description' => 'Suivez les explications de votre guide et découvrez les espaces accessibles. Respectez les activités en cours, les lieux privés et les demandes des personnes rencontrées.'],
                    ['categorie' => 'repas', 'titre' => 'Pause et retour convenu avec l’opérateur', 'lieu' => 'Ganvié ou Abomey-Calavi selon l’offre réservée', 'heure_debut' => '12:00', 'duree_minutes' => 60, 'description' => 'La pause et le retour sont à convenir avec l’opérateur lors de la réservation. La restauration sur place n’est pas garantie par ce parcours.'],
                ],
            ],
        ];

        foreach ($journeys as $data) {
            $region = Region::where('nom_region', $data['region'])->first();
            if (! $region) {
                continue;
            }

            $contentId = isset($data['content_title'])
                ? Contenu::where('titre', $data['content_title'])->where('id_region', $region->id_region)->where('statut', 'Bon')->value('id_contenu')
                : null;

            $journey = ParcoursCulturel::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'id_region' => $region->id_region,
                    'titre' => $data['titre'],
                    'accroche' => $data['accroche'],
                    'description' => $data['description'],
                    'duree_minutes' => $data['duree_minutes'],
                    'point_depart' => $data['point_depart'],
                    'conseils_pratiques' => $data['conseils_pratiques'],
                    'statut' => 'publie',
                    'date_publication' => now(),
                ]
            );

            if ($journey->etapes()->exists()) {
                continue;
            }

            foreach ($data['steps'] as $index => $step) {
                $journey->etapes()->create([
                    ...$step,
                    'ordre' => $index + 1,
                    'id_contenu' => isset($data['content_step']) && $index + 1 === $data['content_step'] ? $contentId : null,
                ]);
            }
        }
    }
}

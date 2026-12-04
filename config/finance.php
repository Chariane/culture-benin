<?php

return [
    // Part du montant d’une vente premium attribuée à l’auteur du contenu.
    'author_share_percentage' => (float) env('AUTHOR_REVENUE_SHARE_PERCENTAGE', 40),

    // Autorise les règlements de test à tout moment. Passer à false après les tests
    // pour n’autoriser leur déclenchement que le dernier jour de chaque mois.
    'allow_anytime_settlements' => filter_var(env('FINANCE_ALLOW_ANYTIME_SETTLEMENTS', true), FILTER_VALIDATE_BOOL),
];

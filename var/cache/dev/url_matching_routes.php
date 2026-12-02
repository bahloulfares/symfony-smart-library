<?php

/**
 * This file has been auto-generated
 * by the Symfony Routing Component.
 */

return [
    false, // $matchHost
    [ // $staticRoutes
        '/admin/auteurs' => [[['_route' => 'app_admin_auteurs', '_controller' => 'App\\Controller\\Admin\\AuteursController::index'], null, null, null, false, false, null]],
        '/admin/auteurs/new' => [[['_route' => 'app_admin_auteurs_new', '_controller' => 'App\\Controller\\Admin\\AuteursController::new'], null, null, null, false, false, null]],
        '/admin/categories' => [[['_route' => 'app_admin_categories', '_controller' => 'App\\Controller\\Admin\\CategoriesController::index'], null, null, null, false, false, null]],
        '/admin/categories/new' => [[['_route' => 'app_admin_categories_new', '_controller' => 'App\\Controller\\Admin\\CategoriesController::new'], null, null, null, false, false, null]],
        '/admin' => [[['_route' => 'app_admin_dashboard', '_controller' => 'App\\Controller\\Admin\\DashboardController::index'], null, null, null, false, false, null]],
        '/admin/editeurs' => [[['_route' => 'app_admin_editeurs', '_controller' => 'App\\Controller\\Admin\\EditeursController::index'], null, null, null, false, false, null]],
        '/admin/editeurs/new' => [[['_route' => 'app_admin_editeurs_new', '_controller' => 'App\\Controller\\Admin\\EditeursController::new'], null, null, null, false, false, null]],
        '/admin/emprunts' => [[['_route' => 'app_admin_emprunts', '_controller' => 'App\\Controller\\Admin\\EmpruntsController::index'], null, null, null, false, false, null]],
        '/admin/emprunts/en-retard' => [[['_route' => 'app_admin_emprunts_retard', '_controller' => 'App\\Controller\\Admin\\EmpruntsController::enRetard'], null, null, null, false, false, null]],
        '/admin/livres' => [[['_route' => 'app_admin_livres', '_controller' => 'App\\Controller\\Admin\\LivresController::index'], null, null, null, false, false, null]],
        '/admin/livres/new' => [[['_route' => 'app_admin_livres_new', '_controller' => 'App\\Controller\\Admin\\LivresController::new'], null, null, null, false, false, null]],
        '/admin/relances' => [[['_route' => 'app_admin_relances', '_controller' => 'App\\Controller\\Admin\\RelancesController::index'], null, null, null, false, false, null]],
        '/admin/relances/analyser' => [[['_route' => 'app_admin_relances_analyser', '_controller' => 'App\\Controller\\Admin\\RelancesController::analyser'], null, ['POST' => 0], null, false, false, null]],
        '/admin/utilisateurs' => [[['_route' => 'app_admin_utilisateurs', '_controller' => 'App\\Controller\\Admin\\UtilisateursController::index'], null, null, null, false, false, null]],
        '/admin/utilisateurs/new' => [[['_route' => 'app_admin_utilisateurs_new', '_controller' => 'App\\Controller\\Admin\\UtilisateursController::new'], null, ['GET' => 0, 'POST' => 1], null, false, false, null]],
        '/etudiant' => [[['_route' => 'app_etudiant_dashboard', '_controller' => 'App\\Controller\\Etudiant\\DashboardController::index'], null, null, null, false, false, null]],
        '/etudiant/livres' => [[['_route' => 'app_etudiant_livres', '_controller' => 'App\\Controller\\Etudiant\\LivresController::index'], null, null, null, false, false, null]],
        '/etudiant/mes-reservations' => [[['_route' => 'app_etudiant_reservations', '_controller' => 'App\\Controller\\Etudiant\\ReservationsController::mesReservations'], null, null, null, false, false, null]],
        '/login' => [[['_route' => 'app_login', '_controller' => 'App\\Controller\\SecurityController::login'], null, null, null, false, false, null]],
        '/logout' => [[['_route' => 'app_logout', '_controller' => 'App\\Controller\\SecurityController::logout'], null, null, null, false, false, null]],
        '/' => [[['_route' => 'app_home', '_controller' => 'App\\Controller\\SecurityController::home'], null, null, null, false, false, null]],
    ],
    [ // $regexpList
        0 => '{^(?'
                .'|/_error/(\\d+)(?:\\.([^/]++))?(*:35)'
                .'|/admin/(?'
                    .'|auteurs/([^/]++)/(?'
                        .'|edit(*:76)'
                        .'|delete(*:89)'
                    .')'
                    .'|categories/([^/]++)/(?'
                        .'|edit(*:124)'
                        .'|delete(*:138)'
                    .')'
                    .'|e(?'
                        .'|diteurs/([^/]++)/(?'
                            .'|edit(*:175)'
                            .'|delete(*:189)'
                        .')'
                        .'|mprunts/(?'
                            .'|new/([^/]++)(*:221)'
                            .'|([^/]++)/retour(*:244)'
                        .')'
                    .')'
                    .'|livres/([^/]++)/(?'
                        .'|edit(*:277)'
                        .'|delete(*:291)'
                    .')'
                    .'|relances/([^/]++)/(?'
                        .'|valider(*:328)'
                        .'|envoyer(*:343)'
                        .'|rejeter(*:358)'
                    .')'
                .')'
                .'|/etudiant/reserv(?'
                    .'|er/([^/]++)(*:398)'
                    .'|ations/([^/]++)/annuler(*:429)'
                .')'
            .')/?$}sDu',
    ],
    [ // $dynamicRoutes
        35 => [[['_route' => '_preview_error', '_controller' => 'error_controller::preview', '_format' => 'html'], ['code', '_format'], null, null, false, true, null]],
        76 => [[['_route' => 'app_admin_auteurs_edit', '_controller' => 'App\\Controller\\Admin\\AuteursController::edit'], ['id'], null, null, false, false, null]],
        89 => [[['_route' => 'app_admin_auteurs_delete', '_controller' => 'App\\Controller\\Admin\\AuteursController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        124 => [[['_route' => 'app_admin_categories_edit', '_controller' => 'App\\Controller\\Admin\\CategoriesController::edit'], ['id'], null, null, false, false, null]],
        138 => [[['_route' => 'app_admin_categories_delete', '_controller' => 'App\\Controller\\Admin\\CategoriesController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        175 => [[['_route' => 'app_admin_editeurs_edit', '_controller' => 'App\\Controller\\Admin\\EditeursController::edit'], ['id'], null, null, false, false, null]],
        189 => [[['_route' => 'app_admin_editeurs_delete', '_controller' => 'App\\Controller\\Admin\\EditeursController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        221 => [[['_route' => 'app_admin_emprunt_new', '_controller' => 'App\\Controller\\Admin\\EmpruntsController::new'], ['reservationId'], ['POST' => 0], null, false, true, null]],
        244 => [[['_route' => 'app_admin_emprunt_retour', '_controller' => 'App\\Controller\\Admin\\EmpruntsController::retour'], ['id'], ['POST' => 0], null, false, false, null]],
        277 => [[['_route' => 'app_admin_livres_edit', '_controller' => 'App\\Controller\\Admin\\LivresController::edit'], ['id'], null, null, false, false, null]],
        291 => [[['_route' => 'app_admin_livres_delete', '_controller' => 'App\\Controller\\Admin\\LivresController::delete'], ['id'], ['POST' => 0], null, false, false, null]],
        328 => [[['_route' => 'app_admin_relances_valider', '_controller' => 'App\\Controller\\Admin\\RelancesController::valider'], ['id'], ['POST' => 0], null, false, false, null]],
        343 => [[['_route' => 'app_admin_relances_envoyer', '_controller' => 'App\\Controller\\Admin\\RelancesController::envoyer'], ['id'], ['POST' => 0], null, false, false, null]],
        358 => [[['_route' => 'app_admin_relances_rejeter', '_controller' => 'App\\Controller\\Admin\\RelancesController::rejeter'], ['id'], ['POST' => 0], null, false, false, null]],
        398 => [[['_route' => 'app_etudiant_reserver', '_controller' => 'App\\Controller\\Etudiant\\ReservationsController::reserver'], ['id'], ['POST' => 0], null, false, true, null]],
        429 => [
            [['_route' => 'app_etudiant_reservation_annuler', '_controller' => 'App\\Controller\\Etudiant\\ReservationsController::annuler'], ['id'], ['POST' => 0], null, false, false, null],
            [null, null, null, null, false, false, 0],
        ],
    ],
    null, // $checkCondition
];

<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');
$routes->get('accueil', 'Visiteur::Accueil');
$routes->match(['get', 'post'], 'creeruncompte', 'Visiteur::CreerCompte/$1');
$routes->match(['get', 'post'], 'seconnecter', 'Visiteur::seConnecter/$1');
$routes->match(['get', 'post'], 'sedeconnecter', 'Visiteur::seDeConnecter/$1');
$routes->get('liaisonparsecteur', 'Visiteur::liaisonParSecteur');
$routes->get('afficherlestarifs/(:alphanum)', 'Visiteur::afficherLesTarifs/$1');
$routes->get('visualiserhorairestraversees', 'Visiteur::afficherHorairesTraversees');
$routes->match(['get', 'post'], 'visualiserhorairestraversees/(:any)', 'Visiteur::afficherHorairesTraversees/$1');
$routes->get('reservertraversee/(:any)', 'Client::reserverTraversee/$1');
$routes->match(['get', 'post'], 'reservertraversee/(:any)', 'Client::reserverTraversee/$1');
$routes->match(['get', 'post'], 'modifiercompte', 'Client::modifierCompte/$1');
$routes->get('historiquereservation/(:alphanum)', 'Client::historiqueReservation/$1');
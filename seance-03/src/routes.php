<?php
return [
    ['GET',  '#^/$#',                       'action_accueil'],
    ['GET',  '#^/equipements$#',            'action_liste'],
    ['GET',  '#^/equipements/([0-9]+)$#',      'action_detail'],
    ['GET',  '#^/prets/nouveau$#',          'action_formulaire'],
    ['POST', '#^/prets/nouveau$#',          'action_enregistrer'],
    ['GET', '#^/prets/([0-9]+)/retour$#',     'action_retour'],
    ['POST', '#^/prets/([0-9]+)/retour$#',     'action_retour_formulaire'],
];

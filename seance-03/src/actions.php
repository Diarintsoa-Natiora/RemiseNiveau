<?php 
 function action_accueil() {
    echo '<h1>Action  : \'accueil_accueil\' </h1>';
 }

 function action_liste() {
    echo '<h1>Action  : \'action_liste\' </h1>';
 }

 function action_detail(int $id) {
    echo '<h1>Action  : \'action_detail\' </h1>';
    echo '<p>Id : ' . $id . '</p>';
 }

 function action_formulaire() {
    echo '<h1>Action  : \'action_formulaire\' </h1>';
 }

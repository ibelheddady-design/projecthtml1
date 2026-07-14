ARCHITECTURE PHP - MUNDIAPOLIS

1) Copier le dossier ProjectHtml_PHP dans :
   C:\xampp\htdocs\ProjectHtml_PHP

2) Lancer XAMPP :
   - Apache : Start
   - MySQL : Start

3) Verifier la base dans phpMyAdmin :
   http://localhost/phpmyadmin
   Base utilisee par le code : mundiapolis_academic_platform

4) Ouvrir le site :
   http://localhost/ProjectHtml_PHP/html/login.php

5) Comptes deja dans votre base :
   Admin : yassine.elalaoui@mundiapolis.ma / 123456
   Enseignant : salma.bennani@mundiapolis.ma / 123456
   Etudiant : R148596321 / 123456
   Etudiant : omar.amrani@mundiapolis.ma / 123456

6) Fichier de connexion DB :
   config/db.php
   Par defaut : root sans mot de passe, comme XAMPP.

7) Remplacement des donnees statiques :
   - login.php lit users/roles/students depuis MySQL.
   - register.php cree un vrai compte dans users, et ajoute aussi students/teachers selon le role.
   - dashboard_admin.php affiche les vrais compteurs.
   - students_list.php affiche les vrais etudiants + moyennes.
   - teachers_list.php affiche les vrais enseignants + modules.
   - modules_list.php affiche les vrais modules.
   - grades_list.php affiche les notes selon le role.
   - manage_grade.php ajoute/modifie les notes dans grades.

8) Remarque :
   Le commentaire de note et le fichier PDF dans l'ancien manage_grade.html ne sont pas stockes,
   car votre table grades ne contient pas de colonnes commentaire/cop ie. Il faut modifier la table
   si vous voulez stocker ces elements.

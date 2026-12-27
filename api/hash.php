<?php
// Outil ponctuel : affiche l'empreinte d'un mot de passe. À SUPPRIMER après usage.
header('Content-Type: text/plain; charset=utf-8');
echo password_hash((string)($_GET['p']??''), PASSWORD_DEFAULT);

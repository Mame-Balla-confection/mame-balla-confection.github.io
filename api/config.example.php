<?php
// Copiez ce fichier en config.php et remplissez les valeurs (jamais dans un dépôt public).
return [
  'db_host' => 'localhost',
  'db_name' => 'mbc_site',
  'db_user' => 'mbc_user',
  'db_pass' => 'CHANGER_MOI',
  // Identifiant de l'administration et empreinte du mot de passe.
  // Pour changer le mot de passe : ouvrez /api/hash.php?p=VOTRE_MOT_DE_PASSE une fois, copiez l'empreinte ici, puis supprimez hash.php.
  'admin_user' => 'adminmbc',
  'admin_hash' => '$2y$10$REMPLACER_PAR_L_EMPREINTE',
];

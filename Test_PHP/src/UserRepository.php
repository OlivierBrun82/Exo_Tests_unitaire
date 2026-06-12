<?php
namespace App;

class UserRepository
{
    // dans un vrai projet cette méthode exécuterai une requete en BDD
    public function FindById(int $id): ?array // on indique que l'on return null ou un tableau
    {
        // normalement requete sql mais ici on a pas besoin de vraiment l'utiliser
        return null;
    }
}

?>
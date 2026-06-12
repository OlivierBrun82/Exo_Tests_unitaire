<?php

namespace App;

class UserService
{
    // userservice reçoit le repo en paramètre -> pour en faire une propiété, c'est ce que l'on appelle l'injection de dépendance
    public function __Construct(private UserRepository $user_repository)
    {
        
    }

    public function getUserName(int $id)
    {
        // on fait appel au repo pour récupérer le user
        $user = $this->user_repository->findById($id);

        // si pas de user je retourne inconnu
        if ($user === null) {
            return "Inconnu";
        }
        return $user["nom"];
    }
}

?>
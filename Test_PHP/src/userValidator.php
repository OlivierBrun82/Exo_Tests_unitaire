<?php
namespace App;

use InvalidArgumentException;

// faire une class userValidator qui attend un tableau avec les champs mail/age/password
// vérifier que tout les champs soit présent sinon on leve une erreur
// vérifier que l'email contient un "@" ou est correspondant a une regex
// vérifier que l'age === majeur
// vérifier que le password fasse au moins 8 chars

class userValidator
{
    public function validate(array $user): bool
    {
        // vérifier que tout les champs soit remplis
        if (!isset($user['email']) || !isset($user['age']) || !isset($user['pwd'])) {
            throw new InvalidArgumentException("tout les champs sont obligatoire");
        }
        // vérifier que l'email contienne un "@"
        if(!str_contains($user['email'], "@")){
            return false;
        }
        // vérifier que l'age est supérieur à 17
        if ($user['age'] < 18) {
            return false;
        }
        // vérifier que le password est supérieur à 7 characteres
        if (strlen($user['pwd']) < 8 ) {
            return false;
        }

        return true;
    }   
};

?>
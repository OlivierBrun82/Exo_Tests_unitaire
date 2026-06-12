<?php
//namespace = chemin 
namespace App;

use Error;
use InvalidArgumentException;

// Une class calculator avec une méthode add qui additione deux nombre

    class Calculator
    {
        public function Add(int $a,int $b): int
        {
            return $a + $b;
        }
        public function Multiply(int $a,int $b): int
        {
            return $a * $b;
        }
        public function Substract(int $a,int $b): int
        {
            return $a - $b;
        }
        public function Divide(int $a,int $b) : int
        {
            if ($b === 0)
            {
                throw new InvalidArgumentException("division par 0 impossible");
            }
            return $a / $b;
        }
        public function Message(string $message): never
        {
            throw new InvalidArgumentException($message);
        }
    };
?>
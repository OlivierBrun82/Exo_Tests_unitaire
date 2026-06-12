<?php
// Déclare du namespace du fichier de test
namespace Tests;

// On importe la class de test de phpunit!
use PHPUnit\Framework\TestCase;
// On importe la class que l'on souhaite tester
use App\Calculator;
use InvalidArgumentException;

class CalculatorTest extends TestCase
{
    // chaque test doit avoir au début le mot "test" (équivalent js du "it")
    public function testAdd(): void
    {
        // on créer une instance de la classe à tester
        $calculator = new Calculator();

        // on appel la méthode à tester
        $result = $calculator->add(10,10);

        //ASSERT: assertSame
        // 1er param -> valeur attendu 2ème param -> valeur obtenu
        $this->assertSame(20,$result);
    }

    // une somme avec un zero dans le calcul
    public function testZero() : void 
    {
        $calculator = new Calculator();

        $result = $calculator->add(10,0);

        $this->assertSame(10,$result);
    }
    
    //la somme de deux nombres négatif
    public function testNegative() : void 
    {
        $calculator = new Calculator();
        
        $result = $calculator->add(-10,-10);

        $this->assertSame(-20, $result);
    }

    // multiplication de deux nombre positif
    public function testMultiplyPositive() : void 
    {
        $calculator = new Calculator();
        
        $result = $calculator->Multiply(10,10);

        $this->assertSame(100, $result);       
    }

    // multiplication de deux nombre négatif
    public function testMultiplyNegative() : void 
    {
        $calculator = new Calculator();
        
        $result = $calculator->Multiply(-10,-10);

        $this->assertSame(100, $result);       
        
    }

    // soustraction de deux nombre ositif
    public function testSubstractionPositive() : void 
    {
        $calculator = new Calculator();
        
        $result = $calculator->Substract(10,5);

        $this->assertSame(5, $result);               
    }

    // soustraction de deux nombre négatif
    public function testSubstrationNegative() : void 
    {
        $calculator = new Calculator();
        
        $result = $calculator->Substract(-10,-10);

        $this->assertSame(0, $result);               
    }

    // division de deux nombre
    public function testDivide() : void
    {
        $calculator = new Calculator();
        
        $result = $calculator->Divide(10, 2);

        $this->assertSame(5, $result);
    }

    // vérifier la division par 0
    public function testDividebyZero() : void
    {
        $calculator = new Calculator();

        // on prévient php qu'on va lever une exception
        $this->expectException(InvalidArgumentException::class);
        // le message que l'on attend
        $this->expectExceptionMessage("division par 0 impossible");

        $calculator->Divide(5, 0);
    }

}

?>
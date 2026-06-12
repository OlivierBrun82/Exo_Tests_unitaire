<?php
namespace Tests;

use App\userValidator;
use PHPUnit\Framework\TestCase;
use InvalidArgumentException;

class userValidatorTest extends TestCase
{
    //attribut
    private userValidator $validator;

    //methode
    protected function setUp() : void
    {
        $this->validator = new userValidator();
    }
    // return true pour un user valide
    public function testValidUserReturnTrue() : void
    {
        $user = [
            'email' => 'tata@gmail.com',
            'age' => 18,
            'pwd' => 'pwd123456789'
        ];

        $this->assertTrue($this->validator->validate($user));
    }
    // return false si pwd <8
    public function testInvalidPasswordREturnFalse()
    {
        $user = [
            'email' => 'tata@gmail.com',
            'age' => 18,
            'pwd' => 'pwd123'
        ];
        $this->assertFalse($this->validator->validate($user));
    }
    // return false pour un email qui ne contient pas "@"
    public function testInvalidEmailReturnFalse()
    {
        $user = [
            'email' => 'tataATgmail.com',
            'age' => 18,
            'pwd' => 'pwd123456789'
        ];
        $this->assertFalse($this->validator->validate($user));        
    }
    // return false si l'age <18
    public function testInvalidateAgeReturnFalse()
    {
        $user = [
            'email' => 'tata@gmail.com',
            'age' => 17,
            'pwd' => 'pwd123456789'
        ];
        $this->assertFalse($this->validator->validate($user));
    }
    // pete un message si il manque un champ
    public function testMissingFieldException()
    {
        $user = [
            'email' => 'tata@gmail.com',
            'pwd' => 'pwd123456789'
        ];

        $this->expectException(InvalidArgumentException::class);

        $this->expectExceptionMessage("tout les champs sont obligatoire");

        $this->validator->validate($user);
    }
}
?>


<?php
namespace Tests;
use App\UserService;
use App\UserRepository;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class UserServiceTest extends TestCase
{
    public function testGetUserNameReturnNameWhenUserExists(): void
    {
        // la méthode createMock génère un objet
        // objet par raport au paramètre (un objet qui a les même méthode mais en faux)
        $repositoryMock = $this->createMock(UserRepository::class);

        // on configure le mock quand findById est appelé avec 1
        // il retourne ce tableau au lieu d'aller en BDD
        $repositoryMock
            ->method('findById')
            ->with(1)
            ->willReturn(['nom'=>'toto', 'password'=>'totobgdu33', 'age'=>33]);

        // on inject le Mock dans le service à la place du vrai repo
        $service = new UserService($repositoryMock);

        $result = $service->getUserName(1);

        $this->assertSame('toto', $result);
    }

    public function testGetUserNameReturnInconnuWhenUserNotFound(): void
    {
        $repositoryMock = $this->createMock(UserRepository::class);

        $repositoryMock
            ->method("findById")
            ->with(1)
            ->willReturn(null);

        $service = new UserService($repositoryMock);

        $result = $service->getUserName(1);

        $this->assertSame('Inconnu', $result);
    }
}

?>
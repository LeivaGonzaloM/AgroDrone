<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $users = [
            ['email' => 'admin@agrodrone.test', 'nombre' => 'Ana', 'apellido' => 'Admin', 'roles' => ['ROLE_ADMIN'], 'password' => 'admin123'],
            ['email' => 'piloto@agrodrone.test', 'nombre' => 'Pablo', 'apellido' => 'Piloto', 'roles' => ['ROLE_PILOTO'], 'password' => 'piloto123'],
            ['email' => 'supervisor@agrodrone.test', 'nombre' => 'Sara', 'apellido' => 'Supervisor', 'roles' => ['ROLE_SUPERVISOR'], 'password' => 'supervisor123'],
        ];

        foreach ($users as $data) {
            $user = new User();
            $user->setEmail($data['email']);
            $user->setNombre($data['nombre']);
            $user->setApellido($data['apellido']);
            $user->setRoles($data['roles']);
            $user->setActivo(true);
            $user->setFechaCreacion(new \DateTime());
            $user->setPassword($this->passwordHasher->hashPassword($user, $data['password']));
            $manager->persist($user);
        }

        $manager->flush();
    }
}

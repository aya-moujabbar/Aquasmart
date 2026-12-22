<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Authentication\AuthenticationUtils;

class SecurityController extends AbstractController
{
    #[Route(path: '/login', name: 'app_login')]
    public function login(AuthenticationUtils $authenticationUtils): Response
    {
        $error = $authenticationUtils->getLastAuthenticationError();
        $lastUsername = $authenticationUtils->getLastUsername();

        return $this->render('security/login.html.twig', [
            'last_username' => $lastUsername,
            'error' => $error,
        ]);
    }

    #[Route(path: '/logout', name: 'app_logout')]
    public function logout(): void
    {
        throw new \LogicException('This method can be blank - it will be intercepted by the logout key on your firewall.');
    }

    #[Route(path: '/init-comptes', name: 'app_init_comptes')]
    public function initComptes(
        UserRepository $userRepo,
        UserPasswordHasherInterface $hasher,
        EntityManagerInterface $em
    ): Response {
        if (!$userRepo->findOneBy(['email' => 'admin@aquasmart.com'])) {
            $admin = new User();
            $admin->setEmail('admin@aquasmart.com');
            $admin->setRoles(['ROLE_ADMIN']);
            $admin->setPassword($hasher->hashPassword($admin, 'admin123'));
            $em->persist($admin);
        }

        if (!$userRepo->findOneBy(['email' => 'tech@aquasmart.com'])) {
            $tech = new User();
            $tech->setEmail('tech@aquasmart.com');
            $tech->setRoles(['ROLE_USER']);
            $tech->setPassword($hasher->hashPassword($tech, 'tech123'));
            $em->persist($tech);
        }

        $em->flush();
        $this->addFlash('success', 'Comptes Gestionnaire (Admin) et Technicien prêts !');

        return $this->redirectToRoute('app_login');
    }
}

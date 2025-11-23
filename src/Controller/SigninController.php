<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Lexik\Bundle\JWTAuthenticationBundle\Services\JWTTokenManagerInterface;

final class SigninController extends AbstractController
{
    #[Route('/signin', name: 'app_signin', methods: ['GET', 'POST'])]
    public function signin(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher, JWTTokenManagerInterface $jwtManager): Response 
    {
        if ($request->isMethod('POST')) {

            // Décoder le JSON envoyé par fetch
            $data = json_decode($request->getContent(), true);

            $firstname = $data['firstname'] ?? null;
            $lastname  = $data['lastname'] ?? null;
            $email     = $data['email'] ?? null;
            $password  = $data['password'] ?? null;

            if (!$firstname || !$lastname || !$email || !$password) {
                return $this->json(['message' => 'Tous les champs sont obligatoires'], 400);
            }

            $user = new User();
            $user->setFirstname($firstname);
            $user->setLastname($lastname);
            $user->setEmail($email);
            $user->setPassword($passwordHasher->hashPassword($user, $password));

            $em->persist($user);
            $em->flush();

            $token = $jwtManager->create($user);

            return $this->json([
                'token' => $token,
                'message' => 'Inscription réussie'
            ]);
        }

        return $this->render('signin/index.html.twig');
    }
}

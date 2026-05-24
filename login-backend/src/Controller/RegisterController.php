<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class RegisterController extends AbstractController
{
    #[Route('/api/register', name: 'api_register', methods: ['POST'])]
    public function register(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher,
        MailerInterface $mailer
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);

        if (!isset(
            $data['email'],
            $data['password'],
            $data['name'],
            $data['lastname'],
            $data['phone']
        )) {
            return $this->json([
                'message' => 'All fields are required'
            ], 400);
        }

        // Validar si ya existe
        $existingUser = $em->getRepository(User::class)
            ->findOneBy(['email' => $data['email']]);

        if ($existingUser) {
            return $this->json([
                'message' => 'User already exists'
            ], 409);
        }

        // Crear usuario
        $user = new User();
        $user->setEmail($data['email']);
        $user->setPassword(
            $passwordHasher->hashPassword($user, $data['password'])
        );
        $user->setName($data['name']);
        $user->setLastname($data['lastname']);
        $user->setPhone($data['phone']);
        $user->setIsVerified(false);

        $verificationCode = strtoupper(bin2hex(random_bytes(3)));
        $user->setVerificationCode($verificationCode);

        $em->persist($user);
        $em->flush();

        $email = (new Email())
            ->from('noreply@learning.local')
            ->to($user->getEmail())
            ->subject('Verify your account')
            ->html("
            <h1>Verify your account</h1>

            <p>Your verification code is:</p>

            <h2>$verificationCode</h2>

            <p>
                Or click this link:
            </p>

            <a href='http://localhost:3000/verify-email?code=$verificationCode'>
                Verify Account
            </a>
        ");

        $mailer->send($email);

        return $this->json([
            'message' => 'User created successfully'
        ], 201);
    }
}

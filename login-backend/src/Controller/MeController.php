<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Request;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class MeController extends AbstractController
{
    #[Route('/api/me', name: 'api_me', methods: ['GET'])]
    public function me(): JsonResponse
    {
        $user = $this->getUser();

        return $this->json([
            'id' => $user->getId(),
            'email' => $user->getEmail(),
            'name' => $user->getName(),
            'lastname' => $user->getLastname(),
            'phone' => $user->getPhone(),
        ]);
    }

    #[Route('/api/me', methods: ['PUT'])]
    public function updateMe(
        Request $request,
        EntityManagerInterface $em,
        UserPasswordHasherInterface $passwordHasher
    ): JsonResponse {

        $user = $this->getUser();

        if (!$user) {
            return $this->json([
                'message' => 'Unauthorized'
            ], 401);
        }

        $data = json_decode($request->getContent(), true);

        // Actualizar campos
        $user->setName($data['name']);
        $user->setLastname($data['lastname']);
        $user->setPhone($data['phone']);

        // Actualizar password SOLO si viene
        if (!empty($data['password'])) {

            $hashedPassword = $passwordHasher->hashPassword(
                $user,
                $data['password']
            );

            $user->setPassword($hashedPassword);
        }

        $em->flush();

        return $this->json([
            'message' => 'User updated successfully'
        ]);
    }


}

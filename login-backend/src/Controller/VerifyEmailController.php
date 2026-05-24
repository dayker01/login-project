<?php

namespace App\Controller;

use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

class VerifyEmailController extends AbstractController
{
    #[Route('/api/verify-email', methods: ['POST'])]
    public function verify(
        Request $request,
        EntityManagerInterface $em
    ): JsonResponse {

        $data = json_decode($request->getContent(), true);

        if (!isset($data['code'])) {

            return $this->json([
                'message' => 'Verification code is required'
            ], 400);
        }

        $user = $em->getRepository(User::class)
            ->findOneBy([
                'verificationCode' => $data['code']
            ]);

        if (!$user) {

            return $this->json([
                'message' => 'Invalid verification code'
            ], 400);
        }

        $user->setIsVerified(true);

        $user->setVerificationCode(null);

        $em->flush();

        return $this->json([
            'message' => 'Account verified successfully'
        ]);
    }
}
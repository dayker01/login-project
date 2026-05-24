<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class TestMailController extends AbstractController
{
    #[Route('/test-mail')]
    public function test(MailerInterface $mailer): Response
    {
        $email = (new Email())
            ->from('test@test.com')
            ->to('fake@mail.com')
            ->subject('Test Email')
            ->text('This is a test');

        $mailer->send($email);

        return new Response('Mail sent');
    }
}
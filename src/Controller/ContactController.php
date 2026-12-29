<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{JsonResponse, Response, Request};
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

#[Route('/api/contact', name: 'app_contact_')]
final class ContactController extends AbstractController
{

    public function __construct(
        private MailerInterface $mailer,
    ) {}


    #[Route('/contacter', name: 'contacter', methods: ['POST'])]
    public function contacter(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (!isset($data['titre'], $data['description'], $data['email'])) {
            return new JsonResponse(['error' => 'Données manquantes.'], Response::HTTP_BAD_REQUEST);
        }
        $email = (new Email())
            ->from($data['email'])
            ->to('viteetgourmand@example.com')
            ->subject($data['titre'])
            ->text($data['description']);
        $this->mailer->send($email);
        return new JsonResponse(['message' => 'Votre message a bien été envoyé.'], Response::HTTP_OK);
    }
}

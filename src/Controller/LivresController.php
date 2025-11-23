<?php

namespace App\Controller;

use App\Entity\Book;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\RedirectResponse;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class LivresController extends AbstractController
{
    #[Route('/livres', name: 'app_livres')]
    public function index(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->findAll();
        return $this->render('livres/index.html.twig', [
            'books' => $books,
        ]);
    }

   #[Route('/emprunter/{id}', name: 'emprunt', methods: ['GET'])]
    public function empruntLivre(Book $book, EntityManagerInterface $em): RedirectResponse
    {
        $user = $this->getUser();
        if (!$user) {
            return $this->redirectToRoute('login');
        }

        $user->addBorrowedBook($book); // fonctionne si User et Book sont correctement liés
        $em->persist($user);
        $em->flush();

        return $this->redirectToRoute('app_profile');
    }

}

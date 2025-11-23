<?php

namespace App\Controller;

use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class AccueilController extends AbstractController
{
    #[Route('/', name: 'accueil')]
    public function index(BookRepository $bookRepository): Response
    {
        // Récupérer les 4 derniers livres avec leurs relations
        $books = $bookRepository->createQueryBuilder('b')
            ->leftJoin('b.author', 'a')
            ->addSelect('a')
            ->leftJoin('b.genre', 'g')
            ->addSelect('g')
            ->leftJoin('b.media', 'm')
            ->addSelect('m')
            ->orderBy('b.id', 'DESC') // ou 'b.createdAt' si vous avez un champ createdAt
            ->setMaxResults(4) // Limite à 4 résultats
            ->getQuery()
            ->getResult();

        return $this->render('accueil/index.html.twig', [
            'books' => $books,
        ]);
    }
}
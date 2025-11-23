<?php

namespace App\Controller;

use App\Entity\Book;
use App\Entity\Media;
use App\Repository\AuthorRepository;
use App\Repository\GenreRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Vich\UploaderBundle\Storage\StorageInterface;

#[AsController]
class CreateBookWithImageController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private StorageInterface $storage,
        private AuthorRepository $authorRepository,
        private GenreRepository $genreRepository
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $uploadedFile = $request->files->get('file');
        $title = $request->request->get('title');
        $content = $request->request->get('content') ?: 'Aucun contenu';
        $authorId = $request->request->get('authorId');
        $genreId = $request->request->get('genreId');

        if (!$uploadedFile) {
            throw new BadRequestHttpException('"file" is required');
        }

        if (!$title) {
            throw new BadRequestHttpException('"title" is required');
        }

        // Créer et uploader le média
        $media = new Media();
        $media->setFile($uploadedFile);
        
        $this->entityManager->persist($media);
        $this->entityManager->flush();
        
        $contentUrl = $this->storage->resolveUri($media, 'file');
        $media->setContentUrl($contentUrl);

        // Créer le book
        $book = new Book();
        $book->setTitle($title);
        $book->setContent($content);
        $book->setMedia($media);

        // Associer l'auteur si fourni
        if ($authorId && is_numeric($authorId)) {
            $author = $this->authorRepository->find((int) $authorId);
            if ($author) {
                $book->setAuthor($author);
            }
        }

        // Associer le genre si fourni
        if ($genreId && is_numeric($genreId)) {
            $genre = $this->genreRepository->find((int) $genreId);
            if ($genre) {
                $book->setGenre($genre);
            }
        }

        $this->entityManager->persist($book);
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'content' => $book->getContent(),
            'author' => $book->getAuthor() ? [
                'id' => $book->getAuthor()->getId()
            ] : null,
            'genre' => $book->getGenre() ? [
                'id' => $book->getGenre()->getId()
            ] : null,
            'media' => [
                'id' => $media->getId(),
                'contentUrl' => $media->getContentUrl(),
                'filePath' => $media->getFilePath()
            ]
        ], 201);
    }
}
<?php

namespace App\Controller;

use App\Entity\Media;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Vich\UploaderBundle\Storage\StorageInterface;

#[AsController]
class UpdateBookImageController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private StorageInterface $storage,
        private BookRepository $bookRepository
    ) {
    }

    public function __invoke(int $id, Request $request): JsonResponse
    {
        $book = $this->bookRepository->find($id);
        
        if (!$book) {
            throw new NotFoundHttpException('Book not found');
        }

        $uploadedFile = $request->files->get('file');
        
        if (!$uploadedFile) {
            throw new BadRequestHttpException('"file" is required');
        }

        // Supprimer l'ancien média s'il existe
        if ($book->getMedia()) {
            $oldMedia = $book->getMedia();
            $book->setMedia(null);
            $this->entityManager->remove($oldMedia);
            $this->entityManager->flush();
        }

        // Créer et uploader le nouveau média
        $media = new Media();
        $media->setFile($uploadedFile);
        
        $this->entityManager->persist($media);
        $this->entityManager->flush();
        
        $contentUrl = $this->storage->resolveUri($media, 'file');
        $media->setContentUrl($contentUrl);

        // Associer au book
        $book->setMedia($media);
        
        $this->entityManager->flush();

        return new JsonResponse([
            'id' => $book->getId(),
            'title' => $book->getTitle(),
            'media' => [
                'id' => $media->getId(),
                'contentUrl' => $media->getContentUrl(),
                'filePath' => $media->getFilePath()
            ]
        ], 200);
    }
}
<?php

namespace App\Controller;

use App\Entity\Media;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpKernel\Attribute\AsController;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;
use Doctrine\ORM\EntityManagerInterface;
use Vich\UploaderBundle\Storage\StorageInterface;
use Symfony\Component\Serializer\SerializerInterface;

#[AsController]
class UploadMediaController extends AbstractController
{
    public function __construct(
        private EntityManagerInterface $entityManager,
        private StorageInterface $storage,
        private SerializerInterface $serializer
    ) {
    }

    public function __invoke(Request $request): JsonResponse
    {
        $uploadedFile = $request->files->get('file');
        
        if (!$uploadedFile) {
            throw new BadRequestHttpException('"file" is required');
        }

        $media = new Media();
        $media->setFile($uploadedFile);
        
        // Persist d'abord pour que VichUploader traite le fichier
        $this->entityManager->persist($media);
        $this->entityManager->flush();
        
        // Générer l'URL après le flush
        $contentUrl = $this->storage->resolveUri($media, 'file');
        $media->setContentUrl($contentUrl);
        
        $this->entityManager->flush();

        // Sérialiser l'entité en JSON
        $data = $this->serializer->serialize($media, 'json', ['groups' => 'read']);

        return new JsonResponse($data, 201, [], true);
    }
}
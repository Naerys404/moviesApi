<?php

namespace App\Controller;

use JsonException;
use App\Entity\Movie;
use App\Repository\CategoryRepository;
use App\Repository\DirectorRepository;
use App\Repository\MovieRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

final class MoviesController extends AbstractController
{
    public function __construct(
        private MovieRepository $movieRepository,
        private UserRepository $userRepository,
        private CategoryRepository $categoryRepository,
        private DirectorRepository $directorRepository,
        private SerializerInterface $serializer,
        private EntityManagerInterface $em
    ) {}

    #[Route('/movies', name: 'app_movies', methods: ['GET'])]
    public function index(): JsonResponse
    {
        try {
            $movies = $this->movieRepository->findAll();

            return $this->json($movies, 200, [], ['groups' => 'movie:readAll']);
        } catch (JsonException $e) {
            return new JsonResponse('Erreur lors de la récupération', 404);
        }
    }

    #[Route('/movies/{id}', name: 'app_movies_id', methods: ['GET'])]
    public function movie(int $id): JsonResponse
    {
        try {
            $movie = $this->movieRepository->find($id);

            return $this->json($movie, 200, [], ['groups' => 'movie:readID']);
        } catch (JsonException $e) {
            return new JsonResponse('Erreur lors de la récupération', 404);
        }
    }

    #[Route('/movies/add', name: 'app_movies_add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        try {
            $data = $request->getContent();

            $tabData =  $this->serializer->deserialize($data, Movie::class, 'json');
            $movie = new Movie();
            $movie->setTitleMovie($tabData['title_movie'])
                ->setSynopsisMovie($tabData['synopsis_movie'])
                ->setImageCover($tabData['image_cover'])
                ->setCreatedAt(new \DateTimeImmutable())
                ;

        
            $user = $this->userRepository->find($tabData['user']['id']);
            $cat = $this->categoryRepository->find($tabData['category']['id']);
            $dir = $this->directorRepository->find($tabData['director']['id']);

            
            $movie->setUser($user)->addCategory($cat)->addDirector($dir);

            $this->em->persist($movie);

            $this->em->flush();

            return $this->json(['message' => 'Demande effectué avec succès'],200);
            
            } catch(BadRequestException $r){
                return new JsonResponse("Erreur lors de l'ajout.");
            }

    }
}

<?php

namespace App\Controller;

use App\Entity\JobOffer;
use App\Repository\JobOfferRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/api/jobs', name: 'api_jobs_')]
class JobController extends AbstractController
{
    // GET (Всі вакансії)
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(JobOfferRepository $repository): JsonResponse
    {
        $jobs = $repository->findAll();
        
        $data = [];
        foreach ($jobs as $job) {
            $data[] = [
                'id' => $job->getId(),
                'title' => $job->getTitle(),
                'description' => $job->getDescription(),
                'company' => $job->getCompany(),
            ];
        }

        return new JsonResponse($data, Response::HTTP_OK);
    }

    // POST (Створення)
    #[Route('', name: 'create', methods: ['POST'])]
    public function create(Request $request, EntityManagerInterface $em): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['title']) || empty($data['description']) || empty($data['company'])) {
            return new JsonResponse(['error' => 'Missing required fields'], Response::HTTP_BAD_REQUEST);
        }

        $job = new JobOffer();
        $job->setTitle($data['title']);
        $job->setDescription($data['description']);
        $job->setCompany($data['company']);

        $em->persist($job);
        $em->flush();

        return new JsonResponse([
            'id' => $job->getId(),
            'title' => $job->getTitle(),
            'description' => $job->getDescription(),
            'company' => $job->getCompany(),
        ], Response::HTTP_CREATED);
    }

    // GET (Один запис)
    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(int $id, JobOfferRepository $repository): JsonResponse
    {
        $job = $repository->find($id);

        if (!$job) {
            return new JsonResponse(['error' => 'Vacancy not found in Symfony DB'], Response::HTTP_NOT_FOUND);
        }

        return new JsonResponse([
            'id' => $job->getId(),
            'title' => $job->getTitle(),
            'description' => $job->getDescription(),
            'company' => $job->getCompany(),
        ], Response::HTTP_OK);
    }

    // PATCH (Оновлення)
    #[Route('/{id}', name: 'update', methods: ['PATCH'])]
    public function update(int $id, Request $request, EntityManagerInterface $em): JsonResponse
    {
        $job = $em->getRepository(JobOffer::class)->find($id);

        if (!$job) {
            return new JsonResponse(['error' => 'Job not found'], Response::HTTP_NOT_FOUND);
        }

        $data = json_decode($request->getContent(), true);

        if (isset($data['title'])) {
            $job->setTitle($data['title']);
        }
        if (isset($data['company'])) {
            $job->setCompany($data['company']);
        }
        if (isset($data['description'])) {
            $job->setDescription($data['description']);
        }

        $em->flush();

        return new JsonResponse([
            'id' => $job->getId(),
            'title' => $job->getTitle(),
            'description' => $job->getDescription(),
            'company' => $job->getCompany()
        ], Response::HTTP_OK);
    }   

    // DELETE (Видалення)
    #[Route('/{id}', name: 'delete', methods: ['DELETE'])]
    public function delete(int $id, JobOfferRepository $repository, EntityManagerInterface $em): JsonResponse
    {
        $job = $repository->find($id);

        if (!$job) {
            return new JsonResponse(['error' => 'Vacancy already deleted or does not exist'], Response::HTTP_NOT_FOUND);
        }

        $em->remove($job);
        $em->flush();

        return new JsonResponse(null, Response::HTTP_NO_CONTENT);
    }
}
<?php

namespace App\Controller;

use App\Entity\Event;
use App\Form\EventType;
use App\Repository\EventRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/event', name: 'event_')]
final class EventController extends AbstractController
{

    #[Route('/', name: 'search', methods: ['GET'])]
    public function search(Request $request): Response
    {
        $ville = $request->query->get('ville');
        $date = $request->query->get('date');

        $client = HttpClient::create();
        $query = [
            'dataset' => 'evenements-publics-openagenda',
            'rows' => 20
        ];

        if ($ville) {
            $query['q'] = $ville;
        }

        if ($date) {
            $query['refine.daterange_fr'] = $date;
        }

        $response = $client->request(
            'GET',
            'https://public.opendatasoft.com/api/records/1.0/search/',
            ['query' => $query]
        );

        $data = $response->toArray();
        $events = [];

        foreach ($data['records'] as $record) {
            $fields = $record['fields'] ?? [];

            // Gestion du thumbnail
            $thumbnail = $fields['thumbnail'] ?? null;
            if ($thumbnail && !str_starts_with($thumbnail, 'http')) {
                $thumbnail = 'https://public.opendatasoft.com' . $thumbnail;
            }

            $events[] = [
                'title' => $fields['title_fr'] ?? null,
                'date' => $fields['daterange_fr'] ?? null,
                'description' => $fields['description_fr'] ?? null,
                'location' => $fields['location_name'] ?? null,
                'address' => $fields['location_address'] ?? null,
                'thumbnail' => $thumbnail,
                'url' => $fields['canonicalurl'] ?? null,
            ];
        }

        return $this->render('event/index.html.twig', [
            'events' => $events,
            'ville' => $ville,
            'date' => $date,
        ]);
    }

    #[Route('/{id}', name: 'show', methods: ['GET'])]
    public function show(Event $event): Response
    {
        return $this->render('event/show.html.twig', [
            'event' => $event,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_event_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EventType::class, $event);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_event_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('event/edit.html.twig', [
            'event' => $event,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, Event $event, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete' . $event->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($event);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_event_index', [], Response::HTTP_SEE_OTHER);
    }
}

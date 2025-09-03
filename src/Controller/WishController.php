<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Wish;
use App\Form\CommentType;
use App\Form\WishType;
use App\Repository\CommentRepository;
use App\Repository\WishRepository;
use App\Util\CensuratorService;
use App\Utils\FileManager;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/wish', name: 'wish_')]
class WishController extends AbstractController
{
    #[Route('/', name: 'list')]
    public function index(WishRepository $wishRepository): Response
    {
        $wishes = $wishRepository->findAllOrderByDate();

        return $this->render('wish/index.html.twig', [
            'wishes' => $wishes,
        ]);
    }

    #[Route('/wish/{id}', name: 'details')]
    public function show(
        Wish $wish,
        Request $request,
        EntityManagerInterface $em,
        CommentRepository $commentRepository
    ): Response
    {
        $comment = new Comment();
        $form = $this->createForm(CommentType::class, $comment);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $comment->setWish($wish);
            $comment->setAuthor($this->getUser() ? $this->getUser()->getUsername() : 'Anonyme');
            $comment->setCreatedAt(new \DateTimeImmutable());

            $em->persist($comment);
            $em->flush();

            $this->addFlash('success', 'Commentaire ajouté avec succès !');

            return $this->redirectToRoute('wish_details', ['id' => $wish->getId()]);
        }

        $comments = $commentRepository->findBy(['wish' => $wish], ['createdAt' => 'DESC']);

        return $this->render('wish/details.html.twig', [
            'wish' => $wish,
            'form' => $form,
            'comments' => $comments,
        ]);
    }


    #[Route('/create', name: 'create')]
    #[IsGranted("ROLE_USER", message: "Page non trouvée", statusCode: 404)]
    public function create(
        EntityManagerInterface $entityManager,
        Request                $request,
        FileManager            $fileManager
    ): Response
    {
        $user = $this->getUser();
        $username = $user ? $user->getUsername() : 'anonymous';

        $wish = new Wish();
        $wish->setAuthor($username);

        $wishForm = $this->createForm(WishType::class, $wish);
        $wishForm->handleRequest($request);

        if ($wishForm->isSubmitted() && $wishForm->isValid()) {
            $file = $wishForm->get('backdrop_file')->getData();

            if ($file instanceof UploadedFile) {
                // Upload via FileManager
                $filename = $fileManager->upload($file, 'uploads/backdrops', $wish->getTitle());
                if ($filename) {
                    $wish->setBackdrop($filename);
                } else {
                    $this->addFlash('warning', 'L’image n’a pas pu être enregistrée.');
                }
            }

            $wish->setIsPublished(true);
            $wish->setDateCreated(new \DateTime());

            try {
                $entityManager->persist($wish);
                $entityManager->flush();
                $this->addFlash('success', 'Le souhait a bien été enregistré.');

                return $this->redirectToRoute('wish_details', ['id' => $wish->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('danger', 'Le souhait n’a pas pu être enregistré.');
            }
        }

        return $this->render('wish/create.html.twig', [
            'wishForm' => $wishForm,
            'is_edit' => false
        ]);
    }

    #[Route('/edit/{id}', name: 'edit', requirements: ["id" => "\d+"])]
    #[IsGranted("ROLE_USER", message: "Page non trouvée", statusCode: 404)]
    public function edit(
        int $id,
        WishRepository $wishRepository,
        Request $request,
        FileManager $fileManager
    ): Response {
        $wish = $wishRepository->find($id);
        if (!$wish) {
            throw $this->createNotFoundException('Souhait introuvable.');
        }

        $wishForm = $this->createForm(WishType::class, $wish);
        $wishForm->handleRequest($request);

        if ($wishForm->isSubmitted() && $wishForm->isValid()) {
            $file = $wishForm->get('backdrop')->getData();

            if ($file instanceof UploadedFile) {
                if ($wish->getBackdrop()) {
                    $fileManager->delete(
                        $this->getParameter('kernel.project_dir') . '/public/uploads/backdrops',
                        $wish->getBackdrop()
                    );
                }

                $filename = $fileManager->upload(
                    $file,
                    $this->getParameter('kernel.project_dir') . '/public/uploads/backdrops',
                    $wish->getTitle()
                );
                $wish->setBackdrop($filename);
            }

            try {
                $wishRepository->save($wish, true);
                $this->addFlash('success', 'Le souhait a bien été mis à jour.');

                return $this->redirectToRoute('wish_details', ['id' => $wish->getId()]);
            } catch (\Exception $e) {
                $this->addFlash('danger', 'Le souhait n’a pas pu être mis à jour.');
            }
        }

        return $this->render('wish/create.html.twig', [
            'wishForm' => $wishForm,
            'is_edit' => true,
            'wish' => $wish
        ]);
    }
}

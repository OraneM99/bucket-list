<?php

namespace App\Controller;

use App\Entity\Comment;
use App\Entity\Wish;
use App\Form\CommentType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class CommentController extends AbstractController
{

    #[Route('/wishes/{id}/comments/create', name: 'comment_create', methods: ['GET', 'POST'])]
    #[IsGranted("ROLE_USER")]
    public function create(?Wish $wish, Request $request, EntityManagerInterface $em): Response
    {
        if (!$wish) {
            throw $this->createNotFoundException('This wish do not exists!');
        }
        $comment = new Comment();
        $comment->setAuthor($this->getUser());
        $comment->setWish($wish);
        $commentForm = $this->createForm(CommentType::class, $comment);
        $commentForm->handleRequest($request);
        if ($commentForm->isSubmitted() && $commentForm->isValid()) {
            $em->persist($comment);
            $em->flush();
            $this->addFlash('success', 'Comment successfully added!');
            return $this->redirectToRoute('wish_details', [
                'id' => $wish->getId()
            ]);
        }
        return $this->render('wish/create.html.twig', [
            'commentForm' => $commentForm
        ]);
    }
}
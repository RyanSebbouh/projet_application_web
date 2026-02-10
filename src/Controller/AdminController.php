<?php

namespace App\Controller;

use App\Repository\ArticleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class AdminController extends AbstractController
{
    #[Route('/admin', name: 'app_admin')]
    #[IsGranted('ROLE_ADMIN')]
    public function index(ArticleRepository $articleRepository): Response
    {
        // Je récupère tous les articles et je les envoie à la vue sous le nom 'articles'
        return $this->render('admin/index.html.twig', [
            'articles' => $articleRepository->findAll(),
        ]);
    }
}
<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route; 

class AnnotationController extends AbstractController
{
    /**
     * Forma antiga de definir rotas usando anotações
     * @Route("/annotation", name="annotation")
     */    public function index(): Response
    {
        return $this->render('annotation/index.html.twig');
    }

    // Nova forma de definir rotas usando anotações (Nativo PHP 8+)
    #[Route("/annotation/{id}", name: "annotation_id")]
    public function showId($id): Response
    {
        return new Response('<h1>Annotation Controller ID: #' . $id . '</h1>');
    }
}
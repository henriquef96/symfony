<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

// Classe do controller principal, as rotas são definidas  no arquivo routes.yaml
class AppController extends AbstractController
{
    // Metodo da rota principal, definida no arquivo routes.yaml
    public function index(): Response
    {
        return new Response('<h1>First Controller</h1>');
    }
    // Metodo da rota secundária, definida no arquivo routes.yaml
    public function secondcontroller($name): Response
    {
        return new Response('<h1>Second Controller: ' . $name . '</h1>');
    }
}

<?php

namespace App\Controller;

use App\Repository\OrderRepository;
use App\Repository\PeopleRepository;
use App\Repository\DishRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        OrderRepository $orderRepo,
        PeopleRepository $peopleRepo,
        DishRepository $dishRepo
    ): Response {
        return $this->render('home/index.html.twig', [
            'total_orders' => $orderRepo->count([]),
            'total_peoples' => $peopleRepo->count([]),
            'total_dishes' => $dishRepo->count([]),
            'recent_orders' => $orderRepo->findBy([], ['id' => 'DESC'], 5),
        ]);
    }
}

<?php

namespace App\Controller;

use App\Repository\OrdersRepository;
use App\Repository\CarsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CarshowroomController extends AbstractController
{
     
    #[Route('/list', name: 'list')]
    public function list(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('u.name', 'count(o.id) as k')
            ->join('o.users', 'u')
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshowroom/list.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/stat', name: 'stat')]
    public function stat(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('SUM(c.price) as sum', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->groupBy('o.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshowroom/index.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/fav', name: 'fav')]
    public function fav(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('SUM(c.price) as sum', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->orderBy('SUM(c.price)', 'DESC')
            ->groupBy('u.id')
            ->getQuery()
            ->setMaxResults(3)
            ->getResult();
        return $this->render('carshowroom/index.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/avg', name: 'avg')]
    public function avg(OrdersRepository $ordersRepository): Response
    {
        $orders = $ordersRepository->createQueryBuilder('o')
            ->select('AVG(c.price) as avg', 'u.name')
            ->join('o.cars', 'c')
            ->join('o.users', 'u')
            ->orderBy('AVG(c.price)', 'DESC')
            ->groupBy('u.id')
            ->getQuery()
            ->getResult();
        return $this->render('carshowroom/avg.html.twig', [
            'orders' => $orders,
        ]);
    }
    #[Route('/expensive', name: 'expensive')]
    public function expensive(CarsRepository $carsRepository): Response
    {
        $cars = $carsRepository->createQueryBuilder('c')
            ->select('c.price', 'c.name')
            ->orderBy('c.price', 'DESC')
            ->groupBy('c.id')
            ->getQuery()
            ->setMaxResults(1)
            ->getResult();
        return $this->render('carshowroom/expensive.html.twig', [
            'cars' => $cars,
        ]);
    }
}
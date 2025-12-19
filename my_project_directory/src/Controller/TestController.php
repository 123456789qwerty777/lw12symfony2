<?php

namespace App\Controller;

use App\Entity\Users;
use App\Entity\Cars;
use App\Entity\Orders;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class TestController extends AbstractController
{
    #[Route('/fill-test-data', name: 'fill_test_data')]
    public function fillTestData(EntityManagerInterface $em): Response
    {
        $user1 = new Users();
        $user1->setName('Иван Петров');
        $user1->setEmail('ivan@example.com');
        
        $user2 = new Users();
        $user2->setName('Мария Сидорова');
        $user2->setEmail('maria@example.com');
        
        $user3 = new Users();
        $user3->setName('Алексей Иванов');
        $user3->setEmail('alex@example.com');
        
        $em->persist($user1);
        $em->persist($user2);
        $em->persist($user3);
        $em->flush();

        $car1 = new Cars();
        $car1->setName('Toyota Camry');
        $car1->setPrice(25000);
        
        $car2 = new Cars();
        $car2->setName('BMW X5');
        $car2->setPrice(60000);
        
        $car3 = new Cars();
        $car3->setName('Honda Civic');
        $car3->setPrice(22000);
        
        $car4 = new Cars();
        $car4->setName('Audi A4');
        $car4->setPrice(40000);
        
        $em->persist($car1);
        $em->persist($car2);
        $em->persist($car3);
        $em->persist($car4);
        $em->flush();

        $order1 = new Orders();
        $order1->setUsers($user1);
        $order1->addCar($car1);
        $order1->addCar($car3);
        
        $order2 = new Orders();
        $order2->setUsers($user2);
        $order2->addCar($car2);
        
        $order3 = new Orders();
        $order3->setUsers($user3);
        $order3->addCar($car4);
        $order3->addCar($car1);
        
        $em->persist($order1);
        $em->persist($order2);
        $em->persist($order3);
        $em->flush();

        return new Response('Тестовые данные успешно добавлены!');
    }
}
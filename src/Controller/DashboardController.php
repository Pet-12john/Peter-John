<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DashboardController extends AbstractController
{
    #[Route('/dashboard', name: 'app_dashboard')]
    public function index(): Response
    {
        $stats = [
            'total_sales' => '152,000.00',
            'orders_count' => 120,
            'products_count' => 58,
            'visitors' => 450,
        ];

        $recentOrders = [
            ['id' => 101, 'customer_name' => 'Juan Dela Cruz', 'total' => '1,500.00'],
            ['id' => 102, 'customer_name' => 'Maria Santos', 'total' => '2,300.00'],
            ['id' => 103, 'customer_name' => 'Pedro Reyes', 'total' => '980.00'],
        ];

        return $this->render('home/index.html.twig', [
            'admin_name' => 'Pijay',
            'stats' => $stats,
            'recent_orders' => $recentOrders,
        ]);
    }
}

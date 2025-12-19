<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\User;
use Carbon\Carbon;
class AdminController extends Controller
{



    public function index()
    {
        // Total des commandes
        $numberOrders = Order::count();

        // 10 dernières commandes
        $orders = Order::with('user')->latest()->take(10)->get();

        // Commandes passées aujourd'hui
        $ordersToday = Order::whereDate('created_at', Carbon::today())->count();

        // Nombre total de clients (supposons que tous les utilisateurs sont clients)
        $customersCount = User::count();

        // Nouveaux clients dans les 2 derniers jours
        $newCustomers = User::where('created_at', '>=', Carbon::now()->subDays(2))->count();
        //  Total des gains du mois en cours
        $monthlyEarnings = Order::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->where('status', 'completed')
            ->orWhere('status', 'processing')
            ->sum('total');

        // Envoyer les données à la vue
        return view('admin.dashboard', compact(
            'orders',
            'numberOrders',
            'ordersToday',
            'customersCount',
            'newCustomers',
            'monthlyEarnings'
        ));
    }

}

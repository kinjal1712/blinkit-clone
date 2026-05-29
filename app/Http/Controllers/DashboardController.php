<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use DB;

class DashboardController extends Controller
{
    public function index()
    {
        // =========================
        // CARDS
        // =========================

        $totalOrders =
        Order::count();

        $totalSales =
        Order::where('payment_status','paid')
        ->sum('total_amount');

        $totalProducts =
        Product::count();

        $totalUsers =
        User::count();

        // =========================
        // RECENT ORDERS
        // =========================

        $latestOrder =
        Order::latest()
        ->take(6)
        ->get();

        // =========================
        // DAY-WISE SALES GRAPH
        // LAST 7 DAYS
        // =========================

        $salesData =
        Order::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total_amount) as total')
        )
        ->where('payment_status','paid')
        ->whereDate(
            'created_at',
            '>=',
            Carbon::now()->subDays(6)
        )
        ->groupBy('date')
        ->orderBy('date')
        ->get();

        $salesLabels = [];
        $salesTotals = [];

        for($i = 6; $i >= 0; $i--)
        {
            $date =
            Carbon::now()
            ->subDays($i)
            ->format('Y-m-d');

            $formattedDate =
            Carbon::parse($date)
            ->format('D');

            $salesLabels[] =
            $formattedDate;

            $found =
            $salesData
            ->firstWhere('date',$date);

            $salesTotals[] =
            $found ? $found->total : 0;
        }

        // =========================
        // TOP PRODUCTS
        // =========================

        $topProducts =
        Product::withCount('variants')
        ->latest()
        ->take(5)
        ->get();

        return view(
            'dashboard',
            compact(
                'totalOrders',
                'totalSales',
                'totalProducts',
                'totalUsers',
                'latestOrder',
                'salesLabels',
                'salesTotals',
                'topProducts'
            )
        );
    }
}

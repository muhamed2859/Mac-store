<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\category;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = today();
        $firstMonth = $today->copy()->startOfMonth()->subMonths(11);

        $products = Product::with(['category', 'img'])
            ->orderByDesc('updated_at')
            ->get();
        $categories = category::query()
            ->with(['product:id,category_id,count'])
            ->orderBy('name')
            ->get();

        $months = collect(range(0, 11))
            ->map(fn (int $offset) => $firstMonth->copy()->addMonths($offset));

        $productsByCreatedMonth = $products->groupBy(
            fn (Product $product) => $product->created_at->format('Y-m')
        );
        $productsByUpdatedMonth = $products
            ->filter(fn (Product $product) => $product->updated_at->gt($product->created_at))
            ->groupBy(fn (Product $product) => $product->updated_at->format('Y-m'));

        $chartData = [
            'monthLabels' => $months->map(fn ($month) => $month->format('M Y'))->all(),
            'monthlyProductAdditions' => $months
                ->map(fn ($month) => $productsByCreatedMonth->get($month->format('Y-m'), collect())->count())
                ->all(),
            'monthlyProductUpdates' => $months
                ->map(fn ($month) => $productsByUpdatedMonth->get($month->format('Y-m'), collect())->count())
                ->all(),
            'categoryLabels' => $categories->pluck('name')->all(),
            'stockByCategory' => $categories
                ->map(fn (category $category) => (int) $category->product->sum('count'))
                ->all(),
            'stockLabels' => ['Healthy stock', 'Low stock', 'Out of stock'],
            'stockCounts' => [
                $products->where('count', '>', 5)->count(),
                $products->where('count', '>', 0)->where('count', '<=', 5)->count(),
                $products->where('count', 0)->count(),
            ],
        ];

        return view('dashboard.pages.index', [
            'today' => $today,
            'products' => $products,
            'categories' => $categories,
            'productCount' => $products->count(),
            'stockCount' => (int) $products->sum('count'),
            'categoryCount' => $categories->count(),
            'lowStockCount' => $products->where('count', '<=', 5)->count(),
            'chartData' => $chartData,
        ]);
    }
}

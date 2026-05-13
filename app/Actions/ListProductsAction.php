<?php

declare(strict_types=1);

namespace App\Actions;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Lorisleiva\Actions\Concerns\AsAction;

class ListProductsAction
{
    use AsAction;

    public function handle(?array $categorySlugs = null)
    {
        $query = Product::query()->with('categories');

        if ($categorySlugs) {
            $query->whereHas('categories', function ($q) use ($categorySlugs) {
                $q->whereIn('slug', $categorySlugs);
            });
        }

        return $query->get();
    }

    public function asController(Request $request): Response
    {
        $selectedCategories = $request->input('categories');

        if (is_string($selectedCategories)) {
            $selectedCategories = explode(',', $selectedCategories);
        }

        $products = $this->handle($selectedCategories);
        $categories = Category::all();

        return Inertia::render('Catalogue/Index', [
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'categories' => $selectedCategories ?? [],
            ],
        ]);
    }
}

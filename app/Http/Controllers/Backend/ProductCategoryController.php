<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveCatalogRequest;
use App\Models\ProductCategory;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Services\CatalogEditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $records = ProductCategory::query()->withCount('products')->ordered()->paginate(20);

        return view('backend.catalog.index', compact('records') + [
            'productMode' => false, 'resource' => 'product-categories',
        ]);
    }

    public function create(): View
    {
        return $this->edit(new ProductCategory(['display_order' => 0]));
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('backend.catalog.edit', [
            'record' => $productCategory,
            'productMode' => false,
            'resource' => 'product-categories',
        ]);
    }

    public function show(ProductCategory $productCategory): Response
    {
        return response()->view('backend.catalog.category-preview', [
            'category' => $productCategory->load('image'),
        ])->header('Cache-Control', 'private, no-store');
    }

    public function store(SaveCatalogRequest $request, CatalogEditor $editor): RedirectResponse
    {
        return $this->update($request, new ProductCategory, $editor);
    }

    public function update(SaveCatalogRequest $request, ProductCategory $productCategory, CatalogEditor $editor): RedirectResponse
    {
        $record = $request->saveWithImages(fn (array $attributes) => $editor->save($productCategory, $attributes));

        return to_route('backend.product-categories.edit', $record)->with('status', __('catalog.saved'));
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        DB::transaction(function () use ($productCategory) {
            $category = ProductCategory::query()->lockForUpdate()->findOrFail($productCategory->id);
            if ($category->products()->exists()) {
                throw ValidationException::withMessages(['category' => __('catalog.category_in_use')]);
            }
            $category->delete();
        }, 3);

        return to_route('backend.product-categories.index')->with('status', __('catalog.deleted'));
    }
}

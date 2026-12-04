<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\SaveCatalogRequest;
use App\Models\Media;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use App\Services\CatalogEditor;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->limit(160, '')->toString());
        $category = $request->integer('category');
        $records = Product::query()->search($search, array_keys(config('locales.supported')))
            ->when($category > 0, fn ($query) => $query->where('category_id', $category))
            ->with('category')->ordered()->paginate(20)->withQueryString();
        $categories = ProductCategory::query()->ordered()->get();

        return view('backend.catalog.index', compact('records', 'search', 'category', 'categories') + [
            'productMode' => true, 'resource' => 'products',
        ]);
    }

    public function create(): View
    {
        return $this->edit(new Product(['display_order' => 0]));
    }

    public function edit(Product $product): View
    {
        return view('backend.catalog.edit', [
            'record' => $product->load('gallery'),
            'images' => Media::query()->available()->orderBy('original_name')->get(['id', 'original_name']),
            'categories' => ProductCategory::query()->ordered()->get(),
            'productMode' => true,
            'resource' => 'products',
        ]);
    }

    public function store(SaveCatalogRequest $request, CatalogEditor $editor): RedirectResponse
    {
        return $this->update($request, new Product, $editor);
    }

    public function update(SaveCatalogRequest $request, Product $product, CatalogEditor $editor): RedirectResponse
    {
        $record = $editor->save($product, $request->validated());

        return to_route('backend.products.edit', $record)->with('status', __('catalog.saved'));
    }

    public function show(Product $product): Response
    {
        return response()->view('backend.catalog.preview', ['product' => $product->load(['image', 'gallery', 'category'])])
            ->header('Cache-Control', 'private, no-store');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return to_route('backend.products.index')->with('status', __('catalog.deleted'));
    }
}

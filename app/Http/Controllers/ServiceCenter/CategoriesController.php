<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\ProductCategory;
use App\Models\servicecenter\ProductSubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CategoriesController extends Controller
{
    // public function index()
    // {
    //     $data = '';
    //     return view('servicecenter.admin.categories', compact('data'));
    // }
    public function index()
    {
        $categories = ProductCategory::with('subCategories')->orderBy('name')->get();

        return view('servicecenter.admin.categories', compact('categories'));
    }
    
    public function store(Request $request): RedirectResponse
    { 
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // 'status' => ['required', 'in:active,inactive'],
        ]);
         $tenantId = getTenantId();
        
        $data['tenant_id']=$tenantId;
        ProductCategory::create($data);

        return back()->with('status', 'Category added.');
    }

   

    public function update(Request $request, ProductCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $category->update($data);

        return back()->with('status', 'Category updated.');
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        $category->delete();

        return back()->with('status', 'Category removed.');
    }

    public function storeSubCategory(Request $request, ProductCategory $category): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            // 'status' => ['required', 'in:active,inactive'],
        ]); 
        $tenantId = getTenantId();
        
        $data['tenant_id']=$tenantId;

        $data['category_id'] = $category->id;

        ProductSubCategory::create($data);

        return back()->with('status', 'Sub-category added.');
    }

    public function updateSubCategory(Request $request, ProductSubCategory $subCategory): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ]);

        $subCategory->update($data);

        return back()->with('status', 'Sub-category updated.');
    }

    public function destroySubCategory(ProductSubCategory $subCategory): RedirectResponse
    {
        $subCategory->delete();

        return back()->with('status', 'Sub-category removed.');
    }

}
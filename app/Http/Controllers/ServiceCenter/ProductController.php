<?php

namespace App\Http\Controllers\ServiceCenter;

use App\Http\Controllers\Controller;
use App\Models\servicecenter\Product;
use App\Models\servicecenter\ProductCategory;
use App\Models\servicecenter\ProductSubCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::with(['category', 'subCategory'])

            // Search
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = $request->q;

                $query->where(function ($q) use ($term) {
                    $q->where('product_name', 'like', "%{$term}%")
                    ->orWhere('serial_no', 'like', "%{$term}%")
                    ->orWhere('model_name', 'like', "%{$term}%");
                });
            })

            // Category Filter
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->where('category_id', $request->category);
            })
            // Sub Category Filter
            ->when($request->filled('sub_category'), function ($query) use ($request) {
                $query->where('sub_category_id', $request->sub_category);
            })

            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = ProductCategory::orderBy('name')
            ->get();
        $sub_categories = ProductSubCategory::orderBy('name')
            ->get();  

        return view('servicecenter.admin.product-catelog', compact(
            'products',
            'categories',
            'sub_categories'
        ));
    }
    public function getSubcategories($categoryId)
    {
        $subCategories = ProductSubCategory::where('category_id', $categoryId)
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($subCategories);
    }


    public function destroy(Product $product): RedirectResponse
    {
        $product->delete();

        return back()->with('status', 'Product removed.');
    }

    public function subCategoriesFor(ProductCategory $category)
    {
        return ProductSubCategory::active()
            ->where('category_id', $category->id)
            ->orderBy('name')
            ->get(['id', 'name']);
    }

   
  
    // public function store(Request $request): RedirectResponse
    // {
    //     $data = $this->validated($request);
    //     $data['tenant_id'] = getTenantId();

    //     // 1. Main Product Photo Upload (Standard File)
    //     if ($request->hasFile('photo')) {
    //         $data['photo'] = $request->file('photo')->store('products', 's3');
    //     }

    //     // 2. Component Photos Upload (Base64 Style - Exactly like clockIn)
    //     if (!empty($data['components']) && is_array($data['components'])) {
    //         foreach ($data['components'] as $index => $component) {
    //             $photoData = $component['photo'] ?? null;
                
    //             // Agar base64 string hai (data:image se start hoti hai)
    //             if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
    //                 try {
    //                     $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $photoData);
    //                     $decoded = base64_decode($base64);
                        
    //                     if ($decoded) {
    //                         $filename = 'component-photos/' . uniqid() . '_comp_' . $index . '.jpg';
                            
    //                         \Illuminate\Support\Facades\Storage::disk('s3')->put(
    //                             $filename,
    //                             $decoded,
    //                             ['visibility' => 'public']
    //                         );
                            
    //                         $data['components'][$index]['photo'] = $filename;
    //                     } else {
    //                         $data['components'][$index]['photo'] = null;
    //                     }
    //                 } catch (\Exception $e) {
    //                     \Illuminate\Support\Facades\Log::error('Component photo upload failed', ['error' => $e->getMessage()]);
    //                     $data['components'][$index]['photo'] = null;
    //                 }
    //             } else {
    //                 $data['components'][$index]['photo'] = null;
    //             }
    //         }
    //     }

    //     Product::create($data);

    //     return redirect()->route('service-center.admin.product-catalog')
    //         ->with('status', 'Product added to catalog successfully.');
    // }

    // public function update(Request $request, Product $product): RedirectResponse
    // {
    //     $data = $this->validated($request, $product->id);

    //     // 1. Main Product Photo Update
    //     if ($request->hasFile('photo')) {
    //         // if ($product->photo) {
    //         //     \Illuminate\Support\Facades\Storage::disk('s3')->delete($product->photo);
    //         // }
    //         $data['photo'] = $request->file('photo')->store('products', 's3');
    //     } else {
    //         unset($data['photo']);
    //     }
        

    //     // 2. Component Photos Update (Base64 Style)
    //     if (!empty($data['components']) && is_array($data['components'])) {
    //         $oldComponents = $product->components ?? [];
            
    //         foreach ($data['components'] as $index => $component) {
    //             $photoData = $component['photo'] ?? null;
    //             $oldPhoto = $oldComponents[$index]['photo'] ?? null;

    //             if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
    //                 // Nayi base64 image aayi hai: purani ko delete karo, nayi save karo
    //                 if ($oldPhoto && !str_starts_with($oldPhoto, 'http')) {
    //                     \Illuminate\Support\Facades\Storage::disk('s3')->delete($oldPhoto);
    //                 }
    //                 try {
    //                     $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $photoData);
    //                     $decoded = base64_decode($base64);
    //                     if ($decoded) {
    //                         $filename = 'component-photos/' . uniqid() . '_comp_' . $index . '.jpg';
    //                         \Illuminate\Support\Facades\Storage::disk('s3')->put($filename, $decoded, ['visibility' => 'public']);
    //                         $data['components'][$index]['photo'] = $filename;
    //                     } else {
    //                         $data['components'][$index]['photo'] = $oldPhoto; // Fallback
    //                     }
    //                 } catch (\Exception $e) {
    //                     $data['components'][$index]['photo'] = $oldPhoto;
    //                 }
    //             } else {
    //                 // Nayi image nahi aayi, purana path retain karo
    //                 $data['components'][$index]['photo'] = $oldPhoto;
    //             }
    //         }
    //     }

    //     $product->update($data);

    //     return redirect()->route('service-center.admin.product-catalog')
    //         ->with('status', 'Product updated successfully.');
    // }

    // private function validated(Request $request, ?int $ignoreId = null): array
    // {
    //     $data = $request->validate([
    //         'serial_no' => ['required', 'string', 'max:255', 'unique:products,serial_no'.($ignoreId ? ",{$ignoreId}" : '')],
    //         'product_name' => ['required', 'string', 'max:255'],
    //         'model_name' => ['required', 'string', 'max:255'],
    //         'photo' => ['nullable', 'image', 'max:2048'],
    //         'category_id' => ['required', 'exists:product_categories,id'],
    //         'sub_category_id' => ['required', 'exists:product_sub_categories,id'],
    //         'components' => ['nullable', 'array'],
    //         'components.*.name' => ['nullable', 'string', 'max:255'],
    //         'components.*.part_no' => ['nullable', 'string', 'max:255'],
    //         'components.*.manufacturer' => ['nullable', 'string', 'max:255'],
    //         'components.*.details' => ['nullable', 'string'],
    //         'components.*.qty' => ['nullable', 'integer', 'min:1'],
    //         'components.*.photo' => ['nullable', 'string'], // String accept karega (base64 ya path)
    //     ]);

    //     $data['components'] = collect($data['components'] ?? [])
    //         ->filter(fn ($part) => filled($part['name'] ?? null))
    //         ->values()
    //         ->all();

    //     return $data;
    // }

    // *********product ****************

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['tenant_id'] = getTenantId();

        // 1. Main Product Photo Upload (✅ FIXED: Same 'put' method as components)
        if ($request->hasFile('photo')) {
            try {
                $file = $request->file('photo');
                // Unique filename generate karte hain
                $filename = 'products/' . uniqid() . '_' . $file->getClientOriginalName();
                
                // ✅ file_get_contents() se file ka raw data padh kar put() kar rahe hain
                \Illuminate\Support\Facades\Storage::disk('s3')->put(
                    $filename,
                    file_get_contents($file->getRealPath()),
                    ['visibility' => 'public']
                );
                
                $data['photo'] = $filename; // Database mein sirf filename jayega
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Main product photo upload failed', ['error' => $e->getMessage()]);
                $data['photo'] = null;
            }
        }

        // 2. Component Photos Upload (Base64 Style - Exactly like clockIn)
        if (!empty($data['components']) && is_array($data['components'])) {
            foreach ($data['components'] as $index => $component) {
                $photoData = $component['photo'] ?? null;
                
                // Agar base64 string hai (data:image se start hoti hai)
                if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
                    try {
                        $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $photoData);
                        $decoded = base64_decode($base64);
                        
                        if ($decoded) {
                            $filename = 'component-photos/' . uniqid() . '_comp_' . $index . '.jpg';
                            
                            \Illuminate\Support\Facades\Storage::disk('s3')->put(
                                $filename,
                                $decoded,
                                ['visibility' => 'public']
                            );
                            
                            $data['components'][$index]['photo'] = $filename;
                        } else {
                            $data['components'][$index]['photo'] = null;
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('Component photo upload failed', ['error' => $e->getMessage()]);
                        $data['components'][$index]['photo'] = null;
                    }
                } else {
                    $data['components'][$index]['photo'] = null;
                }
            }
        }

        Product::create($data);

        return redirect()->route('service-center.admin.product-catalog')
            ->with('status', 'Product added to catalog successfully.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request, $product->id);

        // 1. Main Product Photo Update (✅ FIXED)
        if ($request->hasFile('photo')) {
            try {
                // Purani photo delete karo
                if ($product->photo && !str_starts_with($product->photo, 'http')) {
                    \Illuminate\Support\Facades\Storage::disk('s3')->delete($product->photo);
                }
                
                $file = $request->file('photo');
                $filename = 'products/' . uniqid() . '_' . $file->getClientOriginalName();
                
                \Illuminate\Support\Facades\Storage::disk('s3')->put(
                    $filename,
                    file_get_contents($file->getRealPath()),
                    ['visibility' => 'public']
                );
                
                $data['photo'] = $filename;
            } catch (\Exception $e) {
                $data['photo'] = $product->photo; // Purani photo retain karo
            }
        } else {
            unset($data['photo']);
        }
        
        // 2. Component Photos Update (Base64 Style)
        if (!empty($data['components']) && is_array($data['components'])) {
            $oldComponents = $product->components ?? [];
            
            foreach ($data['components'] as $index => $component) {
                $photoData = $component['photo'] ?? null;
                $oldPhoto = $oldComponents[$index]['photo'] ?? null;

                if (is_string($photoData) && str_starts_with($photoData, 'data:image')) {
                    // Nayi base64 image aayi hai: purani ko delete karo, nayi save karo
                    if ($oldPhoto && !str_starts_with($oldPhoto, 'http')) {
                        \Illuminate\Support\Facades\Storage::disk('s3')->delete($oldPhoto);
                    }
                    try {
                        $base64 = preg_replace('/^data:image\/\w+;base64,/', '', $photoData);
                        $decoded = base64_decode($base64);
                        if ($decoded) {
                            $filename = 'component-photos/' . uniqid() . '_comp_' . $index . '.jpg';
                            \Illuminate\Support\Facades\Storage::disk('s3')->put($filename, $decoded, ['visibility' => 'public']);
                            $data['components'][$index]['photo'] = $filename;
                        } else {
                            $data['components'][$index]['photo'] = $oldPhoto; // Fallback
                        }
                    } catch (\Exception $e) {
                        $data['components'][$index]['photo'] = $oldPhoto;
                    }
                } else {
                    // Nayi image nahi aayi, purana path retain karo
                    $data['components'][$index]['photo'] = $oldPhoto;
                }
            }
        }

        $product->update($data);

        return redirect()->route('service-center.admin.product-catalog')
            ->with('status', 'Product updated successfully.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'serial_no' => ['required', 'string', 'max:255', 'unique:products,serial_no'.($ignoreId ? ",{$ignoreId}" : '')],
            'product_name' => ['required', 'string', 'max:255'],
            'model_name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'category_id' => ['required', 'exists:product_categories,id'],
            'sub_category_id' => ['required', 'exists:product_sub_categories,id'],
            'components' => ['nullable', 'array'],
            'components.*.name' => ['nullable', 'string', 'max:255'],
            'components.*.part_no' => ['nullable', 'string', 'max:255'],
            'components.*.manufacturer' => ['nullable', 'string', 'max:255'],
            'components.*.details' => ['nullable', 'string'],
            'components.*.qty' => ['nullable', 'integer', 'min:1'],
            'components.*.photo' => ['nullable', 'string'], // String accept karega (base64 ya path)
        ]);

        $data['components'] = collect($data['components'] ?? [])
            ->filter(fn ($part) => filled($part['name'] ?? null))
            ->values()
            ->all();

        return $data;
    }
}
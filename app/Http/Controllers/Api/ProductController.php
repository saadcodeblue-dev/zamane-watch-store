<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::latest()->get()->map(function ($product) {
            return $this->transformProduct($product);
        });
        
        return response()->json($products);
    }

    public function show($idOrSlug)
    {
        $product = Product::where('id', $idOrSlug)->orWhere('slug', $idOrSlug)->firstOrFail();
        return response()->json($this->transformProduct($product));
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                'model' => 'required',
                'brand' => 'required',
                'price' => 'required|numeric',
                'description' => 'required',
                'category' => 'required',
                'movement' => 'required',
                'specs' => 'nullable', // Accept as JSON string or array
                'features' => 'nullable', // Accept as JSON string or array
            ]);

            // Handle specs/features if they come as strings (common with FormData)
            $specs = is_string($request->specs) ? json_decode($request->specs, true) : $request->specs;
            $features = is_string($request->features) ? json_decode($request->features, true) : $request->features;

            $productData = [
                'id' => (string) \Illuminate\Support\Str::uuid(),
                'model' => $data['model'],
                'brand' => $data['brand'],
                'price' => $data['price'],
                'description' => $data['description'],
                'category' => $data['category'],
                'movement' => $data['movement'],
                'slug' => \Illuminate\Support\Str::slug($data['model'] . '-' . uniqid()),
                'specs' => $specs,
                'features' => $features,
                'offer_label' => $request->offer_label,
            ];

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $productData['image'] = '/storage/' . $path;
            } elseif ($request->filled('image_url')) {
                $productData['image'] = $request->image_url;
            } else {
                 $productData['image'] = 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?q=80&w=1000&auto=format&fit=crop';
            }

            if ($request->hasFile('gallery')) {
                $gallery = [];
                foreach ($request->file('gallery') as $file) {
                    $path = $file->store('products/gallery', 'public');
                    $gallery[] = '/storage/' . $path;
                }
                $productData['gallery'] = $gallery;
            }

            $product = Product::create($productData);

            return response()->json([
                'success' => true,
                'product' => $this->transformProduct($product)
            ], 201);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $product = Product::findOrFail($id);

            $data = $request->validate([
                'model' => 'required',
                'brand' => 'required',
                'price' => 'required|numeric',
                'description' => 'required',
                'category' => 'required',
                'movement' => 'required',
                'specs' => 'nullable',
                'features' => 'nullable',
            ]);

            $specs = is_string($request->specs) ? json_decode($request->specs, true) : $request->specs;
            $features = is_string($request->features) ? json_decode($request->features, true) : $request->features;

            $product->fill([
                'model' => $data['model'],
                'brand' => $data['brand'],
                'price' => $data['price'],
                'description' => $data['description'],
                'category' => $data['category'],
                'movement' => $data['movement'],
                'specs' => $specs,
                'features' => $features,
                'offer_label' => $request->offer_label,
            ]);

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $product->image = '/storage/' . $path;
            } elseif ($request->filled('image_url')) {
                $product->image = $request->image_url;
            }

            if ($request->hasFile('gallery')) {
                $currentGallery = is_array($product->gallery) ? $product->gallery : json_decode($product->gallery ?? '[]', true);
                if (!is_array($currentGallery)) $currentGallery = [];
                
                foreach ($request->file('gallery') as $file) {
                    $path = $file->store('products/gallery', 'public');
                    $currentGallery[] = '/storage/' . $path;
                }
                $product->gallery = array_values($currentGallery);
            }

             $product->save();

             return response()->json([
                'success' => true,
                'product' => $this->transformProduct($product)
            ]);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    private function transformProduct($product)
    {
        $data = $product->toArray();
        
        // Ensure image URL is absolute
        if (!empty($data['image']) && !str_starts_with($data['image'], 'http')) {
            $data['image'] = url($data['image']);
        }
        
        // Ensure gallery URLs are absolute
        if (!empty($data['gallery']) && is_array($data['gallery'])) {
            $data['gallery'] = array_map(function($img) {
                if ($img && !str_starts_with($img, 'http')) {
                    return url($img);
                }
                return $img;
            }, $data['gallery']);
        }
        
        return $data;
    }
}

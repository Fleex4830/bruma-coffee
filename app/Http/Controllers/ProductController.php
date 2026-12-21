<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Region;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::where('is_active', true)
            ->where('stock', '>', 0)
            ->with(['category', 'brand', 'region']);

        /* Filtro por categoría */
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        /* Filtramos por marca */
        if ($request->filled('brands')) {
            $query->whereIn('brand_id', $request->brands);
        }

        /* Filtramos por región */
        if ($request->filled('regions')) {
            $query->whereIn('region_id', $request->regions);
        }

        /* Filtramos por presentacion */
        if ($request->filled('presentations')) {
            $query->whereIn('presentation', $request->presentations);
        }

        /**Filtramos por tueste  */
        if ($request->filled('roast_type')) {
            $query->whereIn('roast_type', $request->roast_type);
        }


        if ($request->filled('intensity')) {
            $query->whereIn('intensity', $request->intensity);
        }

        /* Buscador por nombre */
        if ($request->filled('search')) {
            $query->where('name', 'LIKE', '%' . $request->search . '%');
        }

        /* Ordenación de productos */
        $sort = $request->input('sort', 'latest');

        switch ($sort) {

            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;

            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;

            case 'name_asc':
                $query->orderBy('name', 'asc');
                break;

            default:
                $query->latest();
                break;
        }
        /*la propiedad paginate nos ayudara a agregar paginacion al catalogo */
        $products = $query->paginate(6)->withQueryString();

        $categories = Category::orderBy('name')->get();
        $brands = Brand::orderBy('name')->get();
        $regions = Region::orderBy('name')->get();
        $presentations = ['Grano', 'Molido', 'Cápsulas'];
        $roast_types = ['Claro', 'Medio', 'Oscuro'];
        $intensity = ['Suave', 'Media', 'Fuerte'];


        return view('products.index', compact('products', 'categories', 'brands', 'regions', 'presentations', 'roast_types', 'intensity', ));
    }

    public function show (Product $product){

            $product->load(['category', 'brand', 'region']);

            if(!$product->is_active || $product->stock <=0 ){
                abort(404);
            }

            return view('products.show', compact('product'));
            
    }
}
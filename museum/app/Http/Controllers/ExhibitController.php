<?php

namespace App\Http\Controllers;

use App\Models\Exhibit;
use App\Models\Category;
use Illuminate\Http\Request;

class ExhibitController extends Controller
{
    // Список всех экспонатов (каталог)
    public function index(Request $request)
    {
          dd('Контроллер работает', $request->all());
        $query = Exhibit::where('is_published', true);
        
        // Фильтрация по категории
        if ($request->category) {
            $category = Category::where('slug', $request->category)->first();
            if ($category) {
                $query->where('category_id', $category->id);
            }
        }
        
        $exhibits = $query->orderBy('created_at', 'desc')->paginate(12);
        $categories = Category::orderBy('sort_order')->get();
        
        return view('exhibits', compact('exhibits', 'categories'));
    }
    
    // Детальная страница одного экспоната
    public function show($slug)
    {
        $exhibit = Exhibit::where('slug', $slug)->firstOrFail();
        return view('exhibit-detail', compact('exhibit'));
    }
}
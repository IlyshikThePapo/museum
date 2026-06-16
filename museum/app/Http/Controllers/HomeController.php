<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Exhibit;
use App\Models\Veteran;
use App\Models\Comment;
use Illuminate\Http\Request;
use Carbon\Carbon;

class HomeController extends Controller
{
    // Главная страница
    public function index()
    {
        $categories = Category::orderBy('sort_order')->get();
        $latestExhibits = Exhibit::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
        $totalExhibits = Exhibit::where('is_published', true)->count();
        $totalVeterans = Veteran::where('status', 'approved')->count();
        $totalComments = Comment::where('status', 'approved')->count();
        
        // Счётчик времени со Дня Победы
        $victoryDate = Carbon::create(1945, 5, 9);
        $now = Carbon::now();
        $diff = $victoryDate->diff($now);
        
        $timeSinceVictory = [
            'years' => $diff->y,
            'months' => $diff->m,
            'days' => $diff->d,
        ];

        return view('index', compact('categories', 'latestExhibits', 'totalExhibits', 'totalVeterans', 'totalComments', 'timeSinceVictory'));
    }

    // Каталог экспонатов
  public function exhibits(Request $request)
{
    // Строим запрос
    $query = Exhibit::where('is_published', true)->with('category');
    
    // Фильтр по категории
    if ($request->category) {
        $category = Category::where('slug', $request->category)->first();
        if ($category) {
            $query->where('category_id', $category->id);
        }
    }
    
    // Поиск
    if ($request->search) {
        $query->where('name', 'ilike', '%' . $request->search . '%');
    }
    
    // ============== СОРТИРОВКА (НОВАЯ ВЕРСИЯ) ==============
    $sort = $request->input('sort', 'newest');
    
    if ($sort == 'name_asc') {
        $query->orderBy('name', 'asc');
    } elseif ($sort == 'name_desc') {
        $query->orderBy('name', 'desc');
    } elseif ($sort == 'year_asc') {
        $query->orderBy('year', 'asc');
    } elseif ($sort == 'year_desc') {
        $query->orderBy('year', 'desc');
    } else {
        $query->orderBy('created_at', 'desc');
    }
    // =====================================================
    
    $exhibits = $query->paginate(12);
    $categories = Category::orderBy('sort_order')->get();
    
    // ПРОВЕРКА: посмотри, какой SQL запрос выполняется
    // dd($query->toSql(), $query->getBindings());
    
    return view('exhibits', compact('exhibits', 'categories'));
}
    // Детальная страница экспоната
   public function exhibit($slug)
{
    $exhibit = Exhibit::where('slug', $slug)
        ->with(['comments.user', 'category'])
        ->firstOrFail();
    
    // Похожие экспонаты (из той же категории, исключая текущий)
    $relatedExhibits = Exhibit::where('category_id', $exhibit->category_id)
        ->where('id', '!=', $exhibit->id)
        ->where('is_published', true)
        ->orderBy('created_at', 'desc')
        ->limit(4)
        ->get();
    
    return view('exhibit-detail', compact('exhibit', 'relatedExhibits'));
}
   
    // Бессмертный полк (список ветеранов)
    public function veterans(Request $request)
    {
        $query = Veteran::where('status', 'approved');
        
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('last_name', 'ilike', '%' . $request->search . '%')
                  ->orWhere('first_name', 'ilike', '%' . $request->search . '%');
            });
        }
        
        $veterans = $query->orderBy('created_at', 'desc')->paginate(12);
        
        return view('immortal-regiment', compact('veterans'));
    }

    // Детальная страница ветерана
    public function veteran($id)
    {
        $veteran = Veteran::findOrFail($id);
        return view('veteran-detail', compact('veteran'));
    }
    
}
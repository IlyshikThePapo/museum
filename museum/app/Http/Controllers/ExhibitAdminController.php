<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Exhibit;
use App\Models\Category;
use App\Models\Battle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class ExhibitAdminController extends Controller
{
    // Список экспонатов
    public function index()
    {
        $exhibits = Exhibit::with('category', 'battle')->orderBy('created_at', 'desc')->paginate(15);
        return view('admin.exhibits.index', compact('exhibits'));
    }

    // Форма создания
    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $battles = Battle::orderBy('name')->get();
        return view('admin.exhibits.create', compact('categories', 'battles'));
    }

    // Сохранение
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:exhibits',
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'battle_id' => 'nullable|exists:battles,id',
            'year' => 'nullable|string|max:50',
            'origin_place' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Обработка фото
        $photosPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = Str::slug($validated['slug']) . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('uploads/exhibits', $filename, 'public');
                $photosPaths[] = '/storage/' . $path;
            }
        }
        $validated['photos'] = json_encode($photosPaths);
        $validated['is_published'] = $request->has('is_published');

        Exhibit::create($validated);

        return redirect()->route('admin.exhibits.index')
            ->with('success', 'Экспонат успешно добавлен');
    }

    // Форма редактирования
    public function edit($id)
    {
        $exhibit = Exhibit::findOrFail($id);
        $categories = Category::orderBy('name')->get();
        $battles = Battle::orderBy('name')->get();
        return view('admin.exhibits.edit', compact('exhibit', 'categories', 'battles'));
    }

    // Обновление
    public function update(Request $request, $id)
    {
        $exhibit = Exhibit::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:exhibits,slug,' . $id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'required|string',
            'category_id' => 'required|exists:categories,id',
            'battle_id' => 'nullable|exists:battles,id',
            'year' => 'nullable|string|max:50',
            'origin_place' => 'nullable|string|max:255',
            'storage_location' => 'nullable|string|max:255',
            'is_published' => 'boolean',
            'photos' => 'nullable|array',
            'photos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Существующие фото
        $existingPhotos = json_decode($exhibit->photos, true) ?? [];

        // Новые фото
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $filename = Str::slug($validated['slug']) . '_' . uniqid() . '.' . $photo->getClientOriginalExtension();
                $path = $photo->storeAs('uploads/exhibits', $filename, 'public');
                $existingPhotos[] = '/storage/' . $path;
            }
        }

        // Удаление отмеченных фото
        if ($request->has('delete_photos')) {
            foreach ($request->delete_photos as $photoToDelete) {
                $existingPhotos = array_values(array_filter($existingPhotos, function($p) use ($photoToDelete) {
                    return $p !== $photoToDelete;
                }));
                $filePath = str_replace('/storage/', '', $photoToDelete);
                Storage::disk('public')->delete($filePath);
            }
        }

        $validated['photos'] = json_encode(array_values($existingPhotos));
        $validated['is_published'] = $request->has('is_published');

        $exhibit->update($validated);

        return redirect()->route('admin.exhibits.index')
            ->with('success', 'Экспонат обновлён');
    }

    // Удаление
    public function destroy($id)
    {
        $exhibit = Exhibit::findOrFail($id);
        
        // Удаляем фото
        $photos = json_decode($exhibit->photos, true) ?? [];
        foreach ($photos as $photo) {
            $filePath = str_replace('/storage/', '', $photo);
            Storage::disk('public')->delete($filePath);
        }
        
        $exhibit->delete();

        return redirect()->route('admin.exhibits.index')
            ->with('success', 'Экспонат удалён');
    }
}
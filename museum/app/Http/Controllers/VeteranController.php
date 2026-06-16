<?php

namespace App\Http\Controllers;

use App\Models\Veteran;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class VeteranController extends Controller
{
    // Страница добавления ветерана
    public function create()
    {
        return view('veteran-add');
    }

    // Сохранение ветерана в БД (статус = pending)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'patronymic' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'death_date' => 'nullable|date|after:birth_date',
            'rank' => 'nullable|string|max:100',
            'military_branch' => 'nullable|string|max:100',
            'feat_description' => 'required|string',
            'awards' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Обработка фото
        if ($request->hasFile('photo')) {
            $filename = Str::slug($validated['last_name'] . '_' . $validated['first_name']) . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $path = $request->file('photo')->storeAs('uploads/veterans', $filename, 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Veteran::create($validated);

        return redirect()->route('my.veterans')
            ->with('success', 'Ваша запись отправлена на модерацию. Спасибо за вклад в сохранение памяти!');
    }

    // Список моих ветеранов (для личного кабинета)
    public function myVeterans()
    {
        $veterans = Veteran::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        
        return view('my-veterans', compact('veterans'));
    }

    // Форма редактирования (только если статус pending)
    public function edit($id)
    {
        $veteran = Veteran::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();
        
        return view('veteran-edit', compact('veteran'));
    }

    // Обновление ветерана (только если статус pending)
    public function update(Request $request, $id)
    {
        $veteran = Veteran::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 'pending')
            ->firstOrFail();
        
        $validated = $request->validate([
            'last_name' => 'required|string|max:100',
            'first_name' => 'required|string|max:100',
            'patronymic' => 'nullable|string|max:100',
            'birth_date' => 'nullable|date',
            'death_date' => 'nullable|date|after:birth_date',
            'rank' => 'nullable|string|max:100',
            'military_branch' => 'nullable|string|max:100',
            'feat_description' => 'required|string',
            'awards' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        // Обработка новой фотографии
        if ($request->hasFile('photo')) {
            // Удаляем старую фотографию
            if ($veteran->photo_url) {
                $oldPath = str_replace('/storage/', '', $veteran->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            
            $filename = Str::slug($validated['last_name'] . '_' . $validated['first_name']) . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $path = $request->file('photo')->storeAs('uploads/veterans', $filename, 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $veteran->update($validated);
        
        return redirect()->route('my.veterans')->with('success', 'Ветеран обновлён');
    }
}
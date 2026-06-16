<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Veteran;
use Illuminate\Http\Request;

class VeteranModerationController extends Controller
{
    // Список на модерации
    public function pending()
    {
        $veterans = Veteran::where('status', 'pending')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.veterans.pending', compact('veterans'));
    }

    // Одобренные
    public function approved()
    {
        $veterans = Veteran::where('status', 'approved')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.veterans.approved', compact('veterans'));
    }

    // Отклонённые
    public function rejected()
    {
        $veterans = Veteran::where('status', 'rejected')
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('admin.veterans.rejected', compact('veterans'));
    }

    // Одобрить
    public function approve($id)
    {
        $veteran = Veteran::findOrFail($id);
        $veteran->status = 'approved';
        $veteran->save();

        return redirect()->back()->with('success', 'Ветеран одобрен и появится на сайте');
    }

    // Отклонить
    public function reject($id)
    {
        $veteran = Veteran::findOrFail($id);
        $veteran->status = 'rejected';
        $veteran->save();

        return redirect()->back()->with('success', 'Ветеран отклонён');
    }

    // Удалить
    public function destroy($id)
    {
        $veteran = Veteran::findOrFail($id);
        
        // Удаляем фото, если есть
        if ($veteran->photo_url) {
            $path = str_replace('/storage/', '', $veteran->photo_url);
            Storage::disk('public')->delete($path);
        }
        
        $veteran->delete();

        return redirect()->back()->with('success', 'Ветеран удалён');
    }
}
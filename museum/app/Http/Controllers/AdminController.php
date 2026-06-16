<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Veteran;
use App\Models\Exhibit;
use App\Models\User;
use App\Models\Comment;
use App\Models\Battle; 
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function dashboard()
    {
        $pendingVeterans = Veteran::where('status', 'pending')->count();
        $totalVeterans = Veteran::count();
        $totalExhibits = Exhibit::count();
        $totalUsers = User::count();
        $totalComments = Comment::count();
        $totalBattles = Battle::count();
        return view('admin.dashboard', compact(
            'pendingVeterans', 
            'totalVeterans', 
            'totalExhibits', 
            'totalUsers', 
            'totalComments',
            'totalBattles'
        ));
    }

    public function veterans()
    {
        $veterans = Veteran::with('user')->orderBy('created_at', 'desc')->paginate(20);
        return view('admin.veterans', compact('veterans'));
    }

    public function approveVeteran($id)
    {
        $veteran = Veteran::findOrFail($id);
        $veteran->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Ветеран одобрен');
    }

    public function rejectVeteran($id)
    {
        $veteran = Veteran::findOrFail($id);
        $veteran->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Ветеран отклонён');
    }

    public function destroyVeteran($id)
    {
        $veteran = Veteran::findOrFail($id);
        
        if ($veteran->photo_url) {
            $path = str_replace('/storage/', '', $veteran->photo_url);
            Storage::disk('public')->delete($path);
        }
        
        $veteran->delete();
        
        return redirect()->back()->with('success', 'Ветеран удалён');
    }

    public function editVeteran($id)
    {
        $veteran = Veteran::findOrFail($id);
        return view('admin.veterans-edit', compact('veteran'));
    }

    public function updateVeteran(Request $request, $id)
    {
        $veteran = Veteran::findOrFail($id);
        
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
            'status' => 'required|in:pending,approved,rejected',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('photo')) {
            if ($veteran->photo_url) {
                $oldPath = str_replace('/storage/', '', $veteran->photo_url);
                Storage::disk('public')->delete($oldPath);
            }
            
            $filename = Str::slug($validated['last_name'] . '_' . $validated['first_name']) . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
            $path = $request->file('photo')->storeAs('uploads/veterans', $filename, 'public');
            $validated['photo_url'] = '/storage/' . $path;
        }

        $veteran->update($validated);
        
        return redirect()->route('admin.veterans')->with('success', 'Ветеран обновлён');
    }
    public function comments()
{
    $comments = Comment::with('user', 'exhibit')->orderBy('created_at', 'desc')->paginate(20);
    return view('admin.comments', compact('comments'));
}

public function approveComment($id)
{
    $comment = Comment::findOrFail($id);
    $comment->update(['status' => 'approved']);
    return redirect()->back()->with('success', 'Комментарий одобрен');
}

public function rejectComment($id)
{
    $comment = Comment::findOrFail($id);
    $comment->update(['status' => 'rejected']);
    return redirect()->back()->with('success', 'Комментарий отклонён');
}
}
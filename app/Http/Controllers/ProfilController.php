<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        $drafts = $user->mesArticles()
            ->with('editeur')
            ->where('en_ligne', false)
            ->get();
        $likedArticles = \App\Models\Article::whereHas('likes', function($query) use ($user) {
            $query->where('user_id', $user->id)
                ->where('nature', true);
        })->with('editeur')->get();
        $suivis = $user->suivis;
        $recommendations = $user->recommendedUsers();
        $notifications = $user->notifications()->latest()->get();

        return view('profil.show', compact(
            'user',
            'drafts',
            'likedArticles',
            'suivis',
            'recommendations',
            'notifications'
        ));
    }

    public function edit()
    {
        $user = Auth::user();

        return view('profil.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'avatar' => 'nullable|image',
        ]);

        $user->name = $validated['name'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = '/storage/' . $path;
        }

        $user->save();

        return redirect()->route('profil')->with('success', 'Profil mis à jour !');
    }
}
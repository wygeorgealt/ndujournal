<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();
        $downloads = $user->downloads()
            ->with('article.issue.volume')
            ->orderBy('downloaded_at', 'desc')
            ->paginate(15);

        $totalDownloads = $user->downloads()->count();
        $uniqueArticles = $user->downloads()->whereNotNull('article_id')->distinct('article_id')->count('article_id');

        return view('profile', compact('downloads', 'totalDownloads', 'uniqueArticles'));
    }

    public function edit()
    {
        return view('profile-edit', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        $data = [
            'name' => $validated['name'],
            'institution' => $validated['institution'] ?? null,
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }
}

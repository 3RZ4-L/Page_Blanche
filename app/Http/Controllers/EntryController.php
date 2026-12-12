<?php

namespace App\Http\Controllers;

use App\Models\Entry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EntryController extends Controller
{
    public function add(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'blocks'         => 'required|array|min:1',
            'blocks.*.style' => ['required', Rule::in(array_keys(Entry::STYLES))],
            'blocks.*.text'  => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:4096',
        ]);

        $blocks = collect($validated['blocks'])
            ->filter(fn ($b) => trim($b['text'] ?? '') !== '')
            ->map(fn ($b) => ['style' => $b['style'], 'text' => trim($b['text'])])
            ->values()
            ->all();

        if (empty($blocks)) {
            return back()->withInput()->withErrors(['blocks' => 'Add some text to at least one block.']);
        }

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('entries', 'public')
            : null;

        $user = $request->session()->get('user');

        Entry::create([
            'login'   => $user->login(),
            'title'   => $validated['title'],
            'content' => json_encode($blocks, JSON_UNESCAPED_UNICODE),
            'image'   => $imagePath,
        ]);

        return redirect()->route('view_account')->with('success', 'New entry added');
    }

    public function show(Request $request)
    {
        $user = $request->session()->get('user');
        $entries = Entry::where('login', $user->login())->orderBy('id')->get();
        return view('entrylist', compact('entries'));
    }
}
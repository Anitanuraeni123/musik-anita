<?php

namespace App\Http\Controllers;

use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->search;

        $playlists = Playlist::when($search, function($query, $search) {

         $query->orWhere('judul_lagu', 'like', '%' . $search . '%')
                ->orWhere('penyanyi', 'like', '%' . $search . '%') 
                ->orWhere('genre', 'like', '%' . $search . '%') 
                ->orWhere('rating', 'like', '%' . $search . '%')
            ->orWhere('mood', 'like', '%' . $search . '%');
        })
        ->orderBy('created_at', 'desc')
          ->paginate(4);

        return view('components.playlist.index', compact('playlists'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $playlist = new Playlist();
        return view('components.playlist.create', compact('playlist'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul_lagu' => 'required|string|max:255',
            'penyanyi' => 'required|string|max:255',
            'genre'=>'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'mood' => 'required|string|max:255',
        ]);

        Playlist::create($validated);

        return redirect()->route('playlist.index')
                         ->with('success', 'Berhasil menambahkan playlist baru.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Playlist $Playlist)
    {
        return view('components.playlist.show', compact('Playlist'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Playlist $playlist)
    {
        return view('components.playlist.edit', compact('playlist'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Playlist $playlist)
    {
        $validated = $request->validate([
            'judul_lagu' => 'required|string|max:255',
            'penyanyi' => 'required|string|max:255',
            'genre'=>'required|string|max:255',
            'rating' => 'required|integer|min:1|max:5',
            'mood' => 'required|string|max:255'
        ]);

        $playlist->update($validated);

        return to_route('playlist.index')
                         ->with('success', 'Berhasil memperbarui playlist.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Playlist $playlist)
    {
        $playlist->delete();

        return to_route('playlist.index')
                         ->with('success', 'Berhasil menghapus playlist.');
    }
}

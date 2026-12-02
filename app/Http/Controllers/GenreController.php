<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class GenreController extends Controller
{
    public function manageGenre()
    {
        $genres = Genre::withCount('games')->orderBy('name')->get();

        return view('managegenre')->with(
            ['genres' => $genres]
        );
    }
    public function newGenre()
    {
        return view('newgenre');
    }

    public function insert(Request $r)
    {
        $rules = [
            'name' => 'required|min:3|max:255',
        ];

        //validasi
        $validation = Validator::make($r->all(), $rules);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }

        $genre = new Genre();

        $genre->name = $r->name;

        $genre->save();

        return redirect('managegenre')->with('status', 'Genre "'.$genre->name.'" was added.');

    }

    public function updateView($id)
    {
        $genre = Genre::findOrFail($id);

        return view ('updategenre') -> with(
            ['genre' => $genre]
        );
    }

    public function updateGenre($id, Request $r)
    {
        $validation = Validator::make($r->all(), [
            'name' => 'required|min:3|max:255',
        ]);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }

        $genre = Genre::findOrFail($id);

        $genre-> name = $r->input('name');

        $genre->save();

        return redirect('managegenre')->with('status', 'Genre "'.$genre->name.'" was updated.');
    }

    public function delete($id)
    {
        $genre = Genre::findOrFail($id);

        // games.genre_id references genres without ON DELETE; refuse instead of a 500.
        if (Game::where('genre_id', $genre->id)->exists()) {
            return redirect('managegenre')->with('error', 'Genre "'.$genre->name.'" still has games and cannot be deleted.');
        }

        $genre->delete();

        return redirect('managegenre')->with('status', 'Genre "'.$genre->name.'" was deleted.');
    }
}

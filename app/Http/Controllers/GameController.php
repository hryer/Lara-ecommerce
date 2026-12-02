<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    public function index()
    {
        $lowestPrice = Game::with('genre')->take(4)->orderBy('price','asc')->get();
        $newest = Game::with('genre')->orderBy('rdate', 'desc')->take(4)->get();
        $featured = $newest->first();
        $genres = Genre::withCount('games')->orderBy('name')->get();

        return view('index', compact('lowestPrice', 'newest', 'featured', 'genres'));
    }

    public function store(Request $request)
    {
        $action = $request->action;

        $itemPerPage = 6;

        $genres = Genre::withCount('games')->orderBy('name')->get();
        $search = (string) $request->input('search', '');
        $by = in_array($request->by, ['name', 'genre'], true) ? $request->by : null;

        $query = Game::with('genre')->orderBy('name');
        if ($by === 'name') {
            $query->where('name', 'like', "%$search%");
        } elseif ($by === 'genre') {
            $query->whereIn('genre_id', Genre::where('name', 'like', "%$search%")->pluck('id'));
        }
        $games = $query->paginate($itemPerPage);

        return view('store', compact('games', 'action', 'genres', 'search', 'by'));

    }

    public function detail($id){
        $game = Game::with('genre')->findOrFail($id);
        $related = Game::with('genre')->where('genre_id', $game->genre_id)
            ->where('id', '!=', $game->id)->take(3)->get();

        return view('detail', compact('game', 'related'));
    }

    public function newGame()
    {
        $genres = Genre::all();
        return view('newgame',compact('genres'));
    }

    public function manageGame()
    {
        $games = Game::with('genre')->orderBy('name')->get();

        return view('managegame')->with(
            ['games' => $games]
        );
    }

    public function insert(Request $r)
    {
        $rules = [
            'name' => 'required|min:3|max:255',
            'price' =>'required|integer|min:1',
            'rdate' => 'required|date',
            'genre' => 'required|exists:genres,id',
            'picture' => 'required|'.self::IMAGE_RULE,
        ];

        //validasi
        $validation = Validator::make($r->all(), $rules);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }
        $game = new Game();

        $game->name = $r->name;
        $game->price = $r->price;
        $game->rdate = $r->rdate;
        $game->genre_id = $r->genre;
        $game->picture = $this->storePicture($r->file('picture'), 'games');
        $game->save();

        return redirect('managegame')->with('status', 'Game "'.$game->name.'" was added.');

    }

    public function updateView($id)
    {
        $game = Game::findOrFail($id);
        $genres = Genre::all();

        return view ('updategame',compact('game','genres'));
    }

    public function updateGame(Request $r)
    {
        $validation = Validator::make($r->all(), [
            'update_id' => 'required|exists:games,id',
            'name' => 'required|min:3|max:255',
            'price' =>'required|integer|min:1',
            'rdate' => 'required|date',
            'genre' => 'required|exists:genres,id',
            'picture' => 'nullable|'.self::IMAGE_RULE,
        ]);

        if($validation->fails()){
            return redirect()->back()->withErrors($validation)->withInput();
        }

        $game = Game::findOrFail($r->update_id);

        $game-> name = $r->name;
        $game-> price = $r->price;
        $game-> genre_id = $r->genre;
        $game-> rdate = $r->rdate;
        // The picture is optional on update: keep the current one if none is uploaded.
        if ($r->hasFile('picture')) {
            $game->picture = $this->storePicture($r->file('picture'), 'games');
        }

        $game->save();

        return redirect('managegame')->with('status', 'Game "'.$game->name.'" was updated.');
    }

    public function delete($id)
    {
        $game = Game::findOrFail($id);

        $game->delete();

        return redirect('managegame')->with('status', 'Game "'.$game->name.'" was deleted.');
    }

}

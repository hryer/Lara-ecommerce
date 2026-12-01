<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Rating;
use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class GameController extends Controller
{
    public function index()
    {
        $lowestPrice = Game::take(4)->orderBy('price','asc')->get();

        return view('index')->with(
            ['lowestPrice' => $lowestPrice]
        );
    }

    public function store(Request $request)
    {
        $action = $request->action;

        $itemPerPage = 6;

        $games = Game::paginate($itemPerPage);
        $genres = Genre::all();
        $search = (string) $request->input('search', '');

        if(isset($request->by)){
            if($request->by == 'name'){
                $games = Game::where('name', 'like', "%$search%")->paginate($itemPerPage);
            }
            else if($request->by == 'genre'){
                $genreIds = Genre::where('name','like', "%$search%")->pluck('id');
                $games = Game::whereIn('genre_id', $genreIds)->paginate($itemPerPage);
            }
        }
        return view('store', compact('games', 'action','genres'));

    }

    public function detail($id){
        $game = Game::findOrFail($id);
//        $rate = Rating::where("game_id","=",$id)->avg("rating");
//
//        if($rate == null){
            return view('detail', compact('game'));
//        }else{
//            return view('detail', compact('game','rate'));
//        }
    }

    public function newGame()
    {
        $genres = Genre::all();
        return view('newgame',compact('genres'));
    }

    public function manageGame()
    {
        $games = Game::all();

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

        return redirect('managegame');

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

        return redirect ('managegame');
    }

    public function delete($id)
    {
        $game = Game::findOrFail($id);

        $game->delete();

        return redirect('managegame');
    }

//    public function addRate(Request $r){
//        $rates = new Rating();
//        $rates->user_id = Auth::user()->id;
//        $rates->rating = $r->input("rating");
//        $rates->game_id = $r->input("id");
//        $rates->save();
//
//        return redirect()->back();
//    }

}

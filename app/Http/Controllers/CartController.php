<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Game;

class CartController extends Controller
{
    /**
     * The session keeps only [game_id, quantity] pairs; this loads the games
     * (dropping any that no longer exist) in the shape the views expect.
     */
    public static function items(): array
    {
        $cart = [];
        foreach ((array) session('cart', []) as $line) {
            $game = Game::find($line['game_id'] ?? null);
            if ($game) {
                $cart[] = ['game' => $game, 'quantity' => (int) $line['quantity']];
            }
        }

        return $cart;
    }

    public function index(){

        $cart = self::items();

        return view('cartview', compact('cart'));
    }

    private function inCart($cart, $id){
        for($i = 0 ; $i < count($cart) ; $i++){
            if($cart[$i]['game_id'] == $id)
                return $i;
        }

        return false;
    }

    public function insert(Request $request){

        $request->validate([
            'quantity' => 'required|integer|min:1|max:1000',
            'game_id' => 'required|integer|exists:games,id',
        ]);

        $cart = (array) session('cart', []);

        $index = $this->inCart($cart, $request->game_id);
        if($index !== false){
            $cart[$index]['quantity'] += (int) $request->quantity;
        }else{
            $cart[] = [
                'game_id' => (int) $request->game_id,
                'quantity' => (int) $request->quantity,
            ];
        }
        $request->session()->put('cart', $cart);

        $game = Game::find($request->game_id);

        return back()->with('status', '"'.$game->name.'" × '.(int) $request->quantity.' added to your cart.');
    }

    public function delete($id, Request $request){
        $cart = (array) session('cart', []);

        $index = $this->inCart($cart, $id);

        if ($index !== false) {
            array_splice($cart, $index, 1);
        }

        $request->session()->put('cart', $cart);

        return back()->with('status', 'Item removed from your cart.');
    }
}

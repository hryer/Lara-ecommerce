<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    public function insert(Request $r){

        $cart = CartController::items();

        if (count($cart) === 0) {
            return back();
        }

        $transaction = new Transaction();
        // The buyer is the logged-in user, not a value posted by the form.
        $transaction->user_id = Auth::id();
        $transaction->save();

        for($i = 0 ; $i < count($cart) ; $i++){
            $product_id = $cart[$i]['game']->id;
            $quantity = $cart[$i]['quantity'];
            $transaction->games()->attach( $product_id, ['quantity' => $quantity]);
        }

        session()->forget('cart');

        return back();
    }

    public function index(Request $request){

        $action = $request->action;

        $transactions = Transaction::with('user')->get();

        return view('transaction.index', compact('action', 'transactions'));
    }

    public function myGame(Request $request){
        $action = $request->action;

        $transactions = Transaction::where('user_id', Auth::user()->id)->get();

        return view('transaction.user', compact('action', 'transactions'));
    }

    public function delete($id){

        $transaction = Transaction::findOrFail($id);
        $transaction->delete();

        return back();
    }

    public function detail($id){

        $transaction = Transaction::findOrFail($id);

        return view('transaction.detail', compact('transaction'));
    }

}

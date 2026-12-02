<?php

namespace Database\Seeders;

use App\Models\Game;
use App\Models\Genre;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo catalogue: genres, games (pictures shipped in public/games) and one
 * sample order for the demo member so "My Games" and the admin transaction
 * pages have something to show.
 */
class GameTableSeeder extends Seeder
{
    public function run()
    {
        $genres = [];
        foreach (['Horror', 'Adventure', 'RPG', 'Simulation', 'Puzzle', 'Visual Novel'] as $name) {
            $genre = new Genre();
            $genre->name = $name;
            $genre->save();
            $genres[$name] = $genre->id;
        }

        $games = [
            ['Outlast II', 'Horror', 299000, '2017-04-25', 'games/CYD-jInWAAAcz8U.jpg'],
            ['Let The Game Begin', 'Horror', 149000, '2009-10-06', 'games/begin.jpg'],
            ['Crimson Forest', 'Adventure', 189000, '2016-03-12', 'games/2014-tumblr-wallpaper.jpg'],
            ['Starfall Odyssey', 'Adventure', 259000, '2017-08-01', 'games/galaxy-tumblr-backgroundwallpapers-tumblr-galaxy-ajilbab-com-portal-1280x800-2yip0fop.jpg'],
            ['Violet Woods Chronicles', 'RPG', 349000, '2017-11-17', 'games/hutan.jpg'],
            ['Autumn Trails', 'Simulation', 99000, '2015-09-23', 'games/landscapes_nature_trees_autumn_1280x1024_wallpaperhi.com.jpg'],
            ['Lakeside Fishing', 'Simulation', 79000, '2016-06-30', 'games/japan.jpg'],
            ['Balloon Drift', 'Puzzle', 49000, '2014-02-14', 'games/balon.jpg'],
            ['Pumpkin King Tales', 'Adventure', 129000, '2013-10-31', 'games/jacksally.jpg'],
            ['Sketchbook Days', 'Visual Novel', 89000, '2017-05-05', 'games/DP2.jpg'],
        ];

        $ids = [];
        foreach ($games as [$name, $genre, $price, $rdate, $picture]) {
            $game = new Game();
            $game->name = $name;
            $game->genre_id = $genres[$genre];
            $game->price = $price;
            $game->rdate = $rdate;
            $game->picture = $picture;
            $game->save();
            $ids[$name] = $game->id;
        }

        $member = User::where('email', 'member@gmail.com')->first();
        if ($member) {
            $transaction = new Transaction();
            $transaction->user_id = $member->id;
            // The demo keeps the year the store was made: date the sample order in 2017.
            $transaction->created_at = '2017-06-14 19:32:00';
            $transaction->updated_at = '2017-06-14 19:32:00';
            $transaction->save();
            $transaction->games()->attach($ids['Outlast II'], ['quantity' => 1]);
            $transaction->games()->attach($ids['Balloon Drift'], ['quantity' => 2]);
        }
    }
}

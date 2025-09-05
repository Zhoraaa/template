<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Word;

class WordController extends Controller
{
    //
    public function index()
    {
        return Word::get();
    }

    public function random_word()
    {
        return response()->json(
            [
                'word' => Word::inRandomOrder()->first()->word
            ]
        );
    }
}

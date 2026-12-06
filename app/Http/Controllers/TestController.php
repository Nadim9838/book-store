<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TestController extends Controller
{
    public function Testing(string $id = null, string $comment = null) {
        return view('first', compact('id', 'comment'));
    }
}

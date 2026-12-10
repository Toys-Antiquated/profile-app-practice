<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        // ① 表示するデータを用意する
        $name = '山田太郎';
        $age = 25;
        $hobbies = ['プログラミング', '読書', '旅行'];

        // ② ビューにデータを渡して返す
        return view('welcome', [
            'name' => $name,
            'age' => $age,
            'hobbies' => $hobbies,
        ]);
    }
}

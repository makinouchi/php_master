<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SampleController extends Controller
{
    public function index () {
        return view('index');
    }

    public function sample () {
        $test = '傘はいりません';
        $number = 9;
        $count = 0;
        $names = ['test1', 'test2', 'test3'];
        $records = [];

        // withでデータを渡す
        return view('sample')->with([
            'test' => $test,
            'number' => $number,
            'count' => $count,
            'names' => $names,
            'records' => $records,
       ]);
    }

    public function sample1 () {
        return view('sample1');
    }

    public function sample2 () {
        return view('sample2');
    }

    public function sample3 () {
        return view('sample3');
    }
}

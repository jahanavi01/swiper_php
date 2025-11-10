<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;

use Illuminate\Http\Request;

class SwipeController extends Controller
{
public function index(){
    $response=Http::get('https://picsum.photos/v2/list');
    if($response->successful()){
        $cards=$response->json();
    }
    else{
        $cards=[];
    }
    return view('index',compact('cards'));
}
}

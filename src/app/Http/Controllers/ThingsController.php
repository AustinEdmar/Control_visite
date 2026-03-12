<?php

namespace App\Http\Controllers;

use App\Http\Resources\ThingsResource;
use App\Models\Thing;
use Illuminate\Http\Request;

class ThingsController extends Controller
{
    public function index()
    {

      //  dd('cheguei');
        //retornar todas as todos que pertencem ao usuario logado
        $things = Thing::get();
        
        return ThingsResource::collection($things);
    }
}

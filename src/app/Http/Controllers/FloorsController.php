<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Floor;
use App\Http\Resources\FloorResource;

class FloorsController extends Controller
{
    
    public function index()
    {
        $floors = Floor::all();
        return new FloorResource($floors);
    }
}

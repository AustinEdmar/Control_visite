<?php

namespace App\Http\Controllers;

use App\Http\Resources\NacionalityResource;
use App\Models\Nacionality;
use Illuminate\Http\Request;

class NacionalityController extends Controller
{
    public function index()
    {
        $nacionalities = Nacionality::get();
        return NacionalityResource::collection($nacionalities);
    }
}

<?php

namespace App\Http\Controllers;

use App\Http\Resources\DirectionResource;
use App\Models\Direction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DirectionController extends Controller
{
  /*
  public function __construct()
  {
      $this->middleware('auth:api');
  }*/
  
    public function index()
    {

      
        $direction = Direction::get();
        
        return DirectionResource::collection($direction);

    
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $direction = Direction::create([
            'name' => $request->name,

        ]);

        return new DirectionResource($direction);
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $direction = Direction::findOrFail($id);

        $direction->update([
            'name' => $request->name,
        ]);

        return new DirectionResource($direction);
    }

    public function destroy($id)
    {
        $direction = Direction::findOrFail($id);
        $direction->delete();

        return response()->json(null, 204);
    }
}

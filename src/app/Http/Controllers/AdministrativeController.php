<?php

namespace App\Http\Controllers;

use App\Http\Resources\AdminAreaResource;
use App\Http\Resources\AreaAdminResource;
use App\Models\Administrative;
use App\Models\Manage_subject;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;


class AdministrativeController extends Controller
{

    public function __construct()
    {
        //aqui ele bloqueia tudo, podemos colocar except ou only ->only();
        $this->middleware('auth:api')->except('index'); 
    } 

   
       /**
     * Lista todos os administrativos.
     */
    public function index()
    {
        $administratives = Administrative::with(['direction'])->get();
         return new AdminAreaResource($administratives);
        
    }


    public function adminarea()
    {
       /*  $administratives = Administrative::with(['direction'])->get();
         return new AdminAreaResource($administratives);
         */

         $user = Auth::user();

         $administratives = Manage_subject::Where('administrative_id', $user->administrative_id)->orderBy('id', 'DESC')->with(['visitor','progress'])->get();

         return new AdminAreaResource($administratives);
         
    }

    /**
     * Armazena um novo administrativo.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string', 
            'direction_id' => 'nullable|exists:directions,id',
            'extention' => 'required|string',
            'floor_id' => 'required|exists:floors,id',
          
        ]);

        $admin = Administrative::create([
            'name' => $validated['name'],
            'direction_id' => $validated['direction_id'] ?? null,
            'extention' => $validated['extention'],
            'floor_id' => $validated['floor_id'],
        ]);

       

        return response()->json([
            'message' => 'Administrative criado com sucesso!',
            'data' => $admin->load(['direction'])
        ], 201);
    }

    /**
     * Mostra um administrativo específico.
     */
    public function show($id)
    {
        $admin = Administrative::with(['direction'])->findOrFail($id);
        return response()->json($admin->load(['direction']));
    }

    /**
     * Atualiza um administrativo.
     */
    public function update(Request $request, $id)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'direction_id' => 'nullable|exists:directions,id',
        'extention' => 'required|string',
        'floor_id' => 'required|exists:floors,id',
    ]);

    $admin = Administrative::findOrFail($id);

    $admin->update([
        'name' => $validated['name'],
        'direction_id' => $validated['direction_id'] ?? $admin->direction_id,
        'extention' => $validated['extention'],
        'floor_id' => $validated['floor_id'],
    ]);

    return response()->json([
        'message' => 'Administrative atualizado com sucesso!',
        'data' => $admin->load(['direction'])
    ]);
}


    /**
     * Remove um administrativo.
     */
    public function destroy($id)
    {
        $admin = Administrative::findOrFail($id);
     /*    $admin->departments()->detach();
        $admin->sections()->detach(); */
        $admin->delete();

        return response()->json(['message' => 'Administrative removido com sucesso!']);
    }



   
   
    
}

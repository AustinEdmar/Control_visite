<?php 

namespace App\Http\Controllers;

use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {

      //  dd('cheguei');
        //retornar todas as todos que pertencem ao usuario logado
        $users = User::get();
        return UserResource::collection($users);
        //return new PoliceRankResource($police);

    }

    public function show(User $user)
    {
        return new UserResource($user);
    }

    public function store(Request $request)
    {
        $input = $request->all();
       /*  if(!empty($input['password'])){
            $input['password'] = bcrypt($input['password']);
       } */
        $user = User::create($input);
        return new UserResource($user);
    }

   

public function update(Request $request, User $user)
{
    try {
        // Validação dos dados
        $validatedData = $request->validate([
            'first_name' => 'nullable|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'email' => 'nullable|email|unique:users,email,' . $user->id,
            'level_id' => 'nullable|exists:levels,id',
            'status_id' => 'nullable|exists:statuses,id',
            'gender_id' => 'nullable|exists:genders,id',
            /* 'direction_id' => 'nullable|exists:directions,id',
            'department_id' => 'nullable|exists:departments,id',
            'section_id' => 'nullable|exists:sections,id', */
            'police_rank_id' => 'nullable|exists:police_ranks,id',
        ]);

        // Atualiza apenas os campos enviados
        $user->fill($validatedData);
        $user->save();

        // Carrega as relações para retornar dados completos
        $user->load([
            'status', 
            'gender', 
            /* 'direction', 
            'department', 
            'section',  */
            'police_rank',
            'level',
        ]);

        return response()->json([
            'message' => 'Usuário atualizado com sucesso',
            'data' => new UserResource($user)
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'message' => 'Dados inválidos',
            'errors' => $e->errors()
        ], 422);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'Erro interno do servidor',
            'error' => $e->getMessage()
        ], 500);
    }
}

    public function destroy(User $user)
    {
      $user->delete();
      return response()->json(['message' => 'Usuário deletado com sucesso.'], 200);
    }
}

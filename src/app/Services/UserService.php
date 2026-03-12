<?php

namespace App\Services;
use Illuminate\Support\Facades\Log;
use App\Exceptions\UserHasBeenTaken;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class UserService
{
     public function update(User $user, array $input)
    {
        // Verifica email apenas se ele foi enviado
        if (isset($input['email']) && $input['email'] !== $user->email) {
            $checkEmailUser = User::where('email', $input['email'])
                ->where('id', '!=', $user->id)
                ->exists();
                
            if ($checkEmailUser) {
                throw new UserHasBeenTaken();
            }
        }

        // Trata o upload da imagem se for um arquivo
        if (isset($input['image']) && $input['image'] instanceof \Illuminate\Http\UploadedFile) {
            // Remove imagem antiga se existir
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }

            // Salva nova imagem
            $path = $input['image']->store('users', 'public');
            $input['image'] = $path;
        }

        // Trata a senha se fornecida
        if (isset($input['password'])) {
            $input['password'] = bcrypt($input['password']);
        }

        // Remove campos vazios ou null
        $input = array_filter($input, function($value) {
            return $value !== null && $value !== '';
        });

        $user->fill($input);
        $user->save();

        return $user->fresh();
    } 

    // UserService.php
   /*  public function update(User $user, array $input)
    {
        // Verifica email apenas se ele foi enviado
        if (isset($input['email']) && $input['email'] !== $user->email) {
            $checkEmailUser = User::where('email', $input['email'])
                ->where('id', '!=', $user->id)
                ->exists();
                
            if ($checkEmailUser) {
                throw new UserHasBeenTaken();
            }
        }

        // Trata o upload da imagem
        $file = request()->file('image');
        if ($file && $file->isValid()) {
            // Remove imagem antiga se existir
            if ($user->image) {
                Storage::disk('public')->delete($user->image);
            }

            // Gera um nome único para o arquivo
            $fileName = time() . '_' . $file->getClientOriginalName();
            
            // Salva nova imagem
            $path = $file->storeAs('users', $fileName, 'public');
            $input['image'] = $path;
            
            \Illuminate\Support\Facades\Log::info('Upload processado:', [
                'original_name' => $file->getClientOriginalName(),
                'saved_path' => $path,
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType()
            ]);
        }

        // Trata a senha se fornecida
        if (isset($input['password'])) {
            $input['password'] = bcrypt($input['password']);
        }

        // Remove campos vazios ou null
        $input = array_filter($input, function($value) {
            return $value !== null && $value !== '';
        });

        $user->fill($input);
        $user->save();

        return $user->fresh();
    } */


}
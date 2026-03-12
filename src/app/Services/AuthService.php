<?php

namespace App\Services;

use App\Events\ForgotPassword;
use App\Events\UserRegistered;
use App\Exceptions\LoginInvalidException;
use App\Exceptions\ResetPasswordTokenInvalidException;
use App\Exceptions\UserHasBeenTaken;
use App\Exceptions\VerifyEmailTokenInvalidException;
use App\Models\User;
use App\Models\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AuthService
{
    public function login(string $email, string $password)
    {
       $login = [
        'email' => $email,
        'password' => $password,
       ];

       if(!$token = auth()->attempt($login)){

        throw new LoginInvalidException();
       }

       // Verifica o status do usuário autenticado
    if (auth()->user()->status_id == '2') {
        auth()->logout(); // invalida o token gerado
        throw new \Exception('Este usuário esta desativado ou bloqueado, tente contactar o administrador.');
    }

       return [
            'access_token' => $token,
            'token_type' => 'Bearer',
       ];
    }



    public function register(array $input)
{
    $user = User::where('email', $input['email'])->exists();

    if (!empty($user)) {
        throw new UserHasBeenTaken();
    }

    // Verifique se o arquivo de imagem foi enviado
    if (isset($input['image'])) {
        $file = $input['image'];
        $path = $file->store('users', 'public');
        $input['image'] = $path; // Armazene o caminho da imagem
    }

    $userPassword = bcrypt($input['password'] ?? Str::random(10));
    $user = User::create([
        'first_name' => $input['first_name'],
        'last_name' => $input['last_name'],
        'email' => $input['email'],
        'birthday' => $input['birthday'],
        'phone_number' => $input['phone_number'],
        'police_rank_id' => $input['police_rank_id'],
        'level_id' => '4',
        'administrative_id' => $input['administrative_id'],
        /* 'direction_id' => $input['direction_id'],
        'department_id' => $input['department_id'],
        'section_id' => $input['section_id'], */
        'gender_id' => $input['gender_id'],
        'status_id' => '2',
        'password' => $userPassword,
        'confirmation_token' => Str::random(60), // Gerar uma string para o token
    ]);

    event(new UserRegistered($user)); // Descomente se necessário
    return $user;
}

    public function verifyEmail(string $token)
    {
        $user = User::where('confirmation_token', $token)->first();

        if(empty($user)){
            throw new VerifyEmailTokenInvalidException();
        }

        $user->confirmation_token = null;
        $user->email_verified_at = now();
        $user->save();

        return $user;
    }

    public function forgotPassword(string $email)
    {
        $user = User::where('email', $email)->firstOrFail();

        $token = Str::random(60);

        PasswordReset::create([
            'email' => $user->email,
            'token' => $token,
            'created_at' => now()
        ]);

        event(new ForgotPassword($user, $token));

        return '';
    }
    public function resetPassword(string $email, string $password, string $token)
    {
        $passReset = PasswordReset::where('email', $email)->where('token', $token)->first();

        if(empty($passReset)){
            throw new ResetPasswordTokenInvalidException();

        }
        $user = User::where('email', $email)->firstOrfail();

        $user->password = bcrypt($password);

        $user->save();

        PasswordReset::where('email', $email)->delete();

        return '';



    }
}




<?php
namespace App\Http\Repositories;

use App\Models\User;

class AuthRepository implements AuthRepositoryInterface {
    public function register($data){
        return User::create($data);
    }

    public function getUser($email){
        return User::query()->where("email", $email)->first();
    }

    public function updateTokenText($data){
        User::query()->where("email", $data["email"])->update(["token" => $data["token"]]);
    }
}

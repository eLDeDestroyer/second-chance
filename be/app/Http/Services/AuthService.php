<?php
namespace App\Http\Services;


use App\Exceptions\WithStatusException;
use App\Http\Repositories\AuthRepositoryInterface;
use Illuminate\Support\Facades\Hash;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Validator;

class AuthService implements AuthServiceInterface {
    protected $repo;
    public function __construct(AuthRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function register($data){
        $validate = Validator::make($data, [
            "username" => "required",
            "email" => "required|unique:users,email",
            "password" => "required"
        ]);


        if($validate->fails()){
            throw new WithStatusException($validate->errors()->first(), 422);
        }

        $password = $data["password"];
        $data["password"] = Hash::make($data["password"]);
        $user = $this->repo->register($data);

        if(!$token = JWTAuth::claims(["id" => $user->id,"role" => "user"])->attempt(["email" => $data["email"], "password" => $password])){
            throw new WithStatusException("token cannot parse", 422);
        }

        $this->repo->updateTokenText(["email" => $data["email"], "token" => $token]);

        return $token;
    }

    public function login($data){
        $validate = Validator::make($data, [
            "email" => "required|exists:users,email",
            "password" => "required"
        ]);


        if($validate->fails()){
            throw new WithStatusException($validate->errors()->first(), 422);
        }

        $user = $this->repo->getUser($data["email"]);

        if( $user->role == "user"){
            if($token = JWTAuth::claims(["id" => $user->id,"role" => "user"])->attempt(["email" => $data["email"], "password" => $data["password"]])){
                $this->repo->updateTokenText(["email" => $data["email"], "token" => $token]);
                return $token;
            }
        }

        if($user->role == "admin"){
            if($token = JWTAuth::claims(["id" => $user->id,"role" => "admin"])->attempt(["email" => $data["email"], "password" => $data["password"]])){
                $this->repo->updateTokenText(["email" => $data["email"], "token" => $token]);
                return $token;
            }
        }


        throw new WithStatusException("token cannot parse", 422);
    }
}

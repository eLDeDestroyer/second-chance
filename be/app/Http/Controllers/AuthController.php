<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use App\Http\Services\AuthServiceInterface;
use Exception;
use Illuminate\Http\Request;


class AuthController extends Controller
{
    protected $service;
    public function __construct(AuthServiceInterface $service)
    {
        $this->service = $service;
    }

    public function register(Request $request){
        try{
            $data = $this->service->register($request->only("username", "email", "password"));
            return Response::success($data, "success register");
        }catch(Exception $e){
            return Response::error($e, "fails register");
        }
    }

    public function login(Request $request){
        try{
            $data =$this->service->login($request->only("email", "password"));
            return Response::success($data, "success login");
        }catch(Exception $e){
            return Response::error($e, "fails login");
        }
    }
}

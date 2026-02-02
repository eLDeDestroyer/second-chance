<?php
namespace App\Http\Services; 


interface AuthServiceInterface {
    public function register($data);
    public function login($data);
}

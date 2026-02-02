<?php
namespace App\Http\Repositories;


interface AuthRepositoryInterface {
    public function register($data);
    public function getUser($email);
    public function updateTokenText($data);
}

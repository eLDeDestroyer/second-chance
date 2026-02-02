<?php
namespace App\Http\Repositories;

interface TodoRepositoryInterface {
    public function addTodo($data);
    public function getTodos();
    public function getTodoDetail($id);
    public function deleteTodo($id);
    public function isOpen($id);
}

<?php
namespace App\Http\Services;


interface TodoServiceInterface {
    public function addTodo($data, $file);
    public function getTodos();
    public function getTodoDetail($id);
    public function deleteTodo($id);
    public function isOpen($id);
    public function downloadFile($id);
}

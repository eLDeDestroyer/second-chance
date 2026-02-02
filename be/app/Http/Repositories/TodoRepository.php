<?php
namespace App\Http\Repositories;
use App\Models\Todo;

class TodoRepository implements TodoRepositoryInterface {
    public function addTodo($data){
        Todo::query()->create($data);
    }
    public function getTodos(){
        return Todo::query()->select("message", "is_open", "status", "user_id","id")
                ->with(["user:id,username"])
                ->get();
    }
    public function getTodoDetail($id){
        return Todo::query()->select("id","message","file_path", "user_id")
                ->with(["user:id,username"])
                ->where("id",$id)
                ->first();
    }
    public function deleteTodo($id){
        Todo::query()->where("id", $id)->delete();
    }
    public function isOpen($id){
        Todo::query()->where("id", $id)->update(["is_open" => true]);
    }
}

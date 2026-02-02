<?php
namespace App\Http\Services;


use App\Events\SendEmailEvent;
use App\Exceptions\WithStatusException;
use App\Http\Repositories\TodoRepositoryInterface;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Validator;


class TodoService implements TodoServiceInterface {

    protected $repo;
    public function __construct(TodoRepositoryInterface $repo)
    {
        $this->repo = $repo;
    }

    public function addTodo($data, $file){
        $userId = JWTAuth::parseToken()->getPayload();
        $validate = Validator::make(
            array_merge($data, ['file' => $file]),
            [
                'message' => 'required|string',
                'file' => 'file|mimes:png,jpg,pdf|max:2048',
            ]
        );

        if ($validate->fails()) {
            throw new WithStatusException($validate->errors()->first(),422);
        }

        SendEmailEvent::dispatch(
            ["email" => "ggg153563@gmail.com", "username" => "el"]
        );

        $fileName = time() . $file->getClientOriginalName();
        $path = $file->storeAs("files", $fileName, "private");

        $data["file_path"] = $path;
        $data["user_id"] = $userId["id"];

        $this->repo->addTodo($data);
    }

    public function getTodos(){
        return $this->repo->getTodos();
    }
    public function getTodoDetail($id){
        return $this->repo->getTodoDetail($id);
    }
    public function deleteTodo($id){
        $this->repo->deleteTodo($id);
    }
    public function isOpen($id){
        $this->repo->isOpen($id);
    }

    public function downloadFile($id){
        $data = $this->repo->getTodoDetail($id);
        return $data->file_path;
    }
}

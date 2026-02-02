<?php

namespace App\Http\Controllers;

use App\Helpers\Response;
use App\Http\Services\TodoServiceInterface;
use Illuminate\Http\Request;
use Exception;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    protected $service;
    public function __construct(TodoServiceInterface $service)
    {
        $this->service = $service;
    }

    public function addTodo(Request $request){
        try{
            $this->service->addTodo($request->only("message"), $request->file("file"));
            return Response::success("", "success add todo");
        }catch(Exception $e){
            return Response::error($e, "fails add todo");
        }
    }

    public function getTodos(){
        try{
            $data = $this->service->getTodos();
            return Response::success($data, "success get todo");
        }catch(Exception $e){
            return Response::error($e, "fails get todo");
        }
    }

    public function getTodoDetail($id){
        try{
            $data = $this->service->getTodoDetail($id);
            return Response::success($data, "success get todo detail");
        }catch(Exception $e){
            return Response::error($e, "fails get todo detail");
        }
    }

    public function deleteTodo($id){
        try{
            $this->service->deleteTodo($id);
            return Response::success("", "success delete todo");
        }catch(Exception $e){
            return Response::error($e, "fails delete todo");
        }
    }

    public function isOpen($id){
        try{
            $this->service->isOpen($id);
            return Response::success("", "success open todo");
        }catch(Exception $e){
            return Response::error($e, "fails open todo");
        }
    }


    public function downloadFile($id){
        try{
            $path = $this->service->downloadFile($id);
            return response()->download(
                Storage::disk("private")->path($path)
            );
        }catch(Exception $e){
            return Response::error($e, "fails download file todo");
        }
    }
}

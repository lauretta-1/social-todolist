<?php

namespace App\Http\Controllers\Todo;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\User\UserResource;
use App\Http\Requests\Todo\AddItemRequest;
use App\Http\Requests\Todo\InviteUserRequest;
use App\Http\Resources\Todo\TodoItemResource;
use App\Http\Resources\Todo\TodolistResource;
use App\Interfaces\User\UserRepositoryInterface;
use App\Http\Requests\Todo\CreateTodolistRequest;
use App\Http\Requests\Todo\UpdateTodolistRequest;
use App\Interfaces\Todo\TodolistRepositoryInterface;

class TodolistController extends Controller
{
    protected $todolistRepository;
    protected $userRepository;

    public function __construct(TodolistRepositoryInterface $todolistRepository, UserRepositoryInterface $userRepository)
    {
        $this->todolistRepository = $todolistRepository;
        $this->userRepository = $userRepository;
    }

    public function index(Request $request)
    {
        $paginateCount = request()->query('perview', 10);
        $todolists = $this->todolistRepository->getTodolistsForUser($request->user()->id, $paginateCount);
        return res_success(TodolistResource::collection($todolists)->response()->getData());
    }

    public function store(CreateTodolistRequest $request)
    {
        $validated_data = $request->validated();
        $todo_list = $this->todolistRepository->createTodoList($validated_data);
        return res_created(new TodoListResource($todo_list), "Todo-List created successfully");
    }

    public function show(string $uuid)
    {
        $todolist = $this->todolistRepository->findByUuid($uuid);
        if (!$todolist || !$this->todolistRepository->isMember($todolist, Auth::id())) {
            return res_not_found("Todolist not found or you are not a member.");
        }
        return res_success(new TodoListResource($todolist), "Todo-List fetched successfully");
    }

    public function update(UpdateTodolistRequest $request, $uuid)
    {
        $validated_data = $request->validated();
        $todo_list = $this->todolistRepository->updateTodoList($validated_data, $uuid);
        if(!$todo_list){
            return res_not_found("Unauthorized or todolist not found.");
        }
        return res_success(new TodoListResource($todo_list), "Todo-List updated successfully");
    }

    public function destroy(string $uuid)
    {
        $todolist = $this->todolistRepository->findByUuid($uuid);
        if (!$todolist || $todolist->user_id != Auth::id()) {
            return response()->json(['message' => 'Unauthorized or todolist not found.'], 403);
        }
        $todolist->items()->delete();
        $todolist->members()->detach();
        $todolist->delete();
        return res_general_success("Deleted Successfully");
    }

    public function addItem(AddItemRequest $request, string $uuid)
    {
        $validated_data = $request->validated();
        $item = $this->todolistRepository->addItemToTodoList($validated_data, $uuid);
        if(!$item){
            return res_not_found("Todolist not found or you are not a member.");
        }
        
        return res_success(new TodoItemResource($item), "Item successfully added to todo-list");
    }

    public function allUsers(Request $request)
    {
        $paginateCount = request()->query('perview', 10);
        $username = $request->query('username');

        $users = $this->userRepository->getAll($paginateCount, $username);

        if ($users->isEmpty()) {
            return response()->json(['message' => 'No users found.'], 404);
        }

        return res_success(UserResource::collection($users)->response()->getData());
    }
    
    public function inviteUser(InviteUserRequest $request, string $uuid)
    {
        $validated_data = $request->validated();

        $response = $this->todolistRepository->inviteUser($validated_data, $uuid);
        if ($response === 'unauthorized') {
            return res_not_found('Unauthorized or todolist not found.');
        }
        
        if ($response === 'user_not_found') {
            return res_not_found('User to invite not found.');
        }
        
        if ($response === 'already_member') {
            return res_general_success('User is already a member of this todolist.');
        }
        
        if ($response === 'success') {
            return res_general_success('User invited successfully.');
        }
        
        // Fallback for any unexpected scenarios
        return res_error('An unexpected error occurred.');
    }
}

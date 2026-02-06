<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use Illuminate\Http\Request;
use App\Actions\user\StoreUserAction;
use App\DTOs\UserDTO;
use Illuminate\Support\Facades\Hash;
use App\Actions\user\LoginAction;
use App\Models\User;

class UserController extends Controller
{
    public function show(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(
                [
                    "message" => "User not found",
                ],
                404,
            );
        }
        return response()->json([
            "user" => $user,
        ]);
    }

    public function points($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(
                [
                    "message" => "User not found",
                ],
                404,
            );
        }
        return response()->json([
            "point" => $user->point,
        ]);
    }

    public function login(LoginRequest $request, LoginAction $action)
    {
        try {
            $result = $action->execute($request);

            return response()->json([
                "user" => $result["user"],
                "token" => $result["token"],
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "message" => "Failed to login",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }

    public function store(Request $request, StoreUserAction $action)
    {
        try {
            $dto = UserDTO::fromRequest($request);
            $user = $action->execute($dto);
            return response()->json([
                "user" => $user,
                "message" => "User created successfully",
            ]);
        } catch (\Exception $e) {
            return response()->json(
                [
                    "message" => "Failed to create user",
                    "error" => $e->getMessage(),
                ],
                500,
            );
        }
    }
}

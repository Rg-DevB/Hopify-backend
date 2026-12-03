<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Foundation\Actions\RegisterClinicAction;
use App\Modules\Foundation\Models\User;
use App\Modules\Foundation\Requests\LoginRequest;
use App\Modules\Foundation\Requests\RegisterRequest;
use App\Modules\Foundation\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Register a new clinic (central route, no tenant yet).
     */
    public function register(RegisterRequest $request, RegisterClinicAction $action): JsonResponse
    {
        $result = $action->execute($request->validated());
        $tenant = $result['tenant'];

        return response()->json([
            'token' => $result['token'],
            'token_type' => 'Bearer',
            'user' => $result['user'],
            'tenant' => [
                'id' => $tenant->id,
                'name' => $tenant->name,
                'slug' => $tenant->slug,
                'domain' => $tenant->domains()->first()?->domain,
            ],
        ], 201);
    }

    /**
     * Log in on a tenant domain and issue a Sanctum token.
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $user = User::where('email', $request->validated('email'))->first();

        if (! $user || ! Hash::check($request->validated('password'), $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are incorrect.'],
            ]);
        }

        return response()->json([
            'token' => $user->createToken('api')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
            'tenant' => [
                'id' => tenant('id'),
                'name' => tenant('name'),
                'slug' => tenant('slug'),
            ],
        ]);
    }

    /**
     * Revoke the current access token.
     */
    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Logged out.']);
    }

    /**
     * The authenticated user, with roles and permissions.
     */
    public function me(Request $request): JsonResponse
    {
        return response()->json([
            'user' => new UserResource($request->user()),
            'tenant' => [
                'id' => tenant('id'),
                'name' => tenant('name'),
                'slug' => tenant('slug'),
            ],
        ]);
    }
}

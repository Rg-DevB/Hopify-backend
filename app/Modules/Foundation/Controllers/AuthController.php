<?php

declare(strict_types=1);

namespace App\Modules\Foundation\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Foundation\Actions\RegisterClinicAction;
use App\Modules\Foundation\Models\User;
use App\Modules\Foundation\Requests\ForgotPasswordRequest;
use App\Modules\Foundation\Requests\LoginRequest;
use App\Modules\Foundation\Requests\RegisterRequest;
use App\Modules\Foundation\Requests\ResetPasswordRequest;
use App\Modules\Foundation\Resources\UserResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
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
     * Send a password reset link. Always answers with the same
     * generic message, whether the email exists or not.
     */
    public function forgotPassword(ForgotPasswordRequest $request): JsonResponse
    {
        Password::sendResetLink($request->validated());

        return response()->json([
            'message' => 'If an account exists for this email, a password reset link has been sent.',
        ]);
    }

    /**
     * Reset the password with the emailed token and revoke
     * every existing API token for the user.
     */
    public function resetPassword(ResetPasswordRequest $request): JsonResponse
    {
        $status = Password::reset(
            $request->validated(),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password])->save();
                $user->tokens()->delete();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            throw ValidationException::withMessages([
                'email' => [__($status)],
            ]);
        }

        return response()->json(['message' => 'Your password has been reset.']);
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

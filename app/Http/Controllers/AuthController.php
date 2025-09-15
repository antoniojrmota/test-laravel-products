<?php
namespace App\Http\Controllers;

use App\Http\Requests\IssueTokenRequest;
use App\Http\Requests\RegisterUserRequest;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    /**
    * @OA\Post(
    *     path="/api/register",
    *     summary="Register a new user",
    *     tags={"Auth"},
    *     @OA\RequestBody(
    *         required=true,
    *         request="body",
    *         @OA\JsonContent(
    *             required={"name","email","password"},
    *             @OA\Property(property="name", type="string", example="Ana"),
    *             @OA\Property(property="email", type="string", example="ana@example.com"),
    *             @OA\Property(property="password", type="string", example="password")
    *         )
    *     ),
    *     @OA\Response(response=201, description="User created successfully"),
    *     @OA\Response(response=422, description="Invalid data")
    * )
     */
    public function register(RegisterUserRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);
        return response()->json([
            'message' => 'Usuário criado com sucesso',
            'data' => $user,
            'errors' => null,
        ], 201);
    }
    /**
    * @OA\Post(
    *     path="/api/issueToken",
    *     summary="Emitir token de autenticação",
    *     tags={"Auth"},
    *     @OA\RequestBody(
    *         required=true,
    *         @OA\JsonContent(
    *             required={"email","password"},
    *             @OA\Property(property="email", type="string", example="test@example.com"),
    *             @OA\Property(property="password", type="string", example="password")
    *         )
    *     ),
    *     @OA\Response(response=200, description="Token generated successfully"),
    *     @OA\Response(response=401, description="Invalid credentials")
    * )
     */
    public function issueToken(IssueTokenRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = User::where('email', $validated['email'])->first();
        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return response()->json([
                'message' => 'Credenciais inválidas',
                'errors' => ['Credenciais inválidas'],
            ], 401);
        }

        $token = $user->createToken('api-token')->plainTextToken;
        return response()->json([
            'message' => 'Token emitido com sucesso',
            'data' => [
                'token' => $token,
                'token_auth' => 'Bearer ' . $token,
            ],
            'errors' => null,
        ]);
    }
}

<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\AutenticateService;
use App\Services\UserService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class LoginController extends Controller
{

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, AutenticateService $autenticateService): JsonResponse
    {
        $email = $request->get('email');
        $password = $request->get('password');
        return response()->json($autenticateService->autenticate($email, $password), Response::HTTP_OK);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}

<?php

namespace App\OpenApi;

/**
 * @OA\Info(
 *     title="Product API",
 *     version="1.0.0",
 *     description="API for managing products"
 * )
 *
 * @OA\Tag(
 *     name="Products",
 *     description="API Endpoints for Products CRUD"
 * )
 *
 * @OA\Tag(
 *     name="Auth",
 *     description="API Endpoints for User Authentication"
 * )
 *
 * @OA\SecurityScheme(
 *     securityScheme="bearerAuth",
 *     type="http",
 *     scheme="bearer",
 *     bearerFormat="JWT",
 *     description="Use o token no formato: Bearer {token}"
 * )
 */
class Info {}

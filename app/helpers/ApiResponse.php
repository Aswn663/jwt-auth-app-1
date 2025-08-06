<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;

class ApiResponse
{
   
    public static function continue(): JsonResponse
    {
        return response()->json(['message' => 'Continue'], 100);
    }

    public static function ok($data = null): JsonResponse
    {
        return response()->json(['data' => $data], 200);
    }

    public static function created($data = null): JsonResponse
    {
        return response()->json(['data' => $data], 201);
    }

    public static function accepted(string $message = 'Accepted'): JsonResponse
    {
        return response()->json(['message' => $message], 202);
    }

    public static function noContent(): JsonResponse
    {
        return response()->noContent(204);
    }

    public static function movedPermanently(string $newUrl): JsonResponse
    {
        return response()->json(['message' => 'Moved Permanently'], 301)
            ->header('Location', $newUrl);
    }

    public static function found(string $newUrl): JsonResponse
    {
        return response()->json(['message' => 'Found'], 302)
            ->header('Location', $newUrl);
    }

    public static function notModified(): JsonResponse
    {
        return response()->json(['message' => 'Not Modified'], 304);
    }

    public static function badRequest(string $message = 'Bad Request'): JsonResponse
    {
        return response()->json(['error' => $message], 400);
    }

    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return response()->json(['error' => $message], 401);
    }

    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return response()->json(['error' => $message], 403);
    }

    public static function notFound(string $message = 'Not Found'): JsonResponse
    {
        return response()->json(['error' => $message], 404);
    }

    public static function methodNotAllowed(string $message = 'Method Not Allowed'): JsonResponse
    {
        return response()->json(['error' => $message], 405);
    }

    public static function conflict(string $message = 'Conflict'): JsonResponse
    {
        return response()->json(['error' => $message], 409);
    }

    public static function unsupportedMediaType(string $message = 'Unsupported Media Type'): JsonResponse
    {
        return response()->json(['error' => $message], 415);
    }

    public static function unprocessableEntity(array $errors = []): JsonResponse
    {
        return response()->json([
            'message' => 'Unprocessable Entity',
            'errors' => $errors
        ], 422);
    }

    public static function tooManyRequests(string $message = 'Too Many Requests'): JsonResponse
    {
        return response()->json(['error' => $message], 429);
    }

    // ❌ 5xx – Server Errors
    public static function internalServerError(string $message = 'Internal Server Error'): JsonResponse
    {
        return response()->json(['error' => $message], 500);
    }

    public static function notImplemented(string $message = 'Not Implemented'): JsonResponse
    {
        return response()->json(['error' => $message], 501);
    }

    public static function badGateway(string $message = 'Bad Gateway'): JsonResponse
    {
        return response()->json(['error' => $message], 502);
    }

    public static function serviceUnavailable(string $message = 'Service Unavailable'): JsonResponse
    {
        return response()->json(['error' => $message], 503);
    }

    public static function gatewayTimeout(string $message = 'Gateway Timeout'): JsonResponse
    {
        return response()->json(['error' => $message], 504);
    }
}

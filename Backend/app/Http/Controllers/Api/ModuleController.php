<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Modules; // Keep this as is if your model is named "Modules"
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * @OA\Tag(
 *     name="Modules",
 *     description="API Endpoints for module management"
 * )
 */
class ModuleController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/modules",
     *     tags={"Modules"},
     *     summary="Create a new module",
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             @OA\Property(property="name", type="string", maxLength=255, example="Database Systems"),
     *             @OA\Property(property="color", type="string", maxLength=7, example="#00FF00", description="Hex color code")
     *         )
     *     ),
     *     @OA\Response(
     *         response=201,
     *         description="Module created successfully",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=true),
     *             @OA\Property(property="message", type="string", example="Module created successfully"),
     *             @OA\Property(property="data", type="object",
     *                 @OA\Property(property="id", type="string", format="uuid"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="color", type="string")
     *             )
     *         )
     *     ),
     *     @OA\Response(
     *         response=422,
     *         description="Validation error",
     *         @OA\JsonContent(
     *             @OA\Property(property="success", type="boolean", example=false),
     *             @OA\Property(property="message", type="string", example="Validation failed"),
     *             @OA\Property(property="errors", type="object")
     *         )
     *     ),
     *     @OA\Response(
     *         response=500,
     *         description="Server error"
     *     )
     * )
     */
    public function createmodule(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255|unique:modules,name',
                'color' => 'required|string|max:7',
            ], [
                'name.unique' => 'A module with this name already exists.',
            ]);

            // Custom hex color validation
            if (!preg_match('/^#([A-Fa-f0-9]{6}|[A-Fa-f0-9]{3})$/', $validatedData['color'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => ['color' => ['Color must be a valid hex color code (e.g., #FF0000).']]
                ], Response::HTTP_UNPROCESSABLE_ENTITY);
            }

            // Fixed: Use "Modules" (the imported model name) instead of "Module"
            $module = Modules::create($validatedData);

            return response()->json([
                'success' => true,
                'message' => 'Module created successfully',
                'data' => $module
            ], Response::HTTP_CREATED);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], Response::HTTP_UNPROCESSABLE_ENTITY);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while creating the module',
                'error' => $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * @OA\Get(
     *     path="/api/modules",
     *     tags={"Modules"},
     *     summary="Get all modules",
     *     @OA\Response(
     *         response=200,
     *         description="List of modules",
     *         @OA\JsonContent(
     *             type="array",
     *             @OA\Items(
     *                 @OA\Property(property="id", type="string", format="uuid"),
     *                 @OA\Property(property="name", type="string"),
     *                 @OA\Property(property="color", type="string")
     *             )
     *         )
     *     )
     * )
     */
    public function index()
    {
        $modules = Modules::all(['id', 'name', 'color']);
        return response()->json($modules);
    }
}
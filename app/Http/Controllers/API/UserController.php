<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class UserController extends Controller
{
    // GET /api/users - Obtiene todos los contactos SIN sus imágenes (Para lista rápida en Android)
    public function index()
    {
        // Regla del examen: GET /api/users no regresa la galería completa.
        $users = User::all();
        return response()->json($users, 200);
    }

    // POST /api/users - Registra un nuevo contacto (Puede recibir una o varias fotos)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            // Validamos si envían un arreglo de imágenes o una sola
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp'
        ]);

        // 🔐 Truco: Tomamos los datos y metemos un password cifrado para que la base de datos lo acepte
        $userData = $request->only('name', 'email', 'phone');
        $userData['password'] = bcrypt($request->input('password', 'password123'));

        $user = User::create($userData);

        // Si envían un arreglo de imágenes múltiples (ej. desde el celular)
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('images', 'public');
                $user->images()->create(['url' => $path]);
            }
        } 
        // Por si envían una sola imagen en el campo "image" (compatibilidad)
        elseif ($request->hasFile('image')) {
            $path = $request->file('image')->store('images', 'public');
            $user->images()->create(['url' => $path]);
        }

        // Retornamos al usuario recién creado ya con su galería
        return response()->json($user->load('images'), 201);
    }

    // GET /api/users/{id} - Obtiene el detalle de un contacto específico CON SU GALERÍA
    public function show($id)
    {
        // Regla del examen: GET /api/users/{id} regresa todas las imágenes.
        $user = User::with('images')->find($id);

        if (!$user) {
            return response()->json(['message' => 'Contacto no encontrado'], 404);
        }

        return response()->json($user, 200);
    }

    // PUT/PATCH /api/users/{id} - Actualiza un contacto existente
    public function update(Request $request, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(['message' => 'Contacto no encontrado'], 404);
        }

        $request->validate([
            'name' => 'sometimes|required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
        ]);

        $user->update($request->only('name', 'email', 'phone'));

        // Nota: Agregar o eliminar imágenes específicas se hará en otros endpoints 
        // según el requerimiento del profesor, aquí solo actualizamos los datos de texto.

        return response()->json($user->load('images'), 200);
    }

    // DELETE /api/users/{id} - Elimina un contacto y TODA su galería de fotos
    public function destroy($id)
    {
        $user = User::with('images')->find($id);

        if (!$user) {
            return response()->json(['message' => 'Contacto no encontrado'], 404);
        }

        // Borramos físicamente cada foto de este usuario de la carpeta public
        foreach ($user->images as $image) {
            Storage::disk('public')->delete($image->url);
        }

        // Borramos los registros de las fotos en la base de datos
        $user->images()->delete();

        // Borramos al usuario
        $user->delete();

        return response()->json(null, 204);
    }

    // POST /api/users/{id}/images - Agrega una foto extra a la galería de un contacto
    public function addImage(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'Contacto no encontrado'], 404);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpg,jpeg,png,webp'
        ]);

        $path = $request->file('image')->store('images', 'public');
        $image = $user->images()->create(['url' => $path]);

        return response()->json($image, 201);
    }

    // DELETE /api/images/{id} - Elimina una foto específica de la galería por su ID
    public function deleteImage($id)
    {
        $image = \App\Models\Image::find($id);
        if (!$image) {
            return response()->json(['message' => 'Imagen no encontrada'], 404);
        }

        // La borramos físicamente del almacenamiento público
        Storage::disk('public')->delete($image->url);
        
        // La borramos de la base de datos
        $image->delete();

        return response()->json(['message' => 'Imagen eliminada con éxito'], 200);
    }
}
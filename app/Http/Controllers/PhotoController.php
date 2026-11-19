<?php

namespace App\Http\Controllers;

use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PhotoController extends Controller
{
    /**
     * Muestra la galería de imágenes.
     */
    public function index()
    {
        try {
            $photos = Photo::orderByDesc('id')->get();

            return view('photos.index', compact('photos'));
        } catch (\Throwable $e) {
            return view('photos.index', ['photos' => collect()])
                ->with('error', 'Error al cargar las fotos: ' . $e->getMessage());
        }
    }

    /**
     * Almacena una nueva imagen en el disco public (carpeta photos).
     */
    public function store(Request $request)
    {
        try {
            $titleKey = $request->has('name') && !$request->has('title') ? 'name' : 'title';
            $fileKey = $request->hasFile('image') ? 'image' : ($request->hasFile('photo') ? 'photo' : 'file');

            $validated = $request->validate([
                $titleKey => 'required|string|max:255',
                $fileKey => 'required|file|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ], [
                "$titleKey.required" => 'El título de la foto es obligatorio.',
                "$fileKey.required" => 'Debes seleccionar una imagen para subir.',
                "$fileKey.image" => 'El archivo seleccionado debe ser una imagen válida.',
                "$fileKey.mimes" => 'Formatos permitidos: JPG, JPEG, PNG, WEBP, GIF.',
                "$fileKey.max" => 'El tamaño máximo de la imagen es de 5 MB.',
            ]);

            $title = $validated[$titleKey];
            $uploadedFile = $request->file($fileKey);

            // Almacenar en storage/app/public/photos
            $path = $uploadedFile->store('photos', 'public');

            Photo::create([
                'title' => $title,
                'path' => $path,
            ]);

            return redirect()->route('photos.index')->with('success', 'Imagen subida correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput()->with('error', 'Por favor, corrige los errores del formulario.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Error al subir la imagen: ' . $e->getMessage());
        }
    }

    /**
     * Reemplaza la imagen existente por otra y actualiza el título.
     * Limpia el archivo físico antiguo del disco.
     */
    public function update(Request $request, Photo $photo)
    {
        try {
            $titleKey = $request->has('name') && !$request->has('title') ? 'name' : 'title';
            $fileKey = $request->hasFile('image') ? 'image' : ($request->hasFile('photo') ? 'photo' : 'file');

            $validated = $request->validate([
                $titleKey => 'required|string|max:255',
                $fileKey => 'required|file|image|mimes:jpeg,png,jpg,webp,gif|max:5120',
            ], [
                "$titleKey.required" => 'El título de la foto es obligatorio.',
                "$fileKey.required" => 'Debes seleccionar una nueva imagen para reemplazar la actual.',
                "$fileKey.image" => 'El archivo seleccionado debe ser una imagen válida.',
                "$fileKey.mimes" => 'Formatos permitidos: JPG, JPEG, PNG, WEBP, GIF.',
                "$fileKey.max" => 'El tamaño máximo de la imagen es de 5 MB.',
            ]);

            $title = $validated[$titleKey];
            $uploadedFile = $request->file($fileKey);

            // Limpieza en el servidor: borrar archivo físico antiguo
            if ($photo->path && Storage::disk('public')->exists($photo->path)) {
                Storage::disk('public')->delete($photo->path);
            }

            // Guardar el nuevo archivo físico
            $newPath = $uploadedFile->store('photos', 'public');

            // Actualizar registro en BD
            $photo->update([
                'title' => $title,
                'path' => $newPath,
            ]);

            return redirect()->route('photos.index')->with('success', 'Imagen reemplazada correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput()->with('error', 'Por favor, corrige los errores del formulario.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Error al actualizar la imagen: ' . $e->getMessage());
        }
    }

    /**
     * Elimina el registro y su archivo físico antiguo del disco.
     */
    public function destroy(Photo $photo)
    {
        try {
            // Limpieza en el servidor: borrar archivo físico antiguo
            if ($photo->path && Storage::disk('public')->exists($photo->path)) {
                Storage::disk('public')->delete($photo->path);
            }

            $photo->delete();

            return redirect()->route('photos.index')->with('success', 'Imagen eliminada correctamente.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al eliminar la imagen: ' . $e->getMessage());
        }
    }
}

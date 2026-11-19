<?php

namespace App\Http\Controllers;

use App\Models\Doc;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DocController extends Controller
{
    /**
     * Muestra el listado de documentos PDF.
     */
    public function index()
    {
        try {
            $docs = Doc::orderByDesc('id')->get();

            return view('docs.index', compact('docs'));
        } catch (\Throwable $e) {
            return view('docs.index', ['docs' => collect()])
                ->with('error', 'Error al cargar los documentos: ' . $e->getMessage());
        }
    }

    /**
     * Almacena un nuevo documento PDF en el disco public (carpeta docs).
     */
    public function store(Request $request)
    {
        try {
            $titleKey = $request->has('name') && !$request->has('title') ? 'name' : 'title';
            $fileKey = $request->hasFile('document') ? 'document' : ($request->hasFile('doc') ? 'doc' : ($request->hasFile('pdf') ? 'pdf' : 'file'));

            $validated = $request->validate([
                $titleKey => 'required|string|max:255',
                $fileKey => 'required|file|mimes:pdf|max:10240',
            ], [
                "$titleKey.required" => 'El título del documento es obligatorio.',
                "$fileKey.required" => 'Debes seleccionar un archivo PDF para subir.',
                "$fileKey.mimes" => 'El formato permitido debe ser exclusivamente PDF.',
                "$fileKey.max" => 'El tamaño máximo del documento no puede superar los 10 MB.',
            ]);

            $title = $validated[$titleKey];
            $uploadedFile = $request->file($fileKey);

            // Almacenar en storage/app/public/docs
            $path = $uploadedFile->store('docs', 'public');

            Doc::create([
                'title' => $title,
                'path' => $path,
            ]);

            return redirect()->route('docs.index')->with('success', 'Documento subido correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput()->with('error', 'Por favor, corrige los errores del formulario.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Error al subir el documento: ' . $e->getMessage());
        }
    }

    /**
     * Reemplaza el documento PDF existente por otro y actualiza el título.
     * Limpia el archivo físico antiguo del disco.
     */
    public function update(Request $request, Doc $doc)
    {
        try {
            $titleKey = $request->has('name') && !$request->has('title') ? 'name' : 'title';
            $fileKey = $request->hasFile('document') ? 'document' : ($request->hasFile('doc') ? 'doc' : ($request->hasFile('pdf') ? 'pdf' : 'file'));

            $validated = $request->validate([
                $titleKey => 'required|string|max:255',
                $fileKey => 'required|file|mimes:pdf|max:10240',
            ], [
                "$titleKey.required" => 'El título del documento es obligatorio.',
                "$fileKey.required" => 'Debes seleccionar un nuevo archivo PDF para reemplazar el actual.',
                "$fileKey.mimes" => 'El formato permitido debe ser exclusivamente PDF.',
                "$fileKey.max" => 'El tamaño máximo del documento no puede superar los 10 MB.',
            ]);

            $title = $validated[$titleKey];
            $uploadedFile = $request->file($fileKey);

            // Limpieza en el servidor: borrar archivo físico antiguo
            if ($doc->path && Storage::disk('public')->exists($doc->path)) {
                Storage::disk('public')->delete($doc->path);
            }

            // Guardar el nuevo archivo físico
            $newPath = $uploadedFile->store('docs', 'public');

            // Actualizar registro en BD
            $doc->update([
                'title' => $title,
                'path' => $newPath,
            ]);

            return redirect()->route('docs.index')->with('success', 'Documento reemplazado correctamente.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput()->with('error', 'Por favor, corrige los errores del formulario.');
        } catch (\Throwable $e) {
            return back()->withInput()->with('error', 'Error al actualizar el documento: ' . $e->getMessage());
        }
    }

    /**
     * Elimina el registro y su archivo físico antiguo del disco.
     */
    public function destroy(Doc $doc)
    {
        try {
            // Limpieza en el servidor: borrar archivo físico antiguo
            if ($doc->path && Storage::disk('public')->exists($doc->path)) {
                Storage::disk('public')->delete($doc->path);
            }

            $doc->delete();

            return redirect()->route('docs.index')->with('success', 'Documento eliminado correctamente.');
        } catch (\Throwable $e) {
            return back()->with('error', 'Error al eliminar el documento: ' . $e->getMessage());
        }
    }
}

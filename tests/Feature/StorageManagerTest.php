<?php

namespace Tests\Feature;

use App\Models\Doc;
use App\Models\Photo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StorageManagerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    public function test_root_redirects_to_photos(): void
    {
        $response = $this->get('/');
        $response->assertRedirect('/photos');
    }

    public function test_photos_index_displays_successfully(): void
    {
        $photo = Photo::create([
            'title' => 'Foto de prueba',
            'path' => 'photos/test.jpg',
        ]);

        $response = $this->get('/photos');
        $response->assertStatus(200);
        $response->assertSee('Foto de prueba');
        $response->assertSee('Galería de Imágenes');
    }

    public function test_photo_store_validation_fails_without_required_fields(): void
    {
        $response = $this->post('/photos', []);
        $response->assertSessionHasErrors(['title', 'file']);
    }

    public function test_photo_store_validation_fails_for_non_image_files(): void
    {
        $pdfFile = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->post('/photos', [
            'title' => 'Intento de PDF como foto',
            'file' => $pdfFile,
        ]);

        $response->assertSessionHasErrors(['file']);
        $this->assertDatabaseCount('photos', 0);
    }

    public function test_photo_store_succeeds_and_saves_file_to_public_disk(): void
    {
        $imageFile = UploadedFile::fake()->image('foto1.jpg', 600, 400);

        $response = $this->post('/photos', [
            'title' => 'Mi primera foto',
            'file' => $imageFile,
        ]);

        $response->assertRedirect('/photos');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('photos', [
            'title' => 'Mi primera foto',
        ]);

        $photo = Photo::first();
        $this->assertNotNull($photo);
        $this->assertStringStartsWith('photos/', $photo->path);
        Storage::disk('public')->assertExists($photo->path);
    }

    public function test_photo_update_replaces_file_and_deletes_old_file_from_disk(): void
    {
        $initialImage = UploadedFile::fake()->image('antigua.jpg');
        $oldPath = $initialImage->store('photos', 'public');

        $photo = Photo::create([
            'title' => 'Título Inicial',
            'path' => $oldPath,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $newImage = UploadedFile::fake()->image('nueva.png');

        $response = $this->put('/photos/' . $photo->id, [
            'title' => 'Título Actualizado',
            'file' => $newImage,
        ]);

        $response->assertRedirect('/photos');
        $response->assertSessionHas('success');

        $photo->refresh();
        $this->assertEquals('Título Actualizado', $photo->title);
        $this->assertNotEquals($oldPath, $photo->path);

        // Limpieza: el archivo antiguo debe haber sido eliminado del disco
        Storage::disk('public')->assertMissing($oldPath);
        // El nuevo archivo debe existir
        Storage::disk('public')->assertExists($photo->path);
    }

    public function test_photo_destroy_deletes_record_and_physical_file_from_disk(): void
    {
        $image = UploadedFile::fake()->image('a_eliminar.jpg');
        $path = $image->store('photos', 'public');

        $photo = Photo::create([
            'title' => 'Foto para borrar',
            'path' => $path,
        ]);

        Storage::disk('public')->assertExists($path);

        $response = $this->delete('/photos/' . $photo->id);

        $response->assertRedirect('/photos');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('photos', [
            'id' => $photo->id,
        ]);

        // Limpieza: el archivo físico debe desaparecer
        Storage::disk('public')->assertMissing($path);
    }

    public function test_docs_index_displays_successfully(): void
    {
        $doc = Doc::create([
            'title' => 'Manual de Usuario',
            'path' => 'docs/manual.pdf',
        ]);

        $response = $this->get('/docs');
        $response->assertStatus(200);
        $response->assertSee('Manual de Usuario');
        $response->assertSee('Gestor de Documentos PDF');
    }

    public function test_doc_store_validation_fails_without_required_fields(): void
    {
        $response = $this->post('/docs', []);
        $response->assertSessionHasErrors(['title', 'file']);
    }

    public function test_doc_store_validation_fails_for_non_pdf_files(): void
    {
        $imageFile = UploadedFile::fake()->image('imagen.jpg');

        $response = $this->post('/docs', [
            'title' => 'Intento de imagen como PDF',
            'file' => $imageFile,
        ]);

        $response->assertSessionHasErrors(['file']);
        $this->assertDatabaseCount('docs', 0);
    }

    public function test_doc_store_succeeds_and_saves_pdf_to_public_disk(): void
    {
        $pdfFile = UploadedFile::fake()->create('documento.pdf', 500, 'application/pdf');

        $response = $this->post('/docs', [
            'title' => 'Contrato 2026',
            'file' => $pdfFile,
        ]);

        $response->assertRedirect('/docs');
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('docs', [
            'title' => 'Contrato 2026',
        ]);

        $doc = Doc::first();
        $this->assertNotNull($doc);
        $this->assertStringStartsWith('docs/', $doc->path);
        Storage::disk('public')->assertExists($doc->path);
    }

    public function test_doc_update_replaces_pdf_and_deletes_old_file_from_disk(): void
    {
        $initialPdf = UploadedFile::fake()->create('viejo.pdf', 300, 'application/pdf');
        $oldPath = $initialPdf->store('docs', 'public');

        $doc = Doc::create([
            'title' => 'Contrato Borrador',
            'path' => $oldPath,
        ]);

        Storage::disk('public')->assertExists($oldPath);

        $newPdf = UploadedFile::fake()->create('nuevo.pdf', 400, 'application/pdf');

        $response = $this->put('/docs/' . $doc->id, [
            'title' => 'Contrato Final',
            'file' => $newPdf,
        ]);

        $response->assertRedirect('/docs');
        $response->assertSessionHas('success');

        $doc->refresh();
        $this->assertEquals('Contrato Final', $doc->title);
        $this->assertNotEquals($oldPath, $doc->path);

        // Limpieza: el archivo físico antiguo debe borrarse
        Storage::disk('public')->assertMissing($oldPath);
        // El nuevo debe existir
        Storage::disk('public')->assertExists($doc->path);
    }

    public function test_doc_destroy_deletes_record_and_physical_file_from_disk(): void
    {
        $pdf = UploadedFile::fake()->create('para_borrar.pdf', 200, 'application/pdf');
        $path = $pdf->store('docs', 'public');

        $doc = Doc::create([
            'title' => 'Doc a borrar',
            'path' => $path,
        ]);

        Storage::disk('public')->assertExists($path);

        $response = $this->delete('/docs/' . $doc->id);

        $response->assertRedirect('/docs');
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('docs', [
            'id' => $doc->id,
        ]);

        // Limpieza física
        Storage::disk('public')->assertMissing($path);
    }

    public function test_doc_view_contains_new_tab_target(): void
    {
        $doc = Doc::create([
            'title' => 'Documento con Enlace Externo',
            'path' => 'docs/externo.pdf',
        ]);

        $response = $this->get('/docs');
        $response->assertStatus(200);
        $response->assertSee('target="_blank"', false);
    }
}

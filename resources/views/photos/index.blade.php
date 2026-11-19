@extends('layouts.app')

@section('title', 'Galería de Fotos')

@section('content')
<div class="row">
    <!-- Encabezado de la Sección -->
    <div class="col-12 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 border-bottom">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-images text-primary"></i> Galería de Imágenes
                </h1>
                <p class="text-muted mb-0 small">
                    Sube fotos con un título, visualízalas, reemplázalas por otras nuevas o elimínalas con limpieza automática del disco.
                </p>
            </div>
            <div>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle fs-6 px-3 py-2 rounded-pill">
                    Total: {{ $photos->count() }} {{ Str::plural('foto', $photos->count()) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Tarjeta del Formulario de Subida -->
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 fw-semibold text-primary d-flex align-items-center gap-2">
                    <i class="bi bi-cloud-arrow-up-fill"></i> Subir Nueva Foto
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('photos.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <!-- Título -->
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold">
                                Título de la Imagen <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Ej: Vacaciones en la playa"
                                   required>
                        </div>

                        <!-- Archivo de Imagen -->
                        <div class="col-md-6">
                            <label for="file" class="form-label fw-semibold">
                                Archivo de Imagen <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   class="form-control"
                                   id="file"
                                   name="file"
                                   accept="image/jpeg,image/png,image/jpg,image/webp,image/gif"
                                   required>
                            <div class="form-text">Formatos permitidos: JPG, PNG, WEBP, GIF. Tamaño máximo: 5 MB.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-primary px-4 d-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-upload"></i> Subir a la Galería
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Cuadrícula de Fotos Almacenadas -->
    <div class="col-12">
        <h4 class="h5 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-grid-3x3-gap text-secondary"></i> Fotos Almacenadas
        </h4>

        @if ($photos->isEmpty())
            <div class="card shadow-sm border-0 text-center py-5">
                <div class="card-body">
                    <i class="bi bi-image text-muted" style="font-size: 3.5rem;"></i>
                    <h5 class="mt-3 text-secondary">Aún no hay fotos subidas</h5>
                    <p class="text-muted small max-w-sm mx-auto">
                        Usa el formulario superior para subir tu primera foto a la galería.
                    </p>
                </div>
            </div>
        @else
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                @foreach ($photos as $photo)
                    <div class="col">
                        <div class="card h-100 shadow-sm border-0 overflow-hidden">
                            <!-- Visualización de la imagen en la propia página -->
                            <div class="position-relative bg-light">
                                <img src="{{ asset('storage/' . $photo->path) }}"
                                     class="card-img-top"
                                     style="height: 200px; object-fit: cover;"
                                     alt="{{ $photo->title }}"
                                     loading="lazy">
                                <a href="{{ asset('storage/' . $photo->path) }}"
                                   target="_blank"
                                   class="btn btn-sm btn-dark position-absolute top-0 end-0 m-2 bg-opacity-75"
                                   title="Abrir imagen a pantalla completa">
                                    <i class="bi bi-arrows-fullscreen"></i>
                                </a>
                            </div>

                            <div class="card-body d-flex flex-column justify-content-between p-3">
                                <div>
                                    <h6 class="card-title fw-bold text-dark text-truncate mb-1" title="{{ $photo->title }}">
                                        {{ $photo->title }}
                                    </h6>
                                    <p class="card-text text-muted small mb-0">
                                        <i class="bi bi-clock me-1"></i>
                                        {{ $photo->created_at ? $photo->created_at->format('d/m/Y H:i') : 'Reciente' }}
                                    </p>
                                </div>

                                <div class="mt-3 pt-3 border-top">
                                    <div class="d-grid gap-2">
                                        <!-- Botón Desplegable para Reemplazar -->
                                        <button class="btn btn-outline-primary btn-sm d-flex align-items-center justify-content-center gap-1"
                                                type="button"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#collapseReplace{{ $photo->id }}"
                                                aria-expanded="false"
                                                aria-controls="collapseReplace{{ $photo->id }}">
                                            <i class="bi bi-arrow-repeat"></i> Reemplazar
                                        </button>

                                        <!-- Formulario de Reemplazo (PUT) dentro del Collapse de Bootstrap -->
                                        <div class="collapse" id="collapseReplace{{ $photo->id }}">
                                            <div class="card card-body bg-light p-3 border mt-2">
                                                <form action="{{ route('photos.update', $photo->id) }}"
                                                      method="POST"
                                                      enctype="multipart/form-data">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="mb-2 text-start">
                                                        <label class="form-label small fw-semibold mb-1">Título</label>
                                                        <input type="text"
                                                               class="form-control form-control-sm"
                                                               name="title"
                                                               value="{{ $photo->title }}"
                                                               required>
                                                    </div>

                                                    <div class="mb-2 text-start">
                                                        <label class="form-label small fw-semibold mb-1">Nueva Imagen</label>
                                                        <input type="file"
                                                               class="form-control form-control-sm"
                                                               name="file"
                                                               accept="image/*"
                                                               required>
                                                    </div>

                                                    <button type="submit" class="btn btn-primary btn-sm w-100 shadow-sm">
                                                        Guardar y Reemplazar
                                                    </button>
                                                </form>
                                            </div>
                                        </div>

                                        <!-- Formulario de Eliminación (DELETE) -->
                                        <form action="{{ route('photos.destroy', $photo->id) }}"
                                              method="POST"
                                              onsubmit="return confirm('¿Seguro que deseas eliminar esta foto permanentemente? Se borrará tanto de la base de datos como del disco.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm w-100 d-flex align-items-center justify-content-center gap-1">
                                                <i class="bi bi-trash"></i> Eliminar
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection

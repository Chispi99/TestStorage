@extends('layouts.app')

@section('title', 'Gestor de Documentos PDF')

@section('content')
<div class="row">
    <!-- Encabezado de la Sección -->
    <div class="col-12 mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 pb-3 border-bottom">
            <div>
                <h1 class="h3 fw-bold text-dark mb-1 d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-pdf text-danger"></i> Gestor de Documentos PDF
                </h1>
                <p class="text-muted mb-0 small">
                    Sube archivos en formato PDF con un título, visualízalos en una nueva pestaña del navegador, reemplázalos o elimínalos.
                </p>
            </div>
            <div>
                <span class="badge bg-danger-subtle text-danger border border-danger-subtle fs-6 px-3 py-2 rounded-pill">
                    Total: {{ $docs->count() }} {{ Str::plural('documento', $docs->count()) }}
                </span>
            </div>
        </div>
    </div>

    <!-- Tarjeta del Formulario de Subida -->
    <div class="col-12 mb-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom">
                <h5 class="card-title mb-0 fw-semibold text-danger d-flex align-items-center gap-2">
                    <i class="bi bi-file-earmark-arrow-up-fill"></i> Subir Nuevo Documento PDF
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('docs.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row g-3">
                        <!-- Título -->
                        <div class="col-md-6">
                            <label for="title" class="form-label fw-semibold">
                                Título del Documento <span class="text-danger">*</span>
                            </label>
                            <input type="text"
                                   class="form-control"
                                   id="title"
                                   name="title"
                                   value="{{ old('title') }}"
                                   placeholder="Ej: Contrato de Arrendamiento 2026"
                                   required>
                        </div>

                        <!-- Archivo PDF -->
                        <div class="col-md-6">
                            <label for="file" class="form-label fw-semibold">
                                Archivo PDF <span class="text-danger">*</span>
                            </label>
                            <input type="file"
                                   class="form-control"
                                   id="file"
                                   name="file"
                                   accept=".pdf,application/pdf"
                                   required>
                            <div class="form-text">Formato permitido: exclusivamente PDF. Tamaño máximo: 10 MB.</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end mt-3">
                        <button type="submit" class="btn btn-danger px-4 d-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-upload"></i> Subir Documento
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Listado de Documentos Almacenados -->
    <div class="col-12">
        <h4 class="h5 fw-bold text-dark mb-3 d-flex align-items-center gap-2">
            <i class="bi bi-collection text-secondary"></i> Documentos Almacenados
        </h4>

        @if ($docs->isEmpty())
            <div class="card shadow-sm border-0 text-center py-5">
                <div class="card-body">
                    <i class="bi bi-folder2-open text-muted" style="font-size: 3.5rem;"></i>
                    <h5 class="mt-3 text-secondary">No hay documentos registrados</h5>
                    <p class="text-muted small max-w-sm mx-auto">
                        Sube tu primer archivo PDF usando el formulario superior para verlo aquí listado.
                    </p>
                </div>
            </div>
        @else
            <div class="card shadow-sm border-0 overflow-hidden">
                <ul class="list-group list-group-flush">
                    @foreach ($docs as $doc)
                        <li class="list-group-item p-3 hover-bg-light">
                            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                                <!-- Icono y Título (al pulsar se abre en pestaña nueva) -->
                                <div class="d-flex align-items-start gap-3 min-w-0">
                                    <div class="p-2 bg-danger-subtle text-danger rounded-3 flex-shrink-0">
                                        <i class="bi bi-file-earmark-pdf-fill fs-3"></i>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <!-- Al pulsar sobre un documento, este se abre en una pestaña nueva -->
                                            <a href="{{ asset('storage/' . $doc->path) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               title="Abrir y visualizar este PDF en una pestaña nueva del navegador"
                                               class="fw-bold text-dark text-decoration-none fs-6 d-flex align-items-center gap-1.5 link-danger">
                                                <span>{{ $doc->title }}</span>
                                                <i class="bi bi-box-arrow-up-right small text-muted"></i>
                                            </a>
                                            <span class="badge bg-danger text-white text-uppercase" style="font-size: 0.65rem;">
                                                PDF
                                            </span>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            <i class="bi bi-clock me-1"></i>{{ $doc->created_at ? $doc->created_at->format('d/m/Y H:i') : 'Reciente' }}
                                            <span class="mx-1">&middot;</span>
                                            <code class="text-secondary">{{ basename($doc->path) }}</code>
                                        </div>
                                    </div>
                                </div>

                                <!-- Botones de Acción: Ver, Reemplazar y Eliminar -->
                                <div class="d-flex align-items-center gap-2 flex-shrink-0 flex-wrap">
                                    <!-- Botón Abrir PDF en pestaña nueva -->
                                    <a href="{{ asset('storage/' . $doc->path) }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1">
                                        <i class="bi bi-eye"></i> Abrir PDF
                                    </a>

                                    <!-- Botón Reemplazar con Collapse de Bootstrap -->
                                    <button class="btn btn-sm btn-outline-warning d-flex align-items-center gap-1"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#collapseDocReplace{{ $doc->id }}"
                                            aria-expanded="false"
                                            aria-controls="collapseDocReplace{{ $doc->id }}">
                                        <i class="bi bi-arrow-repeat"></i> Reemplazar
                                    </button>

                                    <!-- Formulario Eliminar (DELETE) -->
                                    <form action="{{ route('docs.destroy', $doc->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('¿Seguro que deseas eliminar este documento permanentemente? Se borrará tanto de la base de datos como del disco.');"
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                                            <i class="bi bi-trash"></i> Eliminar
                                        </button>
                                    </form>
                                </div>
                            </div>

                            <!-- Formulario de Reemplazo (PUT) dentro del Collapse -->
                            <div class="collapse mt-3" id="collapseDocReplace{{ $doc->id }}">
                                <div class="card card-body bg-light border p-3">
                                    <h6 class="fw-bold text-dark mb-2 small">Reemplazar Archivo PDF</h6>
                                    <form action="{{ route('docs.update', $doc->id) }}"
                                          method="POST"
                                          enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')

                                        <div class="row g-2 align-items-end">
                                            <div class="col-md-5">
                                                <label class="form-label small fw-semibold mb-1">Título</label>
                                                <input type="text"
                                                       class="form-control form-control-sm"
                                                       name="title"
                                                       value="{{ $doc->title }}"
                                                       required>
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label small fw-semibold mb-1">Nuevo PDF</label>
                                                <input type="file"
                                                       class="form-control form-control-sm"
                                                       name="file"
                                                       accept=".pdf,application/pdf"
                                                       required>
                                            </div>
                                            <div class="col-md-2">
                                                <button type="submit" class="btn btn-danger btn-sm w-100 shadow-sm">
                                                    Reemplazar
                                                </button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
</div>
@endsection

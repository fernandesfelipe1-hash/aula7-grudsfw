@extends('layouts.app')

@section('title', 'Documentos')

@section('content')
<div class="content-wrapper">
    <!-- Cabeçalho -->
    <section class="content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap">
                <div>
                    <h1 class="m-0 text-dark font-weight-bold">Documentos cadastrados</h1>
                    <small class="text-muted">Gerencie os documentos.</small>
                </div>
                <div class="mt-2 mt-md-0">
                    <a href="{{ route('documentos.create') }}" class="btn btn-primary shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Novo documento
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Conteúdo -->
    <section class="content">
        <div class="container-fluid">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                    <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="card card-outline card-primary shadow-sm border-0">
                <!-- <div class="card-header bg-white border-bottom">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h3 class="card-title font-weight-bold mb-0">
                                <i class="fas fa-tags mr-1 text-primary"></i>
                                Lista de Documentos
                            </h3>
                        </div>
                        <div class="col-md-4 mt-3 mt-md-0">
                            <form method="GET" action="{{ route('documentos.index') }}">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control"
                                           placeholder="Buscar por nome..."
                                           value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-secondary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                        <a href="{{ route('documentos.index') }}" class="btn btn-outline-danger">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div> -->

                <div class="card-body p-0">
                    @if(count($documentos))
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th style="width: 80px;">#</th>
                                        <th>Título</th>
                                        <th>Descrição</th>
                                        <th>Categoria</th>
                                        <th>Enviada em</th>
                                        <th class="text-center" style="width: 220px;">Arquivo PDF</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($documentos as $documento)
                                        <tr>
                                            <td class="font-weight-bold text-muted">{{ $documento->id }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary rounded-circle d-flex justify-content-center align-items-center text-white mr-3"
                                                         style="width: 40px; height: 40px;">
                                                        <i class="fas fa-tag"></i>
                                                    </div>
                                                    <div>
                                                        <div class="font-weight-bold text-dark">{{ $documento->title }}</div>
                                                        @if(!empty($documento->description))
                                                            <small class="text-muted">
                                                                {{ \Illuminate\Support\Str::limit($documento->description, 60) }}
                                                            </small>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border px-3 py-2">
                                                    {{ $documento->category ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border px-3 py-2">
                                                    {{ $documento->date ?? '-' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-light border px-3 py-2">
                                                </span>
                                            </td>
                                            
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <div class="mb-3">
                                <i class="fas fa-folder-open text-muted" style="font-size: 3rem;"></i>
                            </div>
                            <h5 class="font-weight-bold text-dark">Nenhum documento encontrado</h5>
                            <p class="text-muted mb-4">
                                Ainda não há documentos cadastrados ou nenhum corresponde à busca realizada.
                            </p>
                            <a href="{{ route('documentos.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus-circle mr-1"></i> Cadastrar primeiro documento
                            </a>
                        </div>
                    @endif
                </div>


            </div>
        </div>
    </section>
</div>
@endsection
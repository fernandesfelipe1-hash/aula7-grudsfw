<div class="row">
    <div class="col-md-8">
        <div class="form-group">
            <label for="title" class="font-weight-semibold">Título do documento 
            <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-tag text-primary"></i>
                    </span>
                </div>
                <input type="text"
                       name="title"
                       id="title"
                       class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $documento->title ?? '') }}"
                       placeholder="Informe o título do documento">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="description" class="font-weight-semibold">Descrição 
            <span class="text-danger"></span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-tag text-primary"></i>
                    </span>
                </div>
                <textarea type="text"
                       name="description"
                       id="description"
                       class="form-control @error('description') is-invalid @enderror"
                       value="{{ old('description', $documento->description ?? '') }}"
                       placeholder="Informe a descrição do documento">
                </textarea>
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="category" class="font-weight-semibold">Categoria 
            <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-tag text-primary"></i>
                    </span>
                </div>
                <input type="text"
                       name="category"
                       id="category"
                       class="form-control @error('category') is-invalid @enderror"
                       value="{{ old('category', $documento->category ?? '') }}"
                       placeholder="Informe a categoria do documento">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="date" class="font-weight-semibold">Data de envio 
            <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-tag text-primary"></i>
                    </span>
                </div>
                <input type="date"
                       name="date"
                       id="date"
                       class="form-control @error('date') is-invalid @enderror"
                       value="{{ old('date', $documento->date ?? '') }}"
                       placeholder="Informe a data de envio do documento">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="file" class="font-weight-semibold">Documento PDF
            <span class="text-danger">*</span></label>
            <div class="input-group">
                <div class="input-group-prepend">
                    <span class="input-group-text bg-light">
                        <i class="fas fa-tag text-primary"></i>
                    </span>
                </div>
                <input type="file"
                    name="file"
                    id="file"
                    accept=".pdf"
                    class="form-control @error('file') is-invalid @enderror"
                    value="{{ old('file', $documento->file ?? '') }}"
                    placeholder="envie o arquivo">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <!-- add input de imagem  -->

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const nomeInput = document.getElementById('nome');
        const slugInput = document.getElementById('slug');

        function gerarSlug(texto) {
            return texto
                .toString()
                .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, '-')
                .replace(/[^\w\-]+/g, '')
                .replace(/\-\-+/g, '-');
        }

        if (nomeInput && slugInput) {
            nomeInput.addEventListener('keyup', function () {
                if (!slugInput.dataset.edited) {
                    slugInput.value = gerarSlug(nomeInput.value);
                }
            });

            slugInput.addEventListener('input', function () {
                slugInput.dataset.edited = 'true';
            });
        }
    });
</script>
@endpush
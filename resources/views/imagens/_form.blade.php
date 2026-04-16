<div class="row">,
    
<div class="col-md-8">
        <div class="form-group">
            <label for="title" class="font-weight-semibold">Título da imagem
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
                       value="{{ old('title', $imagem->title ?? '') }}"
                       placeholder="Informe o título da imagem">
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
                       value="{{ old('description', $imagem->description ?? '') }}"
                       placeholder="Informe a descrição da imagem">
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
                       value="{{ old('category', $imagem->category ?? '') }}"
                       placeholder="Informe a categoria do imagem">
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
                       value="{{ old('date', $imagem->date ?? '') }}"
                       placeholder="Informe a data de envio da imagem">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-8">
        <div class="form-group">
            <label for="file" class="font-weight-semibold">Imagem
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
                    accept="image/png, image/jpeg"
                    class="form-control @error('file') is-invalid @enderror"
                    value="{{ old('file', $documento->file ?? '') }}"
                    placeholder="envie o arquivo">
            </div>
            @error('title')
                <div class="invalid-feedback d-block">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>
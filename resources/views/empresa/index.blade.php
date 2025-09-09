@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Gestión de QR y telefono</h3>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('empresa.update') }}" method="POST" enctype="multipart/form-data" class="mb-3">
        @csrf

        <div class="mb-3">
            <label class="form-label">Imagen Actual</label><br>
            @if($empresa && $empresa->qr)
                <img src="{{ asset('storage/' . $empresa->qr) }}" 
                     alt="Logo Empresa" 
                     class="img-thumbnail mb-2" 
                     width="200">
            @else
                <p>No hay imagen cargada</p>
            @endif
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Subir nueva imagen</label>
            <input type="file" name="qr" id="logo" class="form-control" accept="image/*" onchange="previewImage(event)">
        </div>

        <div class="mb-3">
            <label class="form-label">Vista previa:</label><br>
            <img id="preview" class="img-thumbnail" style="max-width:200px; display:none;">
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Número de celular de referencia: </label>
            <input type="text" 
                name="telefono" 
                id="telefono" 
                class="form-control" 
                placeholder="Ingresa un número de celular" 
                value="{{ $empresa?->telefono }}" 
                maxlength="10" 
                pattern="[0-9]{7,10}" 
                oninput="this.value = this.value.replace(/[^0-9]/g, '')">
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>

    @if($empresa && $empresa->qr)
        <form action="{{ route('empresa.destroy') }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Eliminar Imagen</button>
        </form>
    @endif
</div>

<script>
    function previewImage(event) {
        const preview = document.getElementById('preview');
        const file = event.target.files[0];

        if(file){
            preview.src = URL.createObjectURL(file);
            preview.style.display = "block";
        } else {
            preview.style.display = "none";
        }
    }
</script>
@endsection

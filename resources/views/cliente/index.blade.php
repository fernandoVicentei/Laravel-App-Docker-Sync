@extends('layouts.app')

@section('title', 'Gestión de Clientes')

@section('content')
<div class="container-fluid">
    <!-- Contenedor para alertas -->
    <div id="alert-container"></div>

    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-users"></i> Listado de Clientes
                        </h5>
                       {{--  <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createClienteModal">
                            <i class="fas fa-plus-circle"></i> Nuevo Cliente
                        </button> --}}
                    </div>
                </div>
                <div class="card-body">
                    <!-- Barra de búsqueda -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form action="{{ route('clientes.index') }}" method="GET" id="searchForm">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" placeholder="Buscar cliente..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary" type="submit">
                                            <i class="fas fa-search"></i> Buscar
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>                       
                    </div>

                    <!-- Tabla de clientes -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Código</th>
                                    <th>Nombre</th>
                                    <th>Apellido</th>
                                    <th>Fecha Registro</th>
                                    <th>Cuotas</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clientes as $cliente)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $cliente->codigoIdentificador }}
                                    </td>
                                    <td>{{ $cliente->nombre }}</td>
                                    <td>{{ $cliente->apellido }}</td>                                    
                                    <td>{{ $cliente->created_at->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-warning text-light" >Pendientes: {{$cliente->cuotas->where('estado', 'pendiente')->count()}}</span><br>
                                        <span class="badge bg-success text-light" >Pagadas: {{$cliente->cuotas->where('estado', 'pagado')->count()}}</span><br>
                                        <strong>Total: {{ $cliente->cuotas->count() }}</strong>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <!-- Botón Editar -->
                                            <button type="button" class="btn btn-sm btn-primary edit-btn" 
                                                    data-id="{{ $cliente->id }}" title="Editar">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            
                                            <!-- Botón Eliminar -->
                                            <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                                    data-id="{{ $cliente->id }}" 
                                                    data-nombre="{{ $cliente->nombre }}"
                                                    data-apellido="{{ $cliente->apellido }}"
                                                    title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        @if(request()->has('search'))
                                            <div class="alert alert-warning mb-0">
                                                <i class="fas fa-search mr-2"></i>
                                                No se encontraron clientes que coincidan con "{{ request('search') }}"
                                            </div>
                                        @else
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                No hay clientes registrados aún.
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    @if($clientes->hasPages())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted">
                            Mostrando {{ $clientes->firstItem() }} - {{ $clientes->lastItem() }} de {{ $clientes->total() }} clientes
                        </div>
                        <div>
                            {{ $clientes->appends(request()->query())->links() }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Cliente -->
<div class="modal fade" id="editClienteModal" tabindex="-1" aria-labelledby="editClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editClienteModalLabel">Editar Cliente</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="editClienteContainer">
                    <input type="hidden" id="edit_id">
                    <div class="form-group">
                        <label for="edit_nombre">Nombre *</label>
                        <input type="text" class="form-control" id="edit_nombre" required>
                        <div class="invalid-feedback">El nombre es obligatorio</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_apellido">Apellido *</label>
                        <input type="text" class="form-control" id="edit_apellido" required>
                        <div class="invalid-feedback">El apellido es obligatorio</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_codigoIdentificador">Código Identificador *</label>
                        <input type="text" class="form-control" id="edit_codigoIdentificador" required>
                        <div class="invalid-feedback">El código es obligatorio</div>
                    </div>                   
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnActualizarCliente">Actualizar Cliente</button>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Eliminar Cliente -->
<div class="modal fade" id="deleteClienteModal" tabindex="-1" aria-labelledby="deleteClienteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteClienteModalLabel">Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>¿Estás seguro de que deseas eliminar al cliente <strong id="deleteClienteName"></strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnEliminarCliente">Eliminar</button>
            </div>
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    .table th, .table td {
        vertical-align: middle;
    }
    .btn-group .btn {
        margin-right: 5px;
        border-radius: 4px;
    }
    .btn-group .btn:last-child {
        margin-right: 0;
    }
    .badge {
        font-size: 0.85em;
    }
</style>
@endpush

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
// Variables globales
let clienteActualId = null;
let currentPage = 1;
let currentSearch = '';

// Función para mostrar alertas
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const alert = `
        <div class="alert ${alertClass} alert-dismissible fade show mb-3" role="alert">
            <i class="fas ${icon} me-2"></i> ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    `;
    
    $('#alert-container').html(alert);
    
    setTimeout(() => {
        $('#alert-container .alert').alert('close');
    }, 4000);
}

function renderizarTabla(clientes, pagination, searchTerm) {
    const tbody = document.querySelector('tbody');
    
    if (clientes.length === 0) {
        // No hay clientes
        if (searchTerm) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="alert alert-warning mb-0">
                            <i class="fas fa-search mr-2"></i>
                            No se encontraron clientes que coincidan con "${searchTerm}"
                        </div>
                    </td>
                </tr>
            `;
        } else {
            tbody.innerHTML = `
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            No hay clientes registrados aún.
                        </div>
                    </td>
                </tr>
            `;
        }
        
        // Limpiar paginación
        document.querySelector('.d-flex.justify-content-between').innerHTML = '';
        return;
    }
    
    // Renderizar las filas de clientes
    let html = '';
    clientes.forEach((cliente, index) => {
        const numeroFila =  index + 1;
        html += `
            <tr>
                <td>${numeroFila}</td>
                <td>${cliente.codigoIdentificador}</td>
                <td>${cliente.nombre}</td>
                <td>${cliente.apellido}</td>
                <td>${new Date(cliente.created_at).toLocaleDateString('es-ES')}</td>
                <td class="text-center">
                    <div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-primary edit-btn" 
                                data-id="${cliente.id}" title="Editar">
                            <i class="fas fa-edit"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                data-id="${cliente.id}" 
                                data-nombre="${cliente.nombre}"
                                data-apellido="${cliente.apellido}"
                                title="Eliminar">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    tbody.innerHTML = html;
}

// Función para cargar clientes via AJAX
function loadClientes(page = 1, search = '') {
    currentPage = page;
    currentSearch = search;
    
    $.ajax({
        url: "{{ route('clientes.index') }}",
        type: 'GET',
        data: { 
            search: search,
            page: page,
            ajax: true
        },
        beforeSend: function() {
            // Mostrar loader opcional
            //$('#loading-spinner').show();
        },
        success: function(response) {
            // Actualizar la tabla
            renderizarTabla(response.clientes, response.pagination, response.search);
            initEventListeners();
        },
        error: function(xhr) {
            console.error('Error al cargar clientes:', xhr);
            showAlert('error', 'Error al cargar los clientes');
        },
        complete: function() {
            //$('#loading-spinner').hide();
        }
    });
}

// Función para validar formulario de edición
function validarEdicion() {
    let isValid = true;
    
    // Remover validaciones previas
    $('#editClienteContainer input').removeClass('is-invalid');
    
    // Validar campos requeridos
    const campos = ['#edit_nombre', '#edit_apellido', '#edit_codigoIdentificador'];
    
    campos.forEach(campo => {
        if (!$(campo).val().trim()) {
            $(campo).addClass('is-invalid');
            isValid = false;
        }
    });
    
    return isValid;
}

// Editar cliente - Abrir modal
function abrirModalEditar(clienteId) {
    clienteActualId = clienteId;
    
    $.ajax({
        url: `/clientes/${clienteId}/edit`,
        type: 'GET',
        success: function(response) {
            $('#edit_id').val(response.id);
            $('#edit_nombre').val(response.nombre);
            $('#edit_apellido').val(response.apellido);
            $('#edit_codigoIdentificador').val(response.codigoIdentificador);
            
            // Mostrar modal
            const modal = new bootstrap.Modal(document.getElementById('editClienteModal'));
            modal.show();
        },
        error: function(xhr) {
            showAlert('error', 'Error al cargar los datos del cliente');
        }
    });
}

// Editar cliente - Guardar cambios
function guardarCliente() {
    if (!validarEdicion()) {
        showAlert('error', 'Por favor complete todos los campos obligatorios');
        return;
    }
    
    const datos = {
        _token: '{{ csrf_token() }}',
        _method: 'PUT',
        nombre: $('#edit_nombre').val(),
        apellido: $('#edit_apellido').val(),
        codigoIdentificador: $('#edit_codigoIdentificador').val()
    };
    
    $.ajax({
        url: `/clientes/${clienteActualId}`,
        type: 'POST',
        data: datos,
        success: function(response) {
            if (response.success) {
                // Cerrar modal
                $('#editClienteModal').modal('hide');
                
                // Mostrar mensaje de éxito
                showAlert('success', response.message);
                
                // Recargar la tabla
                loadClientes(currentPage, currentSearch);
            }
        },
        error: function(xhr) {
            if (xhr.responseJSON && xhr.responseJSON.errors) {
                const errors = xhr.responseJSON.errors;
                for (const field in errors) {
                    $(`#edit_${field}`).addClass('is-invalid');
                    $(`#edit_${field}`).siblings('.invalid-feedback').text(errors[field][0]);
                }
            } else {
                showAlert('error', xhr.responseJSON?.message || 'Error al actualizar el cliente');
            }
        }
    });
}

// Eliminar cliente - Abrir modal
function abrirModalEliminar(clienteId, nombre, apellido) {
    clienteActualId = clienteId;
    $('#deleteClienteName').text(`${nombre} ${apellido}`);
    
    const modal = new bootstrap.Modal(document.getElementById('deleteClienteModal'));
    modal.show();
}

// Eliminar cliente - Confirmar eliminación
function eliminarCliente() {
    $.ajax({
        url: `/clientes/${clienteActualId}`,
        type: 'POST',
        data: {
            _token: '{{ csrf_token() }}',
            _method: 'DELETE'
        },
        success: function(response) {
            if (response.success) {
                // Cerrar modal
                $('#deleteClienteModal').modal('hide');
                
                // Mostrar mensaje de éxito
                showAlert('success', response.message);
                
                // Recargar la tabla
                loadClientes(currentPage, currentSearch);
            }
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error al eliminar el cliente');
        }
    });
}

// Inicializar event listeners
function initEventListeners() {
    // Botones de editar
    $(document).off('click', '.edit-btn').on('click', '.edit-btn', function() {
        const clienteId = $(this).data('id');
        abrirModalEditar(clienteId);
    });
    
    // Botones de eliminar
    $(document).off('click', '.delete-btn').on('click', '.delete-btn', function() {
        const clienteId = $(this).data('id');
        const nombre = $(this).data('nombre');
        const apellido = $(this).data('apellido');
        abrirModalEliminar(clienteId, nombre, apellido);
    });
    
    // Botón de actualizar cliente
    $('#btnActualizarCliente').off('click').on('click', guardarCliente);
    
    // Botón de eliminar cliente
    $('#btnEliminarCliente').off('click').on('click', eliminarCliente);
    
    // Búsqueda con AJAX
    $('#searchForm').off('submit').on('submit', function(e) {
        e.preventDefault();
        const searchTerm = $('input[name="search"]').val();
        loadClientes(1, searchTerm);
    });
    
    // Paginación con AJAX (usando event delegation)
    $(document).off('click', '.pagination a').on('click', '.pagination a', function(e) {
        e.preventDefault();
        const url = new URL(this.href);
        const page = url.searchParams.get('page');
        loadClientes(page, currentSearch);
    });
}

// Limpiar modales al cerrar
function initModalEvents() {
    $('.modal').on('hidden.bs.modal', function() {
        $('#editClienteContainer input').val('').removeClass('is-invalid');
        clienteActualId = null;
    });
}

// Inicializar cuando el documento esté listo
$(document).ready(function() {
    // Agregar spinner de carga (opcional)
    $('.card-body').prepend('<div id="loading-spinner" class="text-center mb-3" style="display: none;"><i class="fas fa-spinner fa-spin fa-2x"></i></div>');
    
    // Inicializar eventos
    initEventListeners();
    initModalEvents();
    
    // Cargar datos iniciales
    currentSearch = $('input[name="search"]').val();
});
</script>
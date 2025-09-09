@extends('layouts.app')

@section('title', 'Gestión de Cuotas')

@section('content')
<style>
    /* Estilos para las tabs */
    .nav-tabs .nav-link {
        border: none;
        border-bottom: 3px solid transparent;
        color: #6c757d;
        font-weight: 500;
        padding: 0.75rem 1.25rem;
    }

    .nav-tabs .nav-link.active {
        border-bottom-color: #0d6efd;
        color: #0d6efd;
        background-color: transparent;
    }

    .nav-tabs .nav-link:hover {
        border-bottom-color: #dee2e6;
        color: #495057;
    }

    /* Estilos para validación */
    .was-validated .form-control:invalid,
    .form-control.is-invalid {
        border-color: #dc3545;
        padding-right: calc(1.5em + 0.75rem);
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath d='m5.8 3.6.4.4.4-.4'/%3e%3cpath d='M6 7v2'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .invalid-feedback {
        display: none;
        width: 100%;
        margin-top: 0.25rem;
        font-size: 0.875em;
        color: #dc3545;
    }

    .was-validated .form-control:invalid ~ .invalid-feedback,
    .form-control.is-invalid ~ .invalid-feedback {
        display: block;
    }

    /* Espaciado para los formularios en tabs */
    .tab-content {
        padding: 20px 0;
    }

    .tab-pane {
        padding: 0 15px;
    }

    .modal-body {
        padding: 0;
    }

    /* Estilos para el indicador de carga */
    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
    }

    /* Mejoras para las alertas */
    .alert {
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        border: none;
        border-radius: 8px;
    }

    .alert-success {
        background-color: #d4edda;
        color: #155724;
        border-left: 4px solid #28a745;
    }

    .alert-danger {
        background-color: #f8d7da;
        color: #721c24;
        border-left: 4px solid #dc3545;
    }

    /* Mejoras visuales para los formularios */
    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    .is-invalid:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
    }

    /* Animación suave para cambios de tab */
    .tab-pane {
        transition: opacity 0.15s linear;
    }

    /* Botones mejorados */
    .btn {
        transition: all 0.15s ease-in-out;
    }

    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-file-invoice-dollar"></i> Listado de Cuotas
                        </h5>
                        <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#createCuotaModal">
                            <i class="fas fa-plus-circle"></i> Nueva Cuota
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <!-- Filtros y búsqueda -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form id="searchForm" class="form-inline">
                                <div class="input-group mr-2 mb-2" style="width: 100%;">
                                    <input type="text" name="search" class="form-control" placeholder="Buscar por cliente..." value="{{ request('search') }}">
                                    <div class="input-group-append">
                                        <button class="btn btn-outline-primary" type="submit">
                                            <i class="fas fa-search"></i>
                                        </button>
                                    </div>
                                </div>
                                <select name="estado" class="form-control mr-2 mb-2" id="estadoFilter">
                                    <option value="">Todos los estados</option>
                                    <option value="pendiente" {{ request('estado') == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                                    <option value="pagado" {{ request('estado') == 'pagado' ? 'selected' : '' }}>Pagado</option>                                   
                                </select>
                            </form>
                        </div>
                    </div>

                    <div id="alert-container" class="row mb-3" style="display: none;">
                        <div class="col-12">
                            <!-- Las alertas se insertarán aquí -->
                        </div>
                    </div>

                    <!-- Resumen de estados -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="d-flex flex-wrap" id="estadisticasContainer">
                                <!-- Las estadísticas se cargarán via JavaScript -->
                            </div>
                        </div>
                    </div>

                    <!-- Tabla de cuotas -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover table-bordered">
                            <thead class="thead-dark">
                                <tr>
                                    <th>#</th>
                                    <th>Cliente</th>
                                    <th>Monto a Pagar</th>                                   
                                    <th>Estado</th>
                                    <th>Fecha Estimada</th>
                                    <th>Fecha de Pago</th>
                                    <th>Fecha de registro</th>
                                    <th class="text-center">Acciones</th>
                                </tr>
                            </thead>
                            <tbody id="cuotasTableBody">
                                @forelse($cuotas as $cuota)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{ $cuota?->cliente?->nombre }} {{ $cuota?->cliente?->apellido }} 
                                    </td>
                                    <td>{{ $cuota->monto_pagar }} bs.</td>
                                    <td>
                                        @if( $cuota->estado == 'pendiente' )
                                            <span class="badge bg-warning text-light" >Pendiente</span>
                                        @else
                                            <span class="badge bg-success text-light " >Pagado</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $cuota->fecha_estimada_pago->format('d/m/Y')  }}
                                    </td>
                                    <td>
                                        {{ $cuota->fecha_pago_real?->format('d/m/Y') ?? 'No realizado aun' }}
                                    </td>
                                    <td>{{ $cuota->created_at->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                           <button type="button" data-id="{{ $cuota->id }}" onclick="editModal({{ $cuota->id }})"  class="btn btn-sm btn-warning edit-btn" title="Editar" 
                                                    data-bs-toggle="modal" data-bs-target="#editCuotaModal">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <button type="button" class="btn btn-sm btn-danger" title="Eliminar" 
                                                data-id="{{ $cuota->id }}" data-cliente="{{ $cuota?->cliente?->nombre }} {{ $cuota?->cliente?->apellido }}" 
                                                data-monto="{{ $cuota->monto_pagar }}" 
                                                onclick="deleteCuotaVal({{ $cuota->id }})"
                                                id="btn-delete-{{$cuota->id}}"
                                                data-bs-toggle="modal" data-bs-target="#deleteCuotaModal">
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
                                                No se encontraron cuotas que coincidan con "{{ request('search') }}"
                                            </div>
                                        @else
                                            <div class="alert alert-info mb-0">
                                                <i class="fas fa-info-circle mr-2"></i>
                                                No hay cuotas registrados aún.                                               
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Paginación -->
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div class="text-muted" id="paginationInfo">
                            <!-- Info de paginación -->
                        </div>
                        <div id="paginationLinks">
                            <!-- Links de paginación -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Crear Cuota con Tabs y Formularios Separados -->
<div class="modal fade" id="createCuotaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Crear Nueva Cuota</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            
            <!-- Tabs Navigation -->
            <ul class="nav nav-tabs" id="cuotaTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="select-cliente-tab" data-bs-toggle="tab" data-bs-target="#select-cliente" type="button" role="tab" aria-controls="select-cliente" aria-selected="true">
                        <i class="fas fa-users"></i> Cliente existente
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="new-cliente-tab" data-bs-toggle="tab" data-bs-target="#new-cliente" type="button" role="tab" aria-controls="new-cliente" aria-selected="false">
                        <i class="fas fa-user-plus"></i> Nuevo Cliente
                    </button>
                </li>
            </ul>
            
            <div class="modal-body">
                <!-- Tab Content -->
                <div class="tab-content" id="cuotaTabsContent">
                    <!-- Tab 1: Seleccionar Cliente Existente -->
                    <div class="tab-pane fade show active" id="select-cliente" role="tabpanel" aria-labelledby="select-cliente-tab">
                        <div id="selectClienteForm">
                            @csrf
                            <div class="form-group">
                                <label for="cliente_id">Seleccionar Cliente Existente *</label>
                                <select class="form-control" id="cliente_id" name="cliente_id" required>
                                    <option value="">Seleccionar cliente</option>
                                    @foreach($clientes as $cliente)
                                        <option value="{{ $cliente->id }}">{{ $cliente->codigoIdentificador }} - {{ $cliente->nombre }} {{ $cliente->apellido }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Por favor seleccione un cliente</div>
                            </div>
                            <hr>
                            <!-- Datos de la Cuota para formulario de cliente existente -->
                            <h6 class="text-primary"><i class="fas fa-file-invoice-dollar"></i> Datos de la Cuota</h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="monto_pagar_existente">Monto a Pagar *</label>
                                        <input type="number" step="0.01" class="form-control" id="monto_pagar_existente" name="monto_pagar" required>
                                        <div class="invalid-feedback">El monto es obligatorio</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fecha_estimada_pago_existente">Fecha Estimada de Pago *</label>
                                        <input type="date" class="form-control" id="fecha_estimada_pago_existente" name="fecha_estimada_pago" required>
                                        <div class="invalid-feedback">La fecha es obligatoria</div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="estado_existente">Estado *</label>
                                <select class="form-control" id="estado_existente" name="estado" required>
                                    <option value="" disabled>Seleccionar estado</option>
                                    <option value="pendiente" selected>Pendiente</option>
                                </select>
                                <div class="invalid-feedback">El estado es obligatorio</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>                                
                                <button type="button" class="btn btn-primary btn-submit-existente" onclick="submitExistenteForm()" >
                                    <i class="fas fa-save"></i> Guardar Cuota
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Tab 2: Crear Nuevo Cliente -->
                    <div class="tab-pane fade" id="new-cliente" role="tabpanel" aria-labelledby="new-cliente-tab">
                        <div id="newClienteForm">
                            @csrf
                            <div class="alert alert-info">
                                <i class="fas fa-info-circle"></i> Complete los datos del nuevo cliente
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="new_nombre">Nombre *</label>
                                        <input type="text" class="form-control" id="new_nombre" name="new_nombre" required>
                                        <div class="invalid-feedback">El nombre es obligatorio</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="new_apellido">Apellido *</label>
                                        <input type="text" class="form-control" id="new_apellido" name="new_apellido" required>
                                        <div class="invalid-feedback">El apellido es obligatorio</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="new_codigo">Código Identificador *</label>
                                        <input type="text" class="form-control" id="new_codigo" name="new_codigo" required>
                                        <div class="invalid-feedback">El código es obligatorio</div>
                                        <small class="form-text text-muted">Código único para identificar al cliente</small>
                                    </div>
                                </div>                               
                            </div>
                            <hr>
                            <!-- Datos de la Cuota para formulario de nuevo cliente -->
                            <h6 class="text-primary"><i class="fas fa-file-invoice-dollar"></i> Datos de la Cuota</h6>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="monto_pagar_nuevo">Monto a Pagar *</label>
                                        <input type="number" step="0.01" class="form-control" id="monto_pagar_nuevo" name="monto_pagar" required>
                                        <div class="invalid-feedback">El monto es obligatorio</div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="fecha_estimada_pago_nuevo">Fecha Estimada de Pago *</label>
                                        <input type="date" class="form-control" id="fecha_estimada_pago_nuevo" name="fecha_estimada_pago" required>
                                        <div class="invalid-feedback">La fecha es obligatoria</div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="form-group">
                                <label for="estado_nuevo">Estado *</label>
                                <select class="form-control" id="estado_nuevo" name="estado" required>
                                    <option value="" disabled >Seleccionar estado</option>
                                    <option value="pendiente" selected>Pendiente</option>
                                </select>
                                <div class="invalid-feedback">El estado es obligatorio</div>
                            </div>
                            
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>                               
                               <button type="button" class="btn btn-primary btn-submit-nuevo" onclick="clienteCuota()" >
                                    <i class="fas fa-save"></i> Guardar Cuota y Cliente
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal para Editar Cuota -->
<div class="modal fade" id="editCuotaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Editar Cuota</h5>
                <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
                <div class="modal-body container p-4" id="formedit" >
                    @csrf
                    @method('PUT')
                    <input type="hidden" id="edit_id" name="id">
                    <div class="form-group">
                        <label for="edit_cliente_id">Cliente *</label>
                        <select class="form-control" id="edit_cliente_id" name="cliente_id" required>
                            <option value="">Seleccionar cliente</option>
                            @foreach($clientes as $cliente)
                                <option value="{{ $cliente->id }}">{{ $cliente->codigoIdentificador }} - {{ $cliente->nombre }} {{ $cliente->apellido }}</option>
                            @endforeach
                        </select>
                        <div class="invalid-feedback">El cliente es obligatorio</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_monto_pagar">Monto a Pagar *</label>
                        <input type="number" step="0.01" class="form-control" id="edit_monto_pagar" name="monto_pagar" required>
                        <div class="invalid-feedback">El monto es obligatorio</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_fecha_estimada_pago">Fecha Estimada de Pago *</label>
                        <input type="date" class="form-control" id="edit_fecha_estimada_pago" name="fecha_estimada_pago" required>
                        <div class="invalid-feedback">La fecha es obligatoria</div>
                    </div>
                    <div class="form-group">
                        <label for="edit_estado">Estado *</label>
                        <select class="form-control" id="edit_estado" name="estado" required>
                            <option value="pendiente">Pendiente</option>
                            <option value="pagado">Pagado</option>
                        </select>
                        <div class="invalid-feedback">El estado es obligatorio</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary"  onclick="editarSave()">Actualizar Cuota</button>
                </div>
        </div>
    </div>
</div>

<!-- Modal para Eliminar Cuota -->
<div class="modal fade" id="deleteCuotaModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content ">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">Confirmar Eliminación</h5>               
            </div>
            <div class="modal-body p-4">
                <input value=""  id="idDelete"  type="hidden" /> 
                <p>¿Estás seguro de que deseas eliminar la cuota de <strong id="deleteClienteName"></strong> por valor de <strong id="deleteMonto"></strong>?</p>
                <p class="text-danger">Esta acción no se puede deshacer y se eliminarán todos los pagos asociados.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <div id="deleteCuotaForm" method="POST">
                    @csrf
                    <button type="button" class="btn btn-danger" onclick="deleteCuota()" >Eliminar</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')

<style>
    .table th, .table td { vertical-align: middle; }
    .btn-group .btn { margin-right: 3px; border-radius: 4px; }
    .btn-group .btn:last-child { margin-right: 0; }
    .badge { font-size: 0.75em; padding: 0.4em 0.6em; }
</style>
@endpush


<script>



$(document).ready(function() {

    $(document).on('click', '.btn-submit-existente', function() {
        if (!validateForm('selectClienteForm')) {
            showAlert('error', 'Por favor complete todos los campos obligatorios');
            return;
        }
        const data = getExistenteFormData();
        createCuota(data);
    });
    // Cargar datos iniciales
    loadCuotas();

   // Inicializar eventos cuando el modal se muestra
    $('#createCuotaModal').on('show.bs.modal', function() {
        
        // Remover clases de validación
        const inputs = document.querySelectorAll('#createCuotaModal .is-invalid');
        inputs.forEach(input => input.classList.remove('is-invalid')); 
        // Volver a la primera tab
        switchTab('select-cliente-tab');
    });
    // Cuando se cambia de tab manualmente (click en las pestañas)
    $('#cuotaTabs button').on('click', function() {
        // Pequeño delay para asegurar que la tab se active completamente
        setTimeout(updateRequiredAttributes, 100);
    });

    $('#createCuotaForm input, #createCuotaForm select').on('input change', function() {
        if (this.value) {
            $(this).removeClass('is-invalid');
        }
    });

    // Manejar envío del formulario de búsqueda
    $('#searchForm').on('submit', function(e) {
        e.preventDefault();
        loadCuotas();
    });

    // Manejar cambio en el filtro de estado
    $('#estadoFilter').on('change', function() {
        loadCuotas();
    });

});

function deleteCuotaVal(id){
    const cuotaId = $('#btn-delete-' +id).data('id');
    const clienteName = $('#btn-delete-' +id).data('cliente');
    const monto = $('#btn-delete-' +id).data('monto');
    $('#deleteClienteName').text(clienteName);
    $('#deleteMonto').text('bs. ' + monto);
    $('#idDelete').val(id);
}
// Función para eliminar cuota
function deleteCuota() {
    const id = $('#idDelete').val();
    $.ajax({
        url:  `/cuotas/${id}`,
        type: 'DELETE',
        dataType: 'json',
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function(response) {
            if (response.success) {
                $('#deleteCuotaModal').modal('hide');
                $('.modal-backdrop').remove();
                loadCuotas();
                showAlert('success', response.message);
            }
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error al eliminar la cuota');
        }
    });
}

function limpiarElementosPorId(ids) {
    ids.forEach(id => {
        const element = document.getElementById(id);
        if (element) {
            element.value = '';
            if (element.classList.contains('is-invalid')) {
                element.classList.remove('is-invalid');
            }
        }
    });
}

function limpiarFormExistente() {
    const ids = ['cliente_id', 'monto_pagar_existente', 'fecha_estimada_pago_existente', 'estado_existente'];
    limpiarElementosPorId(ids);
}
function limpiarFormNuevo() {
    const ids = ['new_nombre', 'new_apellido', 'new_codigo', 'new_telefono', 
                 'monto_pagar_nuevo', 'fecha_estimada_pago_nuevo', 'estado_nuevo'];
    limpiarElementosPorId(ids);
}

function formatDateForInput(isoDateString) {
    if (!isoDateString) return '';
    
    // Extraer directamente YYYY-MM-DD sin convertir zonas horarias
    const match = isoDateString.match(/^(\d{4})-(\d{2})-(\d{2})/);
    
    if (match) {
        return `${match[1]}-${match[2]}-${match[3]}`;
    }
    
    // Fallback: usar el método anterior si el formato es diferente
    const date = new Date(isoDateString);
    if (isNaN(date.getTime())) return '';
    
    const year = date.getFullYear();
    const month = String(date.getMonth() + 1).padStart(2, '0');
    const day = String(date.getDate()).padStart(2, '0');
    
    return `${year}-${month}-${day}`;
}

function editModal(id) {
    const cuotaId = id;
        
    $.ajax({
        url: `/cuotas/${cuotaId}`,
        type: 'GET',
        success: function(response) {

            $('#edit_id').val(response.id);
            $('#edit_cliente_id').val(response.cliente_id);
            $('#edit_monto_pagar').val(response.monto_pagar);
            document.getElementById('edit_fecha_estimada_pago').value = formatDateForInput(response.fecha_estimada_pago);
            $('#edit_estado').val(response.estado);
            $('#editCuotaModal').modal('show');
        }
    });
}
// Función para actualizar cuota
function editarSave(){
    //formedit
    if (!validateForm('formedit')) {
        showAlert('error', 'Por favor complete todos los campos obligatorios');
        return;
    }
    const data = getNuevoFormDataEdit();
    const id = $('#edit_id').val();
    updateCuota(data, id);
}

function updateCuota(data, id) {
    const cuotaId = id;
    $.ajax({
        url: `/cuotas/${cuotaId}`,
        type: 'PUT',
        data: data,
        success: function(response) {
            if (response.success) {
                $('#editCuotaModal').modal('hide');
                 $('.modal-backdrop').remove();
                loadCuotas();
                showAlert('success', response.message);
            }
        },
        error: function(xhr) {
            showAlert('error', xhr.responseJSON?.message || 'Error al actualizar la cuota');
        }
    });
}

function clienteCuota(){
     if (!validateForm('newClienteForm')) {
            showAlert('error', 'Por favor complete todos los campos obligatorios');
            return;
        }
        const data = getNuevoFormData();
        createCuota(data);
}


// Función para cargar cuotas
function loadCuotas() {
    const search = $('input[name="search"]').val();
    const estado = $('#estadoFilter').val();
    $.ajax({
        url: "{{ route('cuotas.index') }}",
        type: 'GET',
        data: { search: search, estado: estado },
        success: function(response) {
            $('#cuotasTableBody').html('');
            $('#estadisticasContainer').html('');
            $('#paginationInfo').html('');
            $('#paginationLinks').html('');

            // Actualizar estadísticas
            const stats = response.estadisticas;

            // Actualizar tabla
            if (response.cuotas.data.length > 0) {
                response.cuotas.data.forEach((cuota, index) => {
                    const rowIndex = index;
                    const badgeClass = getBadgeClass(cuota.estado);
                    
                    $('#cuotasTableBody').append(`
                        <tr>
                            <td>${(rowIndex + 1)}</td>
                            <td>                                
                                <small>${cuota.cliente.nombre} ${cuota.cliente.apellido}</small>
                            </td>
                            <td class="font-weight-bold">${parseFloat(cuota.monto_pagar).toFixed(2)} bs.</td>                            <
                            <td>
                                <span class="badge bg-${badgeClass} text-light">${cuota.estado.toUpperCase()}</span>
                            </td>
                            <td>${formatDate(cuota.fecha_estimada_pago)}</td>
                            <td>${cuota.fecha_pago_real ? formatDate(cuota.fecha_pago_real) : '<span class="text-muted">No realizado aun</span>'}</td>
                            <td>
                                ${formatDate(cuota.created_at)}
                            </td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <button class="btn btn-sm btn-warning edit-btn" title="Editar" data-id="${cuota.id}"
                                        onclick="editModal(${cuota.id})"
                                    >
                                        <i class="fas fa-edit"></i>
                                    </button>
                                     <button type="button" class="btn btn-sm btn-danger" title="Eliminar" 
                                        data-id="${cuota.id}" data-cliente="${cuota.nombre} ${cuota.apellido}" data-monto="${parseFloat(cuota.monto_pagar).toFixed(2)}"
                                         onclick="deleteCuotaVal(${cuota.id})"
                                         id="btn-delete-${cuota.id}"
                                        data-bs-toggle="modal" data-bs-target="#deleteCuotaModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    `);
                });
            } else {
                $('#cuotasTableBody').html(`
                    <tr>
                        <td colspan="9" class="text-center py-4">
                            <div class="alert alert-info mb-0">
                                <i class="fas fa-info-circle mr-2"></i>
                                No hay cuotas registradas.
                            </div>
                        </td>
                    </tr>
                `);
            }

            // Actualizar paginación
            $('#paginationInfo').html(`Mostrando ${response.cuotas.from} - ${response.cuotas.to} de ${response.cuotas.total} cuotas`);
            $('#paginationLinks').html(response.cuotas.links);
        }
    });
}

// Función para crear cuota (completamente asíncrona)
function createCuota(data) {
    // Mostrar indicador de carga
    const submitButtons = document.querySelectorAll('#createCuotaModal .btn-primary');
    submitButtons.forEach(btn => {
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
        btn.disabled = true;
    });
    
    $.ajax({
        url: "{{ route('cuotas.store') }}",
        type: 'POST',
        data: data,
        success: function(response) {
            if (response.success) {
                $('#createCuotaModal').modal('hide');
                $('.modal-backdrop').remove();
                limpiarFormExistente();
                limpiarFormNuevo();
                loadCuotas();
                showAlert('success', response.message);
            }
        },
        error: function(xhr) {
            let errorMessage = 'Error al crear la cuota';
            
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errorMessage = xhr.responseJSON.message;
            } else if (xhr.status === 422) {
                // Error de validación
                const errors = xhr.responseJSON.errors;
                errorMessage = 'Errores de validación: ';
                for (const field in errors) {
                    errorMessage += errors[field][0] + ' ';
                }
            }
            
            showAlert('error', errorMessage);
        },
        complete: function() {
            // Restaurar botones
            submitButtons.forEach(btn => {
                btn.innerHTML = '<i class="fas fa-save"></i> Guardar Cuota';
                btn.disabled = false;
            });
        }
    });
}

// Funciones auxiliares
function getBadgeClass(estado) {
    const classes = {
        'pendiente': 'warning',
        'pagado': 'success',
        'parcial': 'info',
        'vencido': 'danger',
        'cancelado': 'secondary'
    };
    return classes[estado] || 'secondary';
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('es-ES');
}

// Función para cambiar de tab
function switchTab(tabId) {
    const tabElement = document.getElementById(tabId);
    if (tabElement) {
        const tab = new bootstrap.Tab(tabElement);
        tab.show();
    }
}

function updateRequiredAttributes() {
    const clienteType = document.getElementById('cliente_type').value;
    
    if (clienteType === 'existente') {
        // Hacer required solo los campos de cliente existente
        document.getElementById('cliente_id').setAttribute('required', 'required');
        document.getElementById('new_nombre').removeAttribute('required');
        document.getElementById('new_apellido').removeAttribute('required');
        document.getElementById('new_codigo').removeAttribute('required');
    } else {
        // Hacer required solo los campos de nuevo cliente
        document.getElementById('cliente_id').removeAttribute('required');
        document.getElementById('new_nombre').setAttribute('required', 'required');
        document.getElementById('new_apellido').setAttribute('required', 'required');
        document.getElementById('new_codigo').setAttribute('required', 'required');
    }
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('input[required], select[required]');
    let isValid = true;
    
    // Remover clases de error previas
    inputs.forEach(input => {
        input.classList.remove('is-invalid');
    });
    
    // Validar cada campo
    inputs.forEach(input => {
        if (!input.value) {
            input.classList.add('is-invalid');
            isValid = false;
            
            // Si es un select, verificar si tiene opción seleccionada
            if (input.tagName === 'SELECT' && input.selectedIndex > 0) {
                input.classList.remove('is-invalid');
            }
        }
    });
    
    return isValid;
}

// Función para obtener datos del formulario de cliente existente
function getExistenteFormData() {
    return {
        cliente_id: document.getElementById('cliente_id').value,
        monto_pagar: document.getElementById('monto_pagar_existente').value,
        fecha_estimada_pago: document.getElementById('fecha_estimada_pago_existente').value,
        estado: document.getElementById('estado_existente').value,
        cliente_type: 'existente',
        _token: '{{ csrf_token() }}'
    };
}

// Función para obtener datos del formulario de nuevo cliente
function getNuevoFormData() {
    return {
        monto_pagar: document.getElementById('monto_pagar_nuevo').value,
        fecha_estimada_pago: document.getElementById('fecha_estimada_pago_nuevo').value,
        estado: document.getElementById('estado_nuevo').value,
        cliente_type: 'nuevo',
        new_cliente: {
            nombre: document.getElementById('new_nombre').value,
            apellido: document.getElementById('new_apellido').value,
            codigoIdentificador: document.getElementById('new_codigo').value,
        },
        _token: '{{ csrf_token() }}'
    };
}

function getNuevoFormDataEdit() {
    return {
        cliente_id: document.getElementById('edit_cliente_id').value,
        monto_pagar: document.getElementById('edit_monto_pagar').value,
        fecha_estimada_pago: document.getElementById('edit_fecha_estimada_pago').value,
        estado: document.getElementById('edit_estado').value,
        _token: '{{ csrf_token() }}'
    };
}

// Función para enviar formulario de cliente existente
function submitExistenteForm() {
    if (!validateForm('selectClienteForm')) {
        showAlert('error', 'Por favor complete todos los campos obligatorios');
        return;
    }
    
    const data = getExistenteFormData();
    createCuota(data);
}

// Función para mostrar alertas
function showAlert(type, message) {
    const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
    const icon = type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle';
    
    const alert = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas ${icon} me-2"></i>
                <div class="flex-grow-1">${message}</div>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        </div>
    `;
    
    // Obtener o crear el contenedor
    let alertContainer = $('#alert-container');
    
    if (alertContainer.length === 0) {
        // Crear contenedor si no existe
        $('.container-fluid').prepend(`
            <div id="alert-container" class="row mb-3">
                <div class="col-12"></div>
            </div>
        `);
        alertContainer = $('#alert-container');
    }
    
    // Mostrar el contenedor y agregar la alerta
    alertContainer.show().find('.col-12').html(alert);
    
    // Auto-ocultar después de 5 segundos
    setTimeout(() => {
        $('#alert-container .alert').alert('close');
    }, 5000);
    
    // Cuando se cierre la alerta, ocultar el contenedor si no hay más alertas
    $('#alert-container .alert').on('closed.bs.alert', function() {
        if ($('#alert-container .alert').length === 0) {
            $('#alert-container').hide();
        }
    });
}
</script>

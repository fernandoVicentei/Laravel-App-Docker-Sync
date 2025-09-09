<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cooperativa de Agua - Consulta de Cuotas</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        /* Variables CSS para paleta oscura */
        :root {
            --primary-dark: #1a1a2e;
            --secondary-dark: #16213e;
            --accent-blue: #0f3460;
            --bright-blue: #2196f3;
            --light-blue: #64b5f6;
            --text-light: #ffffff;
            --text-secondary: #b0bec5;
            --success-green: #4caf50;
            --warning-orange: #ff9800;
            --error-red: #f44336;
            --card-bg: #263238;
            --border-color: #37474f;
            --shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
            --gradient: linear-gradient(135deg, var(--primary-dark) 0%, var(--secondary-dark) 100%);
        }

        /* Reset y base */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gradient);
            color: var(--text-light);
            line-height: 1.6;
            min-height: 100vh;
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, var(--accent-blue) 0%, var(--bright-blue) 100%);
            padding: 2rem 0;
            text-align: center;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
        }

        .header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="water" patternUnits="userSpaceOnUse" width="100" height="100"><path d="M0 50c25-25 75-25 100 0s25 75 0 100-75 25-100 0-25-75 0-100z" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></pattern></defs><rect width="100" height="100" fill="url(%23water)"/></svg>') repeat;
            opacity: 0.1;
        }

        .header-content {
            position: relative;
            z-index: 2;
        }

        .logo {
            font-size: 3rem;
            margin-bottom: 0.5rem;
            color: var(--text-light);
        }

        .header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.9;
            font-weight: 300;
        }

        /* Container principal */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1rem;
        }

        /* Sección de búsqueda */
        .search-section {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .search-title {
            text-align: center;
            margin-bottom: 1.5rem;
            color: var(--light-blue);
            font-size: 1.5rem;
            font-weight: 600;
        }

        .search-form {
            display: flex;
            gap: 1rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-input-group {
            flex: 1;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 1rem 1rem 1rem 3rem;
            border: 2px solid var(--border-color);
            border-radius: 10px;
            background: var(--primary-dark);
            color: var(--text-light);
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--bright-blue);
            box-shadow: 0 0 0 3px rgba(33, 150, 243, 0.2);
        }

        .search-input::placeholder {
            color: var(--text-secondary);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 1.1rem;
        }

        .search-btn {
            padding: 1rem 2rem;
            background: linear-gradient(135deg, var(--bright-blue) 0%, var(--light-blue) 100%);
            color: var(--text-light);
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(33, 150, 243, 0.3);
        }

        .search-btn:active {
            transform: translateY(0);
        }

        .search-btn.loading {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Sección de resultados */
        .results-section {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: none;
        }

        .results-section.show {
            display: block;
            animation: fadeInUp 0.5s ease;
        }

        .results-title {
            color: var(--light-blue);
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Tabla de facturas */
        .invoice-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .invoice-table th,
        .invoice-table td {
            padding: 1rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .invoice-table th {
            background: var(--accent-blue);
            color: var(--text-light);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.9rem;
            letter-spacing: 0.5px;
        }

        .invoice-table td {
            background: var(--primary-dark);
            color: var(--text-light);
        }

        .invoice-table tr:hover td {
            background: var(--secondary-dark);
        }

        /* Estados de pago */
        .status {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status.pending {
            background: rgba(255, 152, 0, 0.2);
            color: var(--warning-orange);
            border: 1px solid var(--warning-orange);
        }

        .status.paid {
            background: rgba(76, 175, 80, 0.2);
            color: var(--success-green);
            border: 1px solid var(--success-green);
        }

        .status.overdue {
            background: rgba(244, 67, 54, 0.2);
            color: var(--error-red);
            border: 1px solid var(--error-red);
        }

        /* Información del cliente */
        .client-info {
            background: var(--accent-blue);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }

        .client-name {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }

        .client-details {
            color: var(--text-secondary);
            font-size: 0.9rem;
        }

        /* Mensaje de no resultados */
        .no-results {
            text-align: center;
            padding: 3rem;
            color: var(--text-secondary);
        }

        .no-results i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        /* Loading spinner */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: var(--text-light);
            animation: spin 1s ease-in-out infinite;
        }

        /* Animaciones */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header h1 {
                font-size: 2rem;
            }

            .logo {
                font-size: 2.5rem;
            }

            .container {
                padding: 1rem;
            }

            .search-section,
            .results-section {
                padding: 1.5rem;
            }

            .search-form {
                flex-direction: column;
            }

            .search-btn {
                justify-content: center;
            }

            .invoice-table {
                font-size: 0.9rem;
            }

            .invoice-table th,
            .invoice-table td {
                padding: 0.75rem 0.5rem;
            }

            /* Tabla responsive - stack en móvil */
            .invoice-table,
            .invoice-table thead,
            .invoice-table tbody,
            .invoice-table th,
            .invoice-table td,
            .invoice-table tr {
                display: block;
            }

            .invoice-table thead tr {
                position: absolute;
                top: -9999px;
                left: -9999px;
            }

            .invoice-table tr {
                border: 1px solid var(--border-color);
                border-radius: 10px;
                margin-bottom: 1rem;
                padding: 1rem;
                background: var(--primary-dark);
            }

            .invoice-table td {
                border: none;
                position: relative;
                padding-left: 50%;
                padding-top: 0.5rem;
                padding-bottom: 0.5rem;
            }

            .invoice-table td:before {
                content: attr(data-label) ": ";
                position: absolute;
                left: 6px;
                width: 45%;
                padding-right: 10px;
                white-space: nowrap;
                font-weight: 600;
                color: var(--light-blue);
            }
            #container-img {
                width: 90%;
                height: 300px;
                background-size: contain;
                background-repeat: no-repeat;
                margin: auto;
            }
        }

        @media (max-width: 480px) {
            .header {
                padding: 1.5rem 0;
            }

            .header h1 {
                font-size: 1.8rem;
            }

            .search-input {
                padding: 0.875rem 0.875rem 0.875rem 2.5rem;
            }

            .search-icon {
                left: 0.875rem;
            }
            #container-img {
                width: 90%;
                height: 300px;
                background-size: contain;
                background-repeat: no-repeat;
                margin: auto;
            }
        }

        #container-img {
            width: 50%;
            height: 400px;
            background-size: contain;
            background-repeat: no-repeat;
            margin: auto;
            
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-tint"></i>
            </div>
            <h1>Cooperativa de Agua</h1>
            <p>Sistema de Consulta de Cuotas</p>
        </div>
    </header>


    <div class="container">

        <section class="search-section">
            <h2 class="search-title">
                <i class="fas fa-search"></i>
                Consultar Estado de Cuenta
            </h2>
            <form class="search-form" id="searchForm">
                <div class="search-input-group">
                    <i class="fas fa-user search-icon"></i>
                    <input 
                        type="text" 
                        class="search-input" 
                        id="searchInput"
                        placeholder="Ingrese su codigo identificador o ci"
                        maxlength="20"
                        required
                    >
                </div>
                <button type="submit" class="search-btn" id="searchBtn">
                    <i class="fas fa-search"></i>
                    <span>Buscar</span>
                </button>
            </form>
        </section>

        <section class="results-section" id="resultsSection">
            <h2 class="results-title">
                <i class="fas fa-file-invoice-dollar"></i>
                Facturas Pendientes
            </h2>

            <div class="client-info" id="clientInfo">
                <div class="client-name" id="clientName"></div>
                <div class="client-details" id="clientDetails"></div>
            </div>

            <div class="table-responsive">
                <table class="invoice-table" id="invoiceTable">
                    <thead>
                        <tr>
                            <th>N° </th>
                            <th>Período</th>
                            <th>Fecha Vencimiento</th>
                            <th>Monto</th>
                            <th>Estado</th>                           
                        </tr>
                    </thead>
                    <tbody id="invoiceTableBody">
                    </tbody>
                </table>
            </div>

            <div class="no-results" id="noResults" style="display: none;">
                <i class="fas fa-search-minus"></i>
                <h3>No se encontraron resultados</h3>
                <p>Verifique que los datos ingresados sean correctos</p>
            </div>
        </section>
        <br>
        <section class="results-section  " id="qr"  style="display: none;">
            <h2 class="results-title">
                <i class="fas fa-qrcode"></i>
                Realiza el pago por este medio
            </h2>
            <p>
                Los comprobantes de pago enviarlos al siguiente numero de celular : <strong>{{ $telefono }}</strong>
            </p>

            @if($qr)
                <div style="background-image: url('{{ $qr }}')"  alt="QR Empresa" width="150" id="container-img" >
                </div>
            @else
                <h3>No hay QR cargado</h3>
                <p>Verifique con el administrador que se haya cargado un qr para realizar los pagos.</p>
            @endif            


        </section>
    </div>

    <script>
        const API_KEY = '{{ env('APP_API_KEY') }}';

        const searchForm = document.getElementById('searchForm');
        const searchInput = document.getElementById('searchInput');
        const searchBtn = document.getElementById('searchBtn');
        const resultsSection = document.getElementById('resultsSection');
        const clientInfo = document.getElementById('clientInfo');
        const clientName = document.getElementById('clientName');
        const clientDetails = document.getElementById('clientDetails');
        const invoiceTableBody = document.getElementById('invoiceTableBody');
        const noResults = document.getElementById('noResults');

        // Función para formatear moneda
        function formatCurrency(amount) {
             return new Intl.NumberFormat('es-BO', {
                style: 'currency',
                currency: 'BOB'
            }).format(amount);
        }

        // Función para obtener el estado en español
        function getStatusText(status) {
            const statusMap = {
                'pending': 'Pendiente',
                'paid': 'Pagada',
                'overdue': 'Vencida'
            };
            return statusMap[status] || status;
        }

        // Función para mostrar loading
        function showLoading() {
            searchBtn.classList.add('loading');
            searchBtn.innerHTML = '<div class="loading-spinner"></div><span>Buscando...</span>';
            searchBtn.disabled = true;
        }

        // Función para ocultar loading
        function hideLoading() {
            searchBtn.classList.remove('loading');
            searchBtn.innerHTML = '<i class="fas fa-search"></i><span>Buscar</span>';
            searchBtn.disabled = false;
        }

        // Función para buscar cliente
        async function searchClient(query) {
            const normalizedQuery = query.toLowerCase().trim();
            try {
                const response = await fetch(`/api/getcuotas/${normalizedQuery}`, {
                    headers: {
                        'X-API-KEY': API_KEY,
                        'Accept': 'application/json'
                    }
                });
                if (!response.ok) {
                    throw new Error('Error en la consulta');
                }

                return await response.json();
            } catch (error) {
                console.error('Error:', error);
                throw error;
            }
        }

        function formatDateForInput(isoDateString) {
            if (!isoDateString) return '';
            const match = isoDateString.match(/^(\d{4})-(\d{2})-(\d{2})/);
            
            if (match) {
                return `${match[1]}-${match[2]}-${match[3]}`;
            }
            const date = new Date(isoDateString);
            if (isNaN(date.getTime())) return '';
            
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            
            return `${year}-${month}-${day}`;
        }

        function formatDateToMonthYear(isoDate) {
            if (!isoDate) return 'Fecha no disponible';
            
            try {
                const date = new Date(isoDate);
                if (isNaN(date.getTime())) {
                    return 'Fecha inválida';
                }
                
                const monthNames = [
                    'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
                    'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
                ];
                
                const month = monthNames[date.getMonth()];
                const year = date.getFullYear();
                
                return `${month}, ${year}`;
                
            } catch (error) {
                console.error('Error formateando fecha:', error);
                return 'Error al formatear fecha';
            }
        }

        // Función para mostrar resultados
        function displayResults(client) {
            // Mostrar información del cliente
            clientName.textContent = client.cliente.nombre + ' ' + client.cliente.apellido;
            clientDetails.innerHTML = `
                <i class="fas fa-user"></i> ${client.cliente.codigoIdentificador}<br>
            `;

            // Limpiar tabla
            invoiceTableBody.innerHTML = '';

            // Agregar facturas a la tabla
            client.cuotas.forEach( (invoice, index) => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td data-label="N° ">${(index + 1)}</td>
                    <td data-label="Período">${formatDateToMonthYear(invoice.fecha_estimada_pago)}</td>
                    <td data-label="Fecha Vencimiento">${formatDateForInput(invoice.fecha_estimada_pago)}</td>
                    <td data-label="Monto">${formatCurrency(invoice.monto_pagar)}</td>
                    <td data-label="Estado">
                        <span class="status ${invoice.estado}">
                            ${getStatusText(invoice.estado)}
                        </span>
                    </td>
                    
                `;
                invoiceTableBody.appendChild(row);
            });

            // Mostrar sección de resultados
            noResults.style.display = 'none';
            resultsSection.classList.add('show');
            document.getElementById('qr').style.display = 'block';
        }

        // Función para mostrar "no resultados"
        function displayNoResults() {
            noResults.style.display = 'block';
            clientInfo.style.display = 'none';
            document.querySelector('.table-responsive').style.display = 'none';
            resultsSection.classList.add('show');
        }

        // Event listener para el formulario
        searchForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const query = searchInput.value.trim();
            if (!query) return;
            showLoading();
            await new Promise(resolve => setTimeout(resolve, 1000));
            const client = searchClient(query);
            searchClient(query)
                .then(data => {
                    console.log('Cuotas del cliente:', data);
                    displayResults(data);

                })
                .catch(error => {
                    console.error('Error obteniendo cuotas:', error);
                    displayNoResults();
                })
                .finally(e => {
                    hideLoading();
                });
        });

        // Limpiar resultados cuando se modifica el input
        searchInput.addEventListener('input', function() {
            if (this.value.trim() === '') {
                resultsSection.classList.remove('show');
            }
        });

        // Enfocar el input al cargar la página
        window.addEventListener('load', function() {
            searchInput.focus();
        });
    </script>
</body>
</html>
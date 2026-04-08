<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Reporte General</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            margin: 20px;
            color: #333;
        }

        h1 {
            text-align: center;
            margin-bottom: 10px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .section {
            margin-bottom: 40px;
        }

        /* ===== CIRCLE METRICS (PDF SAFE) ===== */
        .circle-table {
            width: 100%;
            text-align: center;
        }

        .circle-box {
            padding: 10px;
        }

        .circle {
            width: 110px;
            height: 110px;
            border-radius: 50%;
            border: 10px solid #eee;
            margin: auto;
            position: relative;
        }

        /* colored ring */
        .circle.green {
            border-color: #4CAF50;
        }

        .circle.red {
            border-color: #E74C3C;
        }

        .circle.orange {
            border-color: #F39C12;
        }

        /* inner circle */
        .inner {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            background: #fff;
            position: absolute;
            top: 10px;
            left: 10px;
            text-align: center;
            line-height: 70px;
            font-weight: bold;
            font-size: 14px;
        }

        .circle-label {
            margin-top: 10px;
            font-size: 12px;
        }

        /* ===== MINI STATS ===== */
        .mini-stats {
            width: 100%;
            margin-top: 25px;
            border-collapse: collapse;
        }

        .mini-stats td {
            padding: 8px;
            font-size: 11px;
            border-bottom: 1px solid #ddd;
        }

        /* ===== TABLE ===== */
        table.data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table.data th {
            background: #333;
            color: white;
            padding: 8px;
        }

        table.data td {
            padding: 6px;
            border: 1px solid #ddd;
        }

        table.data tr:nth-child(even) {
            background: #f2f2f2;
        }
            .finance-table {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 1.5rem;
        font-size: 13px;
    }
    .finance-table th {
        text-align: left;
        padding: 8px 12px;
        border-bottom: 1px solid #ddd;
        color: #666;
        font-weight: 500;
    }
    .finance-table td {
        padding: 8px 12px;
        border-bottom: 0.5px solid #eee;
    }
    .finance-table tr:last-child td {
        border-bottom: none;
    }
    .finance-subtitle {
        font-size: 14px;
        font-weight: 500;
        margin-bottom: 0.75rem;
        margin-top: 1.5rem;
        color: #444;
    }

    </style>
</head>
<body>

<h1>Reporte General</h1>

<!-- ===== SUMMARY ===== -->
<div class="section">
    <h2>Resumen General</h2>

    @php
        $total = max(1, $data1['general']['total_citas']);
        $realizadas = $data1['general']['citas_realizadas'];
        $canceladas = $data1['general']['citas_canceladas'];
        $proceso = $data1['general']['citas_proceso'];
    @endphp

    <table class="circle-table">
        <tr>

            <td class="circle-box">
                <div class="circle green">
                    <div class="inner">
                        {{ round(($realizadas / $total) * 100) }}%
                    </div>
                </div>
                <div class="circle-label">
                    Realizadas <br>
                    <strong>{{ $realizadas }}</strong>
                </div>
            </td>

            <td class="circle-box">
                <div class="circle red">
                    <div class="inner">
                        {{ round(($canceladas / $total) * 100) }}%
                    </div>
                </div>
                <div class="circle-label">
                    Canceladas <br>
                    <strong>{{ $canceladas }}</strong>
                </div>
            </td>

            <td class="circle-box">
                <div class="circle orange">
                    <div class="inner">
                        {{ round(($proceso / $total) * 100) }}%
                    </div>
                </div>
                <div class="circle-label">
                    En Proceso <br>
                    <strong>{{ $proceso }}</strong>
                </div>
            </td>

        </tr>
    </table>

    <!-- EXTRA INFO -->
    <table class="mini-stats">
        <tr>
            <td>Total Citas: <strong>{{ $data1['general']['total_citas'] }}</strong></td>
            <td>Mascotas Atendidas: <strong>{{ $data1['general']['mascotas_atendidas'] }}</strong></td>
            <td>Trabajadores Activos: <strong>{{ $data1['general']['trabajadores_activos'] }}</strong></td>
        </tr>
        <tr>
            <td>Agendadas: <strong>{{ $data1['general']['citas_agendadas'] }}</strong></td>
            <td>Nuevas Mascotas: <strong>{{ $data1['general']['nuevas_mascotas'] }}</strong></td>
            <td>Clientes Nuevos: <strong>{{ $data1['general']['nuevos_clientes'] }}</strong></td>
        </tr>
    </table>
</div>

<!-- ===== WORKERS ===== -->
<div class="section">
    <h2>Rendimiento por Trabajador</h2>

    <table class="data">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Total Citas</th>
                <th>Completadas</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data1['trabajadores'] as $trabajador)
                <tr>
                    <td>{{ $trabajador['nombre_trabajador'] }}</td>
                    <td>{{ $trabajador['cantidad_citas'] }}</td>
                    <td>{{ $trabajador['completadas'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="section">
    <h3>Rendimiento Financiero</h3>

    <h4 class="finance-subtitle">Ingresos Promedio</h4>
    <table class="finance-table">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Total citas</th>
                <th>Promedio producto</th>
                <th>Promedio servicios</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data2['ingresos_promedios'] as $avg)
            <tr>
                <td>{{ $avg->tipo }}</td>
                <td>{{ $avg->total_citas }}</td>
                <td>{{ $avg->promedio_producto }}</td>
                <td>{{ $avg->promedio_servicios }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="finance-subtitle">Finanzas por tipo de cita</h4>
    <table class="finance-table">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Total citas</th>
                <th>Ganancia productos</th>
                <th>Subtotal servicios</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data2['finanzas_tipo_cita'] as $avg)
            <tr>
                <td>{{ $avg->tipo }}</td>
                <td>{{ $avg->total_citas }}</td>
                <td>{{ $avg->diferencia }}</td>
                <td>{{ $avg->sutotal }}</td>
                <td>{{ $avg->total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="finance-subtitle">Finanzas por veterinario</h4>
    <table class="finance-table">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Ganancia productos</th>
                <th>Ganancia servicios</th>
                <th>Total citas</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data2['finanzas_por_veterinario'] as $avg)
            <tr>
                <td>{{ $avg->nombre }}</td>
                <td>{{ $avg->ganancia_productos }}</td>
                <td>{{ $avg->ganancia_servicios }}</td>
                <td>{{ $avg->total_citas }}</td>
                <td>{{ $avg->total }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu Agenda Ministru do Interior</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            color: #333;
            margin: 20px;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .header h3 {
            margin: 2px 0;
            font-size: 15px;
            text-transform: uppercase;
        }
        .header h4 {
            margin: 2px 0;
            font-size: 13px;
        }
        .header p {
            margin: 2px 0;
            font-size: 10px;
            color: #555;
        }
        .meta-box {
            margin-bottom: 15px;
            padding: 8px;
            background: #f8f9fa;
            border: 1px solid #ddd;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f1f3f5;
            font-weight: bold;
            font-size: 10px;
            text-transform: uppercase;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
            color: #777;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body>

    <div class="no-print" style="margin-bottom: 15px; text-align: right;">
        <button onclick="window.print()" style="padding: 8px 16px; background: #0b3c68; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
            Imprime Relatóriu
        </button>
    </div>

    <div class="header">
        <h3>REPÚBLICA DEMOCRÁTICA DE TIMOR-LESTE</h3>
        <h4>MINISTÉRIO DO INTERIOR</h4>
        <p>GABINETE DO MINISTRO – AGENDA INSTITUSIONÁL</p>
        <h4 style="margin-top: 10px; color: #0b3c68;">RELATÓRIU OFISIÁL ATIVIDADE MINISTRU</h4>
    </div>

    <div class="meta-box">
        <strong>Data Emisaun:</strong> {{ date('d/m/Y H:i:s') }} | 
        <strong>Total Atividade:</strong> {{ $agendas->count() }} rejistu
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">No. Agenda</th>
                <th style="width: 12%;">Data & Oras</th>
                <th style="width: 18%;">Kategoria</th>
                <th style="width: 28%;">Títulu Atividade</th>
                <th style="width: 18%;">Fatin / Lokalizasaun</th>
                <th style="width: 12%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($agendas as $ag)
                <tr>
                    <td style="font-family: monospace; font-weight: bold;">{{ $ag->agenda_number }}</td>
                    <td>{{ $ag->activity_date->format('d/m/Y') }}<br><small>{{ substr($ag->start_time, 0, 5) }}</small></td>
                    <td>{{ $ag->category_name }}</td>
                    <td><strong>{{ $ag->title }}</strong></td>
                    <td>{{ $ag->location }}</td>
                    <td style="text-transform: capitalize;">{{ $ag->status_badge['label'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; color: #777;">La iha dadus atividade ba periodu ne'e.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Ministério do Interior – República Democrática de Timor-Leste</p>
        <p>Dokumentu geradu husi Sistema DB_MI – Gabinete do Ministro.</p>
    </div>

</body>
</html>

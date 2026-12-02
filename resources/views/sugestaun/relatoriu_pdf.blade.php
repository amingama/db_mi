<!DOCTYPE html>
<html lang="tet">
<head>
    <meta charset="UTF-8">
    <title>Relatóriu Estatístiku - Sugestões e Crítica Digital</title>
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
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 9px;
            font-weight: bold;
            border-radius: 3px;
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
        <p>SISTEMA SUGESTÕES E CRÍTICA DIGITAL – PLATAFORMA ANÓNIMA</p>
        <h4 style="margin-top: 10px; color: #0b3c68;">RELATÓRIU ANALÍTIKU NO ESTATÍSTIKU</h4>
    </div>

    <div class="meta-box">
        <strong>Data Emisaun:</strong> {{ date('d/m/Y H:i:s') }} | 
        <strong>Total Rejistu:</strong> {{ $submissions->count() }} submisaun | 
        <strong>Garantia Anonimatu:</strong> Konforme PRD Oficial – Identidade Autor 100% Protejidu
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 12%;">No. Protokolu</th>
                <th style="width: 15%;">Kategoria</th>
                <th style="width: 25%;">Títulu Submisaun</th>
                <th style="width: 20%;">Destinatáriu</th>
                <th style="width: 10%;">Autor</th>
                <th style="width: 8%;">Prioridade</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($submissions as $sub)
                <tr>
                    <td style="font-family: monospace; font-weight: bold;">{{ $sub->protocol_number }}</td>
                    <td>{{ $sub->category_name }}</td>
                    <td>{{ $sub->title }}</td>
                    <td>{{ $sub->recipient_title ?? ucwords(str_replace('_', ' ', $sub->recipient_level)) }}</td>
                    <td><strong>ANÓNIMU</strong></td>
                    <td style="text-transform: capitalize;">{{ $sub->priority }}</td>
                    <td style="text-transform: capitalize;">{{ str_replace('_', ' ', $sub->status) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center; color: #777;">Seidauk iha dadus submisaun.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Ministério do Interior – República Democrática de Timor-Leste</p>
        <p>Documento gerado automaticamente pelo Sistema DB_MI. A identidade dos autores é legalmente anónima.</p>
    </div>

</body>
</html>

<!doctype html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page {
            size: {{ $paper }} {{ $orientation }};
            margin: {{ $margin }};
        }

        html, body {
            background: #ffffff !important;
            color: #000000 !important;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.35;
            margin: 0;
        }

        h1.filaprint-title {
            font-size: 14pt;
            font-weight: 600;
            margin: 0 0 12px 0;
        }

        table.filaprint-table {
            border-collapse: collapse;
            width: 100%;
            table-layout: auto;
        }

        table.filaprint-table thead {
            display: table-header-group;
        }

        table.filaprint-table tfoot {
            display: table-footer-group;
        }

        table.filaprint-table th,
        table.filaprint-table td {
            border-bottom: 1px solid #cccccc;
            padding: 4px 6px;
            text-align: left;
            vertical-align: top;
            page-break-inside: avoid;
        }

        table.filaprint-table th {
            font-weight: 600;
            border-bottom: 2px solid #000000;
        }

        table.filaprint-table tr {
            page-break-inside: avoid;
        }

        .filaprint-align-center { text-align: center; }
        .filaprint-align-end    { text-align: right; }
        .filaprint-align-right  { text-align: right; }

        .filaprint-footer {
            font-size: 9pt;
            color: #444444;
            margin-top: 12px;
        }
    </style>
</head>
<body>
    <h1 class="filaprint-title">{{ $title }}</h1>

    @include('filaprint::table', ['columns' => $columns, 'rows' => $rows])

    @if ($footerView)
        @include($footerView, ['data' => $footerData])
    @endif
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <style>
    @page {
        size: A4;
        margin: 5mm;
    }

    body {
        margin: 0;
        font-family: Arial, sans-serif;
        font-size: 8px;
    }

    table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 2mm;
    }

    td {
        width: 36mm;
        height: 24mm;
        border: 1px solid black;
        text-align: center;
        vertical-align: middle;
        padding: 2px;
    }

    .nama {
        font-weight: bold;
        font-size: 8px;
    }

    .harga {
        font-size: 7px;
    }

    .kode {
        font-size: 6px;
    }
    </style>
</head>
<body>

<table>
@for ($row = 0; $row < 8; $row++)
    <tr>
        @for ($col = 0; $col < 5; $col++)
            @php
                $index = ($row * 5) + $col;
            @endphp

            <td>
                @if (isset($labels[$index]))
                    
                    <!-- NAMA BARANG -->
                    <div class="nama">
                        {{ $labels[$index]->nama }}
                    </div>

                    <!-- BARCODE -->
                    <div>
                        <img src="data:image/png;base64,{{ $labels[$index]->barcode }}" width="80">
                    </div>

                    <!-- KODE BARANG -->
                    <div class="kode">
                        {{ $labels[$index]->id_barang }}
                    </div>

                    <!-- HARGA -->
                    <div class="harga">
                        Rp {{ number_format($labels[$index]->harga, 0, ',', '.') }}
                    </div>

                @endif
            </td>
        @endfor
    </tr>
@endfor
</table>

</body>
</html>
<head>
    <title>barang3</title>
</head>
<body>
    <h1 style="text-align: center;">Daftar Barang</h1>
    <table border="1" align="center">
        <tr>
            <th>Kode Barag</th>
            <th>Nama Barang</th>
            <th>Harga</th>
        </tr>
        @foreach($data as $barang)
        <tr>
            <td>{{ $barang->kode_barang }}</td>
            <td>{{ $barang->nama_barang }}</td>
            <td>{{ $barang->harga }}</td>
        </tr>
        @endforeach
    </table>
    </body>
    </html>
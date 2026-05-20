<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Semua QR Code - Kafe Paaz</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .qr-sheet {
            background: white;
            padding: 20px;
            margin-bottom: 30px;
            border: 1px solid #ddd;
            border-radius: 10px;
        }
        
        .qr-item {
            text-align: center;
            margin-bottom: 20px;
            page-break-inside: avoid;
        }
        
        @media print {
            .no-print {
                display: none !important;
            }
            
            .qr-sheet {
                border: none;
                box-shadow: none;
            }
            
            .page-break {
                page-break-after: always;
            }
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center py-3 no-print">
            <h2>Generate Semua QR Code</h2>
            <div class="btn-group">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Semua
                </button>
                <a href="{{ route('admin.tables.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </div>

        <div class="row">
            @foreach($tables->chunk(4) as $chunk)
            <div class="col-12 qr-sheet page-break">
                <div class="row">
                    @foreach($chunk as $table)
                    <div class="col-md-3 col-6 qr-item">
                        <div class="mb-2">
                            <img src="{{ route('admin.tables.qr-code', $table->id) }}" 
                                 alt="QR Code Meja {{ $table->number }}"
                                 class="img-fluid"
                                 style="max-width: 150px;">
                        </div>
                        <h5 class="mb-1">Meja {{ $table->number }}</h5>
                        <p class="text-muted mb-1">Kapasitas: {{ $table->capacity }} orang</p>
                        <small class="text-muted">
                            Scan untuk memesan di Kafe Paaz
                        </small>
                       <div class="mt-2 no-print">
    <button onclick="handleDownloadQR({{ $table->id }}, '{{ $table->number }}')" 
            class="btn btn-sm btn-outline-primary">
        <i class="fas fa-download"></i> Download
    </button>
</div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endforeach
        </div>

        @if($tables->isEmpty())
        <div class="text-center py-5">
            <i class="fas fa-table fa-3x text-muted mb-3"></i>
            <h5 class="text-muted">Belum Ada Meja</h5>
            <p class="text-muted">Tambahkan meja terlebih dahulu untuk generate QR Code.</p>
            <a href="{{ route('admin.tables.index') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Meja
            </a>
        </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
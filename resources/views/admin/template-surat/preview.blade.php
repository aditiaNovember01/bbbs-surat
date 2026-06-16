<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Preview Template - {{ $templateSurat->jenis_surat }}</title>
    <style>
        body {
            font-family: 'Times New Roman', serif;
            line-height: 1.6;
            margin: 0;
            padding: 20px;
            background: #f4f6f9;
        }
        
        .preview-container {
            background: white;
            padding: 40px;
            margin: 20px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            border-radius: 5px;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
        }
        
        .preview-header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        
        .preview-actions {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            background: white;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .preview-actions .btn {
            margin: 2px;
        }
        
        .template-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .template-info h4 {
            margin-top: 0;
            color: #495057;
        }
        
        .template-info p {
            margin-bottom: 5px;
        }
        
        table {
            border-collapse: collapse;
            width: 100%;
        }
        
        table td {
            padding: 5px 10px;
            border: none;
        }
        
        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        
        @media print {
            .preview-actions, .template-info {
                display: none !important;
            }
            body {
                background: white;
                margin: 0;
                padding: 20px;
            }
            .preview-container {
                box-shadow: none;
                margin: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <!-- Preview Actions -->
    <div class="preview-actions">
        <button onclick="window.print()" class="btn btn-primary btn-sm">
            <i class="fas fa-print"></i> Cetak Preview
        </button>
        <button onclick="window.close()" class="btn btn-secondary btn-sm">
            <i class="fas fa-times"></i> Tutup
        </button>
        <a href="{{ route('admin.template-surat.index') }}" class="btn btn-info btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <!-- Template Info -->
    <div class="template-info">
        <h4><i class="fas fa-info-circle"></i> Informasi Template</h4>
        <p><strong>Jenis Surat:</strong> {{ $templateSurat->jenis_surat }}</p>
        <p><strong>Dibuat Pada:</strong> {{ $templateSurat->dibuat_pada->format('d F Y H:i') }}</p>
        <p><strong>Status:</strong> 
            @php
                $suratCount = \App\Models\Surat::where('jenis_surat', $templateSurat->jenis_surat)->count();
            @endphp
            @if($suratCount > 0)
                <span class="badge badge-success">Digunakan ({{ $suratCount }} surat)</span>
            @else
                <span class="badge badge-warning">Belum digunakan</span>
            @endif
        </p>
    </div>

    <!-- Preview Content -->
    <div class="preview-container">
        <div class="preview-header">
            <h3>Preview Template: {{ $templateSurat->jenis_surat }}</h3>
            <p><em>Dengan data dummy untuk preview</em></p>
        </div>
        
        <div class="preview-content">
            {!! $previewContent !!}
        </div>
    </div>

    <!-- Bootstrap CSS for buttons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    
    <script>
        // Auto focus on print button
        window.onload = function() {
            // Optional: auto print
            // window.print();
        };
    </script>
</body>
</html> 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval UMKM</title>
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
        rel="stylesheet">
</head>
<body class="bg-body-tertiary">
    <main class="container py-5">
        <h1 class="h2 mb-2">Persetujuan UMKM</h1>
        <p class="text-body-secondary mb-4">
            Daftar Calon Mitra Titip Jual (UMKM) Menunggu Persetujuan.
        </p>

        @if (session('status'))
            <div class="alert alert-success">
                {{ session('status') }}
            </div>
        @endif
        
        @if ($pendingUmkm->isEmpty())
            <div class="alert alert-info">
                Tidak ada akun UMKM yang menunggu.
            </div>
        @else
            <div class="card border-0 shadow-sm">
                <div class="table-responsive">
                    <table class="table table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Nama Pemilik</th>
                                <th>Nama Usaha/Brand</th>
                                <th>Email</th>
                                <th>Telepon/WA</th>
                                <th>Tanggal Daftar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pendingUmkm as $umkm)
                                <tr>
                                    <td>{{ $umkm->name }}</td>
                                    <td>{{ $umkm->business_name }}</td>
                                    <td>{{ $umkm->email }}</td>
                                    <td>{{ $umkm->phone ?? '-' }}</td>
                                    <td>{{ $umkm->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="d-flex gap-2">
                                            <form method="POST" action="{{ route('admin.umkm-approvals.approve', $umkm) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-sm">
                                                    Setujui
                                                </button>
                                            </form>

                                            <form method="POST" action="{{ route('admin.umkm-approvals.reject', $umkm) }}">
                                                @csrf
                                                <button type="submit" class="btn btn-outline-danger btn-sm">
                                                    Tolak
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </main>
    
</body>
</html>
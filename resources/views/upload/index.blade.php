<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CSV Import</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="container py-5">

    <!-- Header -->
    <div class="mb-4">
        <h2 class="fw-semibold">CSV Import</h2>
        <p class="text-muted mb-0">Upload CSV files and track Shopify product imports</p>
    </div>

    <!-- Alert -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <!-- Upload Section -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-body">
            <form method="POST" action="{{ route('upload.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="row g-3 align-items-end">
                    <div class="col-md-7">
                        <label class="form-label fw-semibold">CSV File</label>
                        <input type="file" name="csv_file" accept=".csv" class="form-control" required>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            Upload & Import
                        </button>
                    </div>
                </div>

            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <span class="fw-semibold">Import History</span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>File</th>
                        <th>Status</th>
                        <th>Total</th>
                        <th>Success</th>
                        <th>Failed</th>
                        <th>Date</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($uploads as $upload)
                        <tr>
                            <td class="fw-medium">{{ $upload->file_name }}</td>

                            <td>
                                <span class="badge 
                                    bg-{{ 
                                        $upload->status == 'completed' ? 'success' : 
                                        ($upload->status == 'failed' ? 'danger' : 'warning') 
                                    }}">
                                    {{ ucfirst($upload->status) }}
                                </span>
                            </td>

                            <td>{{ $upload->total_products }}</td>

                            <td class="text-success fw-semibold">
                                {{ $upload->success_count }}
                            </td>

                            <td class="text-danger fw-semibold">
                                {{ $upload->failed_count }}
                            </td>

                            <td class="text-muted">
                                {{ $upload->created_at->format('d M Y, h:i A') }}
                            </td>

                            <td class="text-end">
                                <a href="{{ route('upload.show', $upload->id) }}" 
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                No imports found
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

</div>

</body>
</html>
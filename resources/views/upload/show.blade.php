<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Import Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary">

<div class="container py-5">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="mb-1">Import Details</h3>
            <p class="text-muted mb-0">{{ $upload->file_name }}</p>
        </div>

        <a href="{{ route('upload.index') }}" class="btn btn-outline-secondary">
            ← Back
        </a>
    </div>

    <!-- Summary -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <small class="text-muted">Total</small>
                <h5 class="mb-0">{{ $upload->total_products }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <small class="text-success">Success</small>
                <h5 class="mb-0 text-success">{{ $upload->success_count }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <small class="text-danger">Failed</small>
                <h5 class="mb-0 text-danger">{{ $upload->failed_count }}</h5>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 text-center p-3">
                <small class="text-muted">Status</small>
                <h5 class="mb-0">
                    <span class="badge 
                        bg-{{ 
                            $upload->status == 'completed' ? 'success' : 
                            ($upload->status == 'failed' ? 'danger' : 'warning') 
                        }}">
                        {{ ucfirst($upload->status) }}
                    </span>
                </h5>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white fw-semibold">
            Product Import Records
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Handle</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Shopify ID</th>
                        <th>Error</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($importRecords as $record)
                        <tr>
                            <td class="fw-medium">{{ $record->handle }}</td>

                            <td>{{ $record->title }}</td>

                            <td>
                                <span class="badge 
                                    bg-{{ 
                                        $record->status == 'success' ? 'success' : 
                                        ($record->status == 'failed' ? 'danger' : 'warning') 
                                    }}">
                                    {{ ucfirst($record->status) }}
                                </span>
                            </td>

                            <td>
                                {{ $record->shopify_product_id ?? '-' }}
                            </td>

                            <td class="text-danger small">
                                {{ $record->error_message ?? '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No records found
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
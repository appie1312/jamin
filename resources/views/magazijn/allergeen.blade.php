<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Allergenen Product</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center align-text-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card main-card">
                <div class="header-bar">
                    <h2 class="mb-1 fw-bold ">Overzicht Allergenen</h2>

                </div>

                <div class="card-body">
                    <div class="product-info mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Product naam:</strong> {{ $product->Naam }}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Barcode:</strong> {{ $product->Barcode }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Naam</th>
                                    <th>Omschrijving</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($allergenen as $allergeen)
                                    <tr>
                                        <td>{{ $allergeen->Naam }}</td>
                                        <td>{{ $allergeen->Omschrijving }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="2" class="text-center text-muted">Geen allergenen gevonden voor dit product.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <a href="{{ route('magazijn.index') }}" class="btn btn-secondary mt-3">
                        Terug naar magazijn
                    </a>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

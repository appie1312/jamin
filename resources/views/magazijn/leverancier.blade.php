<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leverancier Info</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body>
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card">
                <div class="card-header">
                    <h1 class="mb-0">LeveringsInformatie</h1>
                    <p>Naam Leverancier: {{ $leveranties[0]->LeverancierNaam ?? '-' }}</p>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-dark">
                                <tr>
                                    <th>Leverancier Naam</th>
                                    <th>Product Naam</th>
                                    <th>Datum Laatste Levering</th>
                                    <th>Aantal</th>
                                    <th>Datum Eerstvolgende Levering</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leveranties as $leverantie)
                                    <tr>
                                        <td>{{ $leverantie->LeverancierNaam }}</td>
                                        <td>{{ $leverantie->ProductNaam }}</td>
                                        <td>{{ $leverantie->DatumLevering }}</td>
                                        <td>{{ $leverantie->Aantal }}</td>
                                        <td>{{ $leverantie->DatumEerstVolgendeLevering ?? '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Geen leveranties gevonden.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                                        <a href="{{ route('magazijn.index') }}" class="btn btn-secondary mt-3">
                        Terug naar magazijn
                    </a>
                </div> <!-- card-body -->
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

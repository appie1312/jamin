<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Magazijn</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="row justify-content-center align-text-center">
        <div class="col-lg-10 col-xl-9">
            <div class="card main-card shadow-lg border-0 rounded-4 p-4">
                <div class="header-bar">
                    <h1 class="ms-3 fw-bold">Overzicht Magazijn</h1>
                    <p class="ms-4 fs-5">Overzicht van alle artikelen in het magazijn</p>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-hover align-middle text-center">
                            <thead class="table-secondary">
                                <tr>
                                    <th>Barcode</th>
                                    <th>Naam</th>
                                    <th>Verpakkingseenheid</th>
                                    <th>Aantal aanwezig</th>
                                    <th>Allergenen Info</th>
                                    <th>Leverantie Info</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($rows as $row)
                                    <tr>
                                        <td>{{ $row->Barcode }}</td>
                                        <td>{{ $row->Naam }}</td>
                                        <td>{{ number_format($row->VerpakkingsEenheid, 2, ',', '.') }}</td>
                                        <td>{{ $row->AantalAanwezig ?? 0 }}</td>
                                        <td>
                                            <!-- Knop die de SP sp_GetAllergeenById oproept via route of modal -->
                                            <a href="{{ route('magazijn.allergeen', ['id' => $row->Id]) }}"
                                               class="btn btn-outline-info btn-sm ">
                                                <i class="bi bi-eye"></i> Bekijk
                                            </a>
                                        </td>
                                        <td>
                                            <!-- Knop die de SP sp_GetLeverancierInfo oproept via route of modal -->
                                            <a href="{{ route('magazijn.leverancier', ['id' => $row->Id]) }}"
                                               class="btn btn-outline-secondary btn-sm">
                                                <i class="bi bi-truck"></i> Bekijk
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">Geen artikelen gevonden.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

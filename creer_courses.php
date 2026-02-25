<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enregistrement de course</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h1 class="h3 mb-0">Enregistrer une course</h1>
                    </div>
                    
                    <div class="card-body">
                        <form action="traitement.php" method="post" enctype="multipart/form-data">
                            <!-- Point de départ -->
                            <div class="mb-3">
                                <label for="point_depart" class="form-label">Point de départ :</label>
                                <input type="text" class="form-control" id="point_depart" name="point_depart" placeholder="Entrez le point de départ">
                            </div>

                            <!-- Point d'arrivée -->
                            <div class="mb-3">
                                <label for="point_arrive" class="form-label">Point d'arrivée :</label>
                                <input type="text" class="form-control" id="point_arrive" name="point_arrive" placeholder="Entrez le point d'arrivée">
                            </div>

                            <!-- Date et heure -->
                            <div class="mb-3">
                                <label for="date_heure" class="form-label">Date et heure :</label>
                                <input type="date" class="form-control" id="date_heure" name="date_heure">
                            </div>

                            <!-- Statut -->
                            <div class="mb-3">
                                <label for="statut" class="form-label">Statut :</label>
                                <select class="form-select" id="statut" name="statut">
                                    <option value="en_attente">En attente</option>
                                    <option value="termine">Terminé</option>
                                </select>
                            </div>

                            <!-- Image -->
                            <div class="mb-4">
                                <label for="image_vehicule" class="form-label">Image du véhicule :</label>
                                <input type="file" class="form-control" id="image_vehicule" name="image_vehicule" accept="image/*">
                            </div>

                            <!-- Bouton d'envoi -->
                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg" name="btn">
                                    Enregistrer la course
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (optionnel, pour certains composants) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
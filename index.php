<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>CV Builder</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.sticky-top { top: 20px; }</style>
</head>

<!-- Colonne de gauche -->

<body class="bg-light">
  <div class="container text-center bg-white p-4 my-4 shadow-lg rounded-4">
    <div class="row">
      <div class="col-md-5">

        <!-- Information Générales -->
        
        <p class="text-start text-uppercase fw-bold">Information Générales</p>
        <div class="mb-3"><input type="text" class="form-control input-nom" placeholder="Nom"></div>
        <div class="mb-3"><input type="text" class="form-control input-prenom" placeholder="Prénom"></div>
        <div class="mb-3"><input type="text" class="form-control input-profession" placeholder="Profession"></div>
        <div class="mb-3"><textarea class="form-control input-description" rows="3" placeholder="Description"></textarea></div>
        
        <hr />

        <!-- Compétences -->
        
        <p class="text-start fw-bold">Compétences</p>
        <div class="mb-3">
          <div class="input-group mb-2">
            <input type="text" class="form-control tag-input" placeholder="Exemples : HTML, CSS, JavaScript">
            <button class="btn btn-outline-primary add-tag-btn" type="button">Ajouter</button>
          </div>
          <div class="text-start tags-container"></div>
        </div>

        <hr />
        
        <!-- Expériences -->
        
        <p class="text-start text-uppercase fw-bold">Expériences</p>
        <div id="exp-list">
          <div class="experience-item border p-3 mb-3 rounded shadow-sm text-start">
            <div class="mb-3"><input type="text" class="form-control input-poste" placeholder="Poste"></div>
            <div class="mb-3"><input type="text" class="form-control input-entreprise" placeholder="Entreprise"></div>
            <div class="row">
              <div class="col"><div class="mb-3"><label class="form-label">Début</label><input type="date" class="form-control input-date-debut-entreprise"></div></div>
              <div class="col"><div class="mb-3"><label class="form-label">Fin</label><input type="date" class="form-control input-date-fin-entreprise"></div></div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input check-present-ex" type="checkbox">
              <label class="form-check-label">En cours</label>
            </div>
            <div class="mb-3"><textarea class="form-control input-description-experience" rows="2" placeholder="Description du poste"></textarea></div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-exp">Supprimer</button>
          </div>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm mb-3 add-exp-btn">Ajouter une expérience</button>

        <hr />

        <!-- Formations -->

        <p class="text-start text-uppercase fw-bold">Formations</p>
        <div id="form-list">
          <div class="formation-item border p-3 mb-3 rounded shadow-sm text-start">
            <div class="mb-3"><input type="text" class="form-control input-diplome" placeholder="Intitulé du diplome"></div>
            <div class="mb-3"><input type="text" class="form-control input-ecole" placeholder="Nom de l'établissement"></div>
            <div class="row">
              <div class="col"><div class="mb-3"><label class="form-label">Début</label><input type="date" class="form-control input-date-debut-ecole"></div></div>
              <div class="col"><div class="mb-3"><label class="form-label">Fin</label><input type="date" class="form-control input-date-fin-ecole"></div></div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input check-present-form" type="checkbox">
              <label class="form-check-label">En cours</label>
            </div>
            <div class="mb-3"><textarea class="form-control input-description-formation" rows="2" placeholder="Description de la formation"></textarea></div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-form">Supprimer</button>
          </div>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm mb-3 add-form-btn">Ajouter une formation</button>

        <hr />

        <!-- Boutons -->

        <button type="button" class="btn btn-success mt-3 download-pdf-btn">Télécharger en PDF</button>
        <button type="button" class="btn btn-danger mt-3 ms-2 reset-btn">Réinitialiser</button>
      </div>


      <!-- Aperçu du CV -->

      <div class="col-md-7">
        <div class="card sticky-top cv-preview-container">
          <div class="row g-0" style="min-height: 400px;">
            <div class="col-md-4 bg-primary text-white p-3 text-start">
              <h2 class="fs-4"><span class="cv-nom">Nom</span> <span class="cv-prenom">Prénom</span></h2>
              <p class="cv-profession fs-6">Profession</p>
              <h5 class="fs-6 mt-4">Compétences</h5>
              <hr class="border-white m-0" />
              <div class="cv-competences mt-1"></div>
            </div>
            <div class="col-md-8 p-3 text-start">
              <h5 class="fs-6 text-primary text-uppercase fw-semibold">Profil</h5>
              <hr class="mb-1" />
              <p class="fs-6 cv-description">Description...</p>
              <h5 class="fs-6 text-primary text-uppercase fw-semibold mt-4">Expériences</h5>
              <hr class="mb-1" />
              <div class="cv-experiences"></div>
              <h5 class="fs-6 text-primary text-uppercase fw-semibold mt-4">Formations</h5>
              <hr class="mb-1" />
              <div class="cv-formations"></div>
            </div>
          </div>
        </div>
      </div>

      
    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  <script src="./script.js"></script>
</body>
</html>
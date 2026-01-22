<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Générateur de CV</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
  .sticky-top {
  top: 20px;
  }
  </style>
</head>

<body class="bg-light">
  <div class="container text-center">
    <div class="row">
      <div class="col-md-5 mb-4 bg-white p-4 my-4 shadow-lg rounded-4">
        <form id="cvForm" method="post" action="export.php">

        <p class="text-start text-uppercase fw-bold">Information Générales</p>
        <label class="text-start visually-hidden" for="nom">Nom :</label>
        <div class="mb-3"><input type="text" class="form-control input-nom" placeholder="Nom" name="nom" maxlength="50" required></div>
        <label class="text-start visually-hidden" for="prenom">Prénom :</label>
        <div class="mb-3"><input type="text" class="form-control input-prenom" placeholder="Prénom" name="prenom" maxlength="50" required></div>
        <label class="text-start visually-hidden" for="profession">Profession :</label>
        <div class="mb-3"><input type="text" class="form-control input-profession" placeholder="Profession" maxlength="100" required></div>
        <label class="text-start visually-hidden" for="description">Description :</label>
        <div class="mb-3"><textarea class="form-control input-description" rows="3" placeholder="Description" maxlength="500" required></textarea></div>
        
        <hr />

        <p class="text-start text-uppercase fw-bold">Contact</p>
        <label class="text-start visually-hidden" for="email">Email :</label>
        <div class="mb-3"><input type="email" class="form-control input-mail" placeholder="Email" maxlength="100" required></div>
        <label class="text-start visually-hidden" for="phone">Téléphone :</label>
        <div class="mb-3"><input type="tel" class="form-control input-tel" placeholder="Téléphone" maxlength="20" required></div>
        <label class="text-start visually-hidden" for="city">Ville :</label>
        <div class="mb-3"><input type="text" class="form-control input-ville" placeholder="Ville" maxlength="50" required></div>

        <hr />

        <p class="text-start fw-bold">Compétences</p>
        <div class="mb-3">
          <div class="input-group mb-2">
            <label class="text-start visually-hidden" for="competences">Compétences :</label>
            <input type="text" class="form-control rounded-start tag-input" placeholder="Exemples : HTML, CSS, JavaScript" maxlength="20">
            <button class="btn btn-outline-primary add-tag-btn" type="button">Ajouter</button>
          </div>
          <div class="text-start tags-container"></div>
        </div>

        <hr />
        
        <p class="text-start text-uppercase fw-bold">Expériences</p>
        <div id="exp-list">
          <div class="experience-item border p-3 mb-3 rounded shadow-sm text-start">
            <label class="text-start visually-hidden" for="poste">Poste :</label>
            <div class="mb-3"><input type="text" class="form-control input-poste" placeholder="Poste" maxlength="100" required></div>
            <label class="text-start visually-hidden" for="entreprise">Entreprise :</label>
            <div class="mb-3"><input type="text" class="form-control input-entreprise" placeholder="Entreprise" maxlength="100" required></div>
            <div class="row">
              <label class="text-start visually-hidden" for="date">Date de début et de fin :</label>
              <div class="col"><div class="mb-3"><input type="date" class="form-control input-date-debut-entreprise" required></div></div>
              <div class="col"><div class="mb-3"><input type="date" class="form-control input-date-fin-entreprise" required></div></div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input check-present-ex" type="checkbox">
              <label class="form-check-label">En cours</label>
            </div>
            <label class="text-start visually-hidden" for="description-experience">Description du poste :</label>
            <div class="mb-3"><textarea class="form-control input-description-experience" rows="2" placeholder="Description du poste" maxlength="500" required></textarea></div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-exp">Supprimer</button>
          </div>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm mb-3 add-exp-btn">Ajouter une expérience</button>

        <hr />

        <p class="text-start text-uppercase fw-bold">Formations</p>
        <div id="form-list">
          <div class="formation-item border p-3 mb-3 rounded shadow-sm text-start">
            <label class="text-start visually-hidden" for="diplome">Diplôme :</label>
            <div class="mb-3"><input type="text" class="form-control input-diplome" placeholder="Intitulé du diplome" maxlength="150" required></div>
            <label class="text-start visually-hidden" for="ecole">Établissement :</label>
            <div class="mb-3"><input type="text" class="form-control input-ecole" placeholder="Nom de l'établissement" maxlength="150" required></div>
            <div class="row">
              <label class="text-start visually-hidden" for="date">Date de début et de fin :</label>
              <div class="col"><div class="mb-3"><input type="date" class="form-control input-date-debut-ecole" required></div></div>
              <div class="col"><div class="mb-3"><input type="date" class="form-control input-date-fin-ecole" required></div></div>
            </div>
            <div class="form-check mb-3">
              <input class="form-check-input check-present-form" type="checkbox">
              <label class="form-check-label">En cours</label>
            </div>
            <label class="text-start visually-hidden" for="description-formation">Description de la formation :</label>
            <div class="mb-3"><textarea class="form-control input-description-formation" rows="2" placeholder="Description de la formation" maxlength="500" required></textarea></div>
            <button type="button" class="btn btn-sm btn-outline-danger remove-form">Supprimer</button>
          </div>
        </div>
        <button type="button" class="btn btn-outline-primary btn-sm mb-3 add-form-btn">Ajouter une formation</button>

        <hr />

        <button type="button" class="btn btn-success mt-3 download-pdf-btn">Télécharger en PDF</button>
        <button type="button" class="btn btn-danger mt-3 ms-2 reset-btn">Réinitialiser</button>
      </form>
      </div>


      <div class="col-md-7 ">
        <div class="card rounded-0 sticky-top cv-preview-container">
          <div class="row g-0" style="min-height: 400px;">
            <div class="col-md-4 bg-primary text-white p-3 text-start">
              <h2 class="fs-4"><span class="cv-nom">Nom</span> <span class="cv-prenom">Prénom</span></h2>
              <p class="cv-profession fs-6">Profession</p>
              
              <h5 class="fs-6 mt-4">Contact</h5>
              <hr class="border-white m-0" />
              <div class="cv-contact mt-2" style="font-size: 0.85em;">
                <div class="cv-mail"></div>
                <div class="cv-tel"></div>
                <div class="cv-ville"></div>
              </div>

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
  <script src="./js/script.js"></script>
</body>
</html>
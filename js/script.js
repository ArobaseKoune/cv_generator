document.addEventListener("DOMContentLoaded", () => {
    const $ = (sel) => document.querySelector(sel);

    // Permet de changer le format de la date
    const formatDate = (dateStr) => {
        if (!dateStr) return "";
        const parts = dateStr.split("-");
        return parts.length === 3 ? `${parts[2]}/${parts[1]}/${parts[0]}` : dateStr;
    };

    // Mise a Jour de l'aperçu du CV en temps réel
    const updateGeneral = () => {
        $(".cv-nom").textContent = $(".input-nom").value || "Nom";
        $(".cv-prenom").textContent = $(".input-prenom").value || "Prénom";
        $(".cv-profession").textContent = $(".input-profession").value || "Profession";
        $(".cv-description").textContent = $(".input-description").value || "Description...";
        
        // Mise à jour de la section Contact avec icônes
        const mail = $(".input-mail").value;
        const tel = $(".input-tel").value;
        const ville = $(".input-ville").value;

        // Le titre du contact s'affiche seulement si le texte existe
        $(".cv-mail").innerHTML = mail ? `<strong>Email :</strong> ${mail}` : "";
        $(".cv-tel").innerHTML = tel ? `<strong>Tél :</strong> ${tel}` : "";
        $(".cv-ville").innerHTML = ville ? `<strong>Ville :</strong> ${ville}` : "";
    };

    // Section Expériences
    const updateExperience = () => {
        let html = "";
        // Récupère les éléments d'expérience
        document.querySelectorAll(".experience-item").forEach((item) => {
            const poste = item.querySelector(".input-poste").value || "";
            const entreprise = item.querySelector(".input-entreprise").value || "";
            const debut = formatDate(item.querySelector(".input-date-debut-entreprise").value);
            const isPresent = item.querySelector(".check-present-ex").checked;
            const finInput = item.querySelector(".input-date-fin-entreprise");

            // Désactive la deuxième date si "En cours" est coché
            finInput.disabled = isPresent;
            const fin = isPresent ? "En cours" : formatDate(finInput.value);
            const desc = item.querySelector(".input-description-experience").value || "";

            // Vérifie et met ou non le point unicode ou le - entre les dates
            let details = entreprise;
            if (debut || (fin && fin !== "")) {
                if (details) details += " • ";
                details += (debut && fin) ? `${debut} - ${fin}` : (debut || fin);
            }

            // Si un des champs est rempli, une expérience est rajoutée
            if (poste || details || desc) {
                html += `
                <div class="mb-3">
                <strong>${poste}</strong><br>
                <small class="text-secondary">${details}</small>
                <p class="mb-0">${desc}</p>
                </div>`;
            }
        });
        $(".cv-experiences").innerHTML = html;
    };

    const updateFormation = () => {
        let html = "";
        // Récupère les éléments de formation
        document.querySelectorAll(".formation-item").forEach((item) => {
            const diplome = item.querySelector(".input-diplome").value || "";
            const ecole = item.querySelector(".input-ecole").value || "";
            const debut = formatDate(item.querySelector(".input-date-debut-ecole").value);
            const isPresent = item.querySelector(".check-present-form").checked;
            const finInput = item.querySelector(".input-date-fin-ecole");

            // Désactive la deuxième date si "En cours" est coché
            finInput.disabled = isPresent;
            const fin = isPresent ? "En cours" : formatDate(finInput.value);
            const desc = item.querySelector(".input-description-formation").value || "";

            // Vérifie et met ou non le point unicode ou le - entre les dates
            let details = ecole;
            if (debut || (fin && fin !== "")) {
                if (details) details += " • ";
                details += (debut && fin) ? `${debut} - ${fin}` : (debut || fin);
            }

            // Si un des champs est rempli, une formation est rajoutée
            if (diplome || details || desc) {
                html += `
                <div class="mb-3">
                    <strong>${diplome}</strong><br>
                    <small class="text-secondary">${details}</small>
                    <p class="mb-0">${desc}</p>
                </div>`;
            }
        });
        $(".cv-formations").innerHTML = html;
    };

    // Ajout d'un tag dans la section Compétences
    const addTag = () => {
        const val = $(".tag-input").value.trim();
        if (!val) return;

        // Récupère le tag et créer un badge cliquable pour le supprimer
        const badge = document.createElement("span");
        badge.className = "badge bg-info me-1 mb-1";
        badge.textContent = `${val} ×`;
        badge.style.cursor = "pointer";

        // Crée le même tag dans l'aperçu du CV
        const cvBadge = document.createElement("span");
        cvBadge.className = "badge bg-light text-black me-1 mb-1";
        cvBadge.textContent = val;

        // Ajoute les badges dans les deux sections
        $(".tags-container").appendChild(badge);
        $(".cv-competences").appendChild(cvBadge);

        badge.onclick = () => { badge.remove(); cvBadge.remove(); };
        $(".tag-input").value = "";
    };

    // Récupère les inputs en temps réel
    document.addEventListener("input", (e) => {
        if (e.target.closest(".experience-item")) updateExperience();
        if (e.target.closest(".formation-item")) updateFormation();
        if (e.target.matches(".input-nom, .input-prenom, .input-profession, .input-description, .input-mail, .input-tel, .input-ville")) updateGeneral();
    });

    document.addEventListener("click", (e) => {
        // Clone une experience quand on appuie sur le bouton
        if (e.target.classList.contains("add-exp-btn")) {
            const clone = $(".experience-item").cloneNode(true);
            clone.querySelectorAll("input, textarea").forEach(el => { el.value = ""; el.disabled = false; el.checked = false; });
            $("#exp-list").appendChild(clone);
            updateExperience();
        }

        // Clone une formation quand on appuie sur le bouton
        if (e.target.classList.contains("add-form-btn")) {
            const clone = $(".formation-item").cloneNode(true);
            clone.querySelectorAll("input, textarea").forEach(el => { el.value = ""; el.disabled = false; el.checked = false; });
            $("#form-list").appendChild(clone);
            updateFormation();
        }

        // Supprime une expérience quand on appuie sur le bouton
        if (e.target.classList.contains("remove-exp")) {
            if (document.querySelectorAll(".experience-item").length > 1) {
                e.target.closest(".experience-item").remove();
                updateExperience();
            }
        }

        // Supprime une formation quand on appuie sur le bouton
        if (e.target.classList.contains("remove-form")) {
            if (document.querySelectorAll(".formation-item").length > 1) {
                e.target.closest(".formation-item").remove();
                updateFormation();
            }
        }

        // Checkbox "En cours"
        if (e.target.type === "checkbox") {
            updateExperience();
            updateFormation();
        }
    });

    // Ajout de tag au clic ou en appuyant sur Entrée
    $(".add-tag-btn").onclick = addTag;
    $(".tag-input").onkeydown = (e) => { if (e.key === "Enter") { e.preventDefault(); addTag(); } };


    // Télécharge le PDF quand on appuie sur le boutton
    $(".download-pdf-btn").onclick = () => {
        // Valide les champs required
        const form = $("#cvForm");
        if (!form.checkValidity()) {
            alert("Veuillez remplir tous les champs obligatoires !");
            form.reportValidity();
            return;
        }
        
        const pdfForm = document.createElement("form");
        pdfForm.method = "POST";
        pdfForm.action = "export.php";
        const input = document.createElement("input");
        input.type = "hidden";
        input.name = "cvhtml";
        input.value = $(".cv-preview-container").innerHTML;
        pdfForm.appendChild(input);
        document.body.appendChild(pdfForm);
        pdfForm.submit();
        document.body.removeChild(pdfForm);
    }

    // Réinitialiser la page quand on appuie sur le bouton
    $(".reset-btn").onclick = () => { if (confirm("Réinitialiser tout ?")) location.reload(); };
});
const API_URL = "http://localhost:8000/Controller/CoursController.php";
const toastContainer = document.querySelector("#toast-container");
const coursFormSection = document.querySelector("#cours-form-section");
const coursForm = document.querySelector("#form-cours");
const coursTableBody = document.querySelector("#table-cours-body");
const coursSubmitButton = document.querySelector("#save-cours-button");

let cours = [];

function showToast(message, isError = false) {
  const toast = document.createElement("div");
  toast.className = [
    "rounded-lg px-4 py-3 text-white shadow-lg",
    isError ? "bg-red-600" : "bg-green-600",
  ].join(" ");
  toast.setAttribute("role", isError ? "alert" : "status");
  toast.textContent = message;
  toastContainer.append(toast);
  window.setTimeout(() => toast.remove(), 4000);
}

async function request(action, data) {
  const url = new URL(API_URL, window.location.href);
  url.searchParams.set("action", action);

  const response = await fetch(url, {
    method: data === undefined ? "GET" : "POST",
    headers: data === undefined ? {} : { "Content-Type": "application/json" },
    body: data === undefined ? undefined : JSON.stringify(data),
  });

  let result;
  try {
    result = await response.json();
  } catch {
    throw new Error("La réponse du serveur n'est pas un JSON valide.");
  }

  if (!response.ok || result.success !== true) {
    throw new Error(result.message || `Erreur serveur (${response.status}).`);
  }

  return result.data;
}

function setView(viewName) {
  const titles = {
    cours: "Gestion des cours",
  };
  if (!Object.hasOwn(titles, viewName)) {
    viewName = "cours";
  }

  for (const section of document.querySelectorAll(".page-view")) {
    section.classList.toggle("hidden", section.id !== `view-${viewName}`);
  }
  for (const link of document.querySelectorAll(".nav-link")) {
    const active = link.dataset.view === viewName;
    link.classList.toggle("bg-primary-600", active);
    link.classList.toggle("text-white", active);
    link.classList.toggle("font-medium", active);
    link.classList.toggle("text-gray-400", !active);
    if (active) {
      link.setAttribute("aria-current", "page");
    } else {
      link.removeAttribute("aria-current");
    }
  }
  document.querySelector("#page-title").textContent = titles[viewName];
}

document.querySelectorAll(".nav-link").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();
    const viewName = link.dataset.view;
    setView(viewName);
    window.history.replaceState(null, "", `#${viewName}`);
  });
});

function resetCoursForm() {
  coursForm.reset();
  document.querySelector("#cours-form-title").textContent = "Ajouter un cours";
  coursSubmitButton.textContent = "Enregistrer";
}

function addCell(row, value, className = "p-4 text-sm text-gray-700") {
  const cell = document.createElement("td");
  cell.className = className;
  cell.textContent = String(value ?? "");
  row.append(cell);
  return cell;
}

function renderCours() {
  coursTableBody.replaceChildren();

  if (cours.length === 0) {
    const row = document.createElement("tr");
    const cell = addCell(row, "Aucun cours enregistré.", "p-4 text-center text-gray-500");
    cell.colSpan = 3;
    coursTableBody.append(row);
  }

  for (const item of cours) {
    const row = document.createElement("tr");
    addCell(row, item.id_cours);
    addCell(row, item.titre);
    addCell(row, item.description);
    coursTableBody.append(row);
  }

}

async function loadCours() {
  const data = await request("list");
  if (!Array.isArray(data)) {
    throw new Error("Le serveur a retourné une liste de cours invalide.");
  }
  cours = data;
  renderCours();
}

function populateSelect(select, items, getValue, getLabel, emptyMessage) {
  select.replaceChildren();

  const placeholder = document.createElement("option");
  placeholder.value = "";
  placeholder.textContent = emptyMessage;
  placeholder.disabled = true;
  placeholder.selected = true;
  select.append(placeholder);

  for (const item of items) {
    const option = document.createElement("option");
    option.value = String(getValue(item));
    option.textContent = getLabel(item);
    select.append(option);
  }

  select.disabled = items.length === 0;
}

async function loadFormOptions() {
  const data = await request("form-options");
  if (!Array.isArray(data.formateurs) || !Array.isArray(data.matieres)) {
    throw new Error("Le serveur a retourné des options de formulaire invalides.");
  }

  populateSelect(
    document.querySelector("#cours-formateur"),
    data.formateurs,
    (formateur) => formateur.id_formateur,
    (formateur) => `${formateur.prenom} ${formateur.nom}`,
    data.formateurs.length ? "Choisir un formateur" : "Aucun formateur disponible"
  );
  populateSelect(
    document.querySelector("#cours-matiere"),
    data.matieres,
    (matiere) => matiere.id_matiere,
    (matiere) => matiere.nom_matiere,
    data.matieres.length ? "Choisir une matière" : "Aucune matière disponible"
  );
}

document.querySelector("#btn-show-cours-form").addEventListener("click", () => {
  resetCoursForm();
  coursFormSection.classList.remove("hidden");
  document.querySelector("#titre").focus();
});

document.querySelector("#btn-cancel-cours-form").addEventListener("click", () => {
  resetCoursForm();
  coursFormSection.classList.add("hidden");
});

coursForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  coursSubmitButton.disabled = true;

  const data = {
    titre: document.querySelector("#titre").value,
    description: document.querySelector("#cours-description").value,
    duree: Number(document.querySelector("#cours-duree").value),
    id_formateur: Number(document.querySelector("#cours-formateur").value),
    id_matiere: Number(document.querySelector("#cours-matiere").value),
  };

  try {
    await request("create", data);
    await loadCours();
    resetCoursForm();
    coursFormSection.classList.add("hidden");
    showToast("Cours ajouté avec succès.");
  } catch (error) {
    showToast(error.message, true);
  } finally {
    coursSubmitButton.disabled = false;
  }
});

const initialView = window.location.hash.slice(1);
setView(initialView || "cours");
Promise.all([loadCours(), loadFormOptions()]).catch((error) => showToast(error.message, true));

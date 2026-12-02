const API_URL = "../backend/API/api.php";
const toastContainer = document.querySelector("#toast-container");

const matiereFormSection = document.querySelector("#section-form");
const matiereForm = document.querySelector("#form-matiere");
const matiereTableBody = document.querySelector("#table-matiere-body");
const matiereSubmitButton = document.querySelector("#enregister");

const coursFormSection = document.querySelector("#cours-form-section");
const coursForm = document.querySelector("#form-cours");
const coursTableBody = document.querySelector("#table-cours-body");
const coursSubmitButton = document.querySelector("#save-cours-button");

let matieres = [];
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

async function request(resource, { method = "GET", id, data } = {}) {
  const url = new URL(API_URL, window.location.href);
  url.searchParams.set("resource", resource);
  if (id !== undefined && id !== "") {
    url.searchParams.set(resource === "cours" ? "id_cours" : "id_matiere", id);
  }

  const response = await fetch(url, {
    method,
    headers: data === undefined ? {} : { "Content-Type": "application/json" },
    body: data === undefined ? undefined : JSON.stringify(data),
  });

  let result;
  try {
    result = await response.json();
  } catch {
    throw new Error("La réponse du serveur n'est pas un JSON valide.");
  }
  if (!response.ok) {
    throw new Error(result.error?.message || `Erreur serveur (${response.status}).`);
  }
  return result.data;
}

function setView(viewName) {
  const titles = {
    dashboard: "Tableau de bord",
    cours: "Gestion des cours",
    matieres: "Gestion des matières",
  };
  if (!Object.hasOwn(titles, viewName)) {
    viewName = "matieres";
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
    link.setAttribute("aria-current", active ? "page" : "false");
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

function resetMatiereForm() {
  matiereForm.reset();
  document.querySelector("#id_matiere").value = "";
  document.querySelector("#form-title").textContent = "Ajouter une Matiere";
  matiereSubmitButton.textContent = "Enregistrer";
}

function resetCoursForm() {
  coursForm.reset();
  document.querySelector("#id_cours").value = "";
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

function renderMatieres() {
  matiereTableBody.replaceChildren();
  const coursMatiereSelect = document.querySelector("#cours-id-matiere");
  coursMatiereSelect.replaceChildren(new Option("Choisir une matière", ""));

  if (matieres.length === 0) {
    const row = document.createElement("tr");
    const cell = addCell(row, "Aucune matière enregistrée.", "p-4 text-center text-gray-500");
    cell.colSpan = 3;
    matiereTableBody.append(row);
  }

  for (const matiere of matieres) {
    coursMatiereSelect.add(new Option(matiere.nom_matiere, matiere.id_matiere));

    const row = document.createElement("tr");
    addCell(row, matiere.id_matiere);
    addCell(row, matiere.nom_matiere);
    addCell(row, matiere.description || "");
    matiereTableBody.append(row);
  }
}

function renderCours() {
  coursTableBody.replaceChildren();
  const matiereNames = new Map(
    matieres.map((matiere) => [String(matiere.id_matiere), matiere.nom_matiere])
  );

  if (cours.length === 0) {
    const row = document.createElement("tr");
    const cell = addCell(row, "Aucun cours enregistré.", "p-4 text-center text-gray-500");
    cell.colSpan = 5;
    coursTableBody.append(row);
  }

  for (const item of cours) {
    const row = document.createElement("tr");
    addCell(row, item.id_cours);
    addCell(row, item.titre);
    addCell(row, item.duree);
    addCell(row, item.id_formateur);
    addCell(
      row,
      matiereNames.get(String(item.id_matiere)) || `Matière ${item.id_matiere}`
    );
    coursTableBody.append(row);
  }

  document.querySelector("#dashboard-cours-count").textContent = String(cours.length);
  document.querySelector("#dashboard-matieres-count").textContent = String(matieres.length);
  renderRecentCours(matiereNames);
}

function renderRecentCours(matiereNames) {
  const container = document.querySelector("#dashboard-recent-cours");
  container.replaceChildren();
  const recentCours = cours.slice(0, 5);

  if (recentCours.length === 0) {
    const emptyMessage = document.createElement("p");
    emptyMessage.className = "text-sm text-gray-500";
    emptyMessage.textContent = "Aucun cours enregistré.";
    container.append(emptyMessage);
    return;
  }

  for (const item of recentCours) {
    const row = document.createElement("div");
    row.className = "flex flex-wrap justify-between gap-2 py-3 text-sm";
    const title = document.createElement("span");
    const subject = document.createElement("span");
    title.className = "font-medium text-gray-800";
    subject.className = "text-gray-500";
    title.textContent = item.titre;
    subject.textContent =
      matiereNames.get(String(item.id_matiere)) || `Matière ${item.id_matiere}`;
    row.append(title, subject);
    container.append(row);
  }
}

async function loadData() {
  [cours, matieres] = await Promise.all([
    request("cours"),
    request("matieres"),
  ]);
  renderMatieres();
  renderCours();
}

document.querySelector("#btn-show-form").addEventListener("click", () => {
  resetMatiereForm();
  matiereFormSection.classList.remove("hidden");
  document.querySelector("#nom").focus();
});

document.querySelector("#btn-cancel-form").addEventListener("click", () => {
  resetMatiereForm();
  matiereFormSection.classList.add("hidden");
});

matiereForm.addEventListener("submit", async (event) => {
  event.preventDefault();
  matiereSubmitButton.disabled = true;

  const id = document.querySelector("#id_matiere").value;
  const data = {
    nom_matiere: document.querySelector("#nom").value,
    description: document.querySelector("#description").value,
  };

  try {
    await request("matieres", { method: id ? "PUT" : "POST", id: id || undefined, data });
    await loadData();
    resetMatiereForm();
    matiereFormSection.classList.add("hidden");
    showToast(id ? "Matière modifiée avec succès." : "Matière ajoutée avec succès.");
  } catch (error) {
    showToast(error.message, true);
  } finally {
    matiereSubmitButton.disabled = false;
  }
});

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

  const id = document.querySelector("#id_cours").value;
  const data = {
    titre: document.querySelector("#titre").value,
    description: document.querySelector("#cours-description").value,
    duree: document.querySelector("#duree").value,
    id_formateur: document.querySelector("#id_formateur").value,
    id_matiere: document.querySelector("#cours-id-matiere").value,
  };

  try {
    await request("cours", { method: id ? "PUT" : "POST", id: id || undefined, data });
    await loadData();
    resetCoursForm();
    coursFormSection.classList.add("hidden");
    showToast(id ? "Cours modifié avec succès." : "Cours ajouté avec succès.");
  } catch (error) {
    showToast(error.message, true);
  } finally {
    coursSubmitButton.disabled = false;
  }
});

const initialView = window.location.hash.slice(1);
setView(initialView || "matieres");
loadData().catch((error) => showToast(error.message, true));

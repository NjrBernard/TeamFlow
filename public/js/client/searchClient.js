const input = document.getElementById("globalSearchInput");
const rows = document.querySelectorAll("#clientsList tr");
const searchInfo = document.getElementById("searchInfo");

function filterClients() {
  const query = input.value.toLowerCase().trim();
  let visibleCount = 0;

  rows.forEach((row) => {
    const nom = row.dataset.nom.toLowerCase();
    const siren = row.dataset.siren.toLowerCase();
    const match = nom.includes(query) || siren.includes(query);

    row.style.display = match ? "" : "none";
    if (match) visibleCount++;
  });

  // Afficher les infos de recherche
  if (query) {
    searchInfo.textContent =
      visibleCount +
      " résultat" +
      (visibleCount > 1 ? "s" : "") +
      ' pour "' +
      query +
      '"';
  } else {
    searchInfo.textContent = "";
  }
}

input.addEventListener("input", filterClients);

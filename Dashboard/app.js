const incidents = [
  { id: "INC-2412", type: "Residential fire", location: "San Antonio", priority: "High", status: "Dispatched", x: 107, y: 68, color: "red" },
  { id: "INC-2411", type: "Medical response", location: "Kapitolyo", priority: "Medium", status: "En route", x: 180, y: 143, color: "orange" },
  { id: "INC-2410", type: "Vehicle fire", location: "Rosario", priority: "High", status: "Dispatched", x: 315, y: 49, color: "red" },
  { id: "INC-2409", type: "Fire alarm", location: "Bagong Ilog", priority: "Low", status: "Monitoring", x: 227, y: 197, color: "blue" }
];

const notifications = [
  { text: "INC-2412 · Residential fire reported in San Antonio", unread: true },
  { text: "Engine E-02 dispatched to INC-2412", unread: true },
  { text: "Shift B handover completed", unread: false }
];

const main = document.getElementById("mainContent");
const dashboardMarkup = main.innerHTML;
const searchInput = document.getElementById("dashboardSearch");
const popup = document.getElementById("popup");
const bell = document.getElementById("bell");
const incidentDialogMarkup = `
  <dialog class="incident-dialog" id="incidentDialog" aria-labelledby="incidentDialogTitle" aria-describedby="incidentDialogDescription">
    <form class="incident-form" id="incidentForm">
      <div class="incident-form__header">
        <span class="incident-form__icon" aria-hidden="true">+</span>
        <div>
          <h2 id="incidentDialogTitle">Create incident</h2>
          <p id="incidentDialogDescription">Add the incident details to the dispatch queue.</p>
        </div>
      </div>
      <div class="incident-field">
        <label for="incidentType">Incident type</label>
        <input id="incidentType" name="type" required maxlength="80" placeholder="e.g. Structure fire">
      </div>
      <div class="incident-field">
        <label for="incidentLocation">Location / barangay</label>
        <input id="incidentLocation" name="location" required maxlength="120" placeholder="e.g. San Antonio">
      </div>
      <div class="incident-form__actions">
        <button class="btn" id="cancelIncident" type="button">Cancel</button>
        <button class="btn primary" type="submit">Create incident</button>
      </div>
    </form>
  </dialog>`;
document.body.insertAdjacentHTML("beforeend", incidentDialogMarkup);
const incidentDialog = document.getElementById("incidentDialog");
const incidentForm = document.getElementById("incidentForm");
let currentSection = "dashboard";

const sectionNames = {
  dashboard: "Dashboard", dispatch: "Dispatch", incidents: "Incidents",
  "call-monitoring": "Call monitoring", "communication-log": "Communication log",
  personnel: "Personnel", vehicles: "Vehicles", equipment: "Equipment",
  volunteers: "Volunteers", reports: "Reports", analytics: "Analytics",
  documents: "Documents", "citizen-reports": "Citizen reports",
  checklists: "Checklists", settings: "Settings"
};

function makeIncidentItem(incident) {
  const item = document.createElement("div");
  item.className = "item searchable-item";
  item.dataset.search = `${incident.id} ${incident.type} ${incident.location} ${incident.priority} ${incident.status}`.toLowerCase();
  const title = document.createElement("b");
  title.textContent = `${incident.id} · ${incident.type}`;
  const detail = document.createElement("small");
  detail.textContent = `${incident.location} · ${incident.priority} priority · ${incident.status}`;
  item.append(title, detail);
  return item;
}

function renderQueue() {
  const queue = document.getElementById("queue");
  if (!queue) return;
  queue.replaceChildren(...incidents.map(makeIncidentItem));
}

function renderPins() {
  const pins = document.getElementById("pins");
  if (!pins) return;
  pins.replaceChildren();
  incidents.forEach((incident) => {
    const group = document.createElementNS("http://www.w3.org/2000/svg", "g");
    group.setAttribute("aria-label", `${incident.type} in ${incident.location}`);
    group.setAttribute("role", "img");
    const circle = document.createElementNS("http://www.w3.org/2000/svg", "circle");
    circle.setAttribute("cx", String(incident.x));
    circle.setAttribute("cy", String(incident.y));
    circle.setAttribute("r", "6");
    circle.setAttribute("class", `pin ${incident.color}`);
    const label = document.createElementNS("http://www.w3.org/2000/svg", "text");
    label.setAttribute("x", String(incident.x + 8));
    label.setAttribute("y", String(incident.y + 2));
    label.setAttribute("class", "pintext");
    label.textContent = incident.id;
    group.append(circle, label);
    pins.append(group);
  });
}

function renderNotifications() {
  const notes = document.getElementById("notes");
  const unreadCount = notifications.filter((notification) => notification.unread).length;
  document.getElementById("count").textContent = `${unreadCount} unread`;
  notes.replaceChildren();
  if (!notifications.length) {
    const empty = document.createElement("p");
    empty.className = "empty-state";
    empty.textContent = "You're all caught up.";
    notes.append(empty);
    return;
  }
  notifications.forEach((notification) => {
    const note = document.createElement("div");
    note.className = `note${notification.unread ? " unread" : ""} searchable-item`;
    note.dataset.search = notification.text.toLowerCase();
    note.textContent = notification.text;
    notes.append(note);
  });
}

function applySearch() {
  const query = searchInput.value.trim().toLowerCase();
  document.querySelectorAll("#mainContent .searchable-item, #popup .searchable-item").forEach((item) => {
    item.hidden = Boolean(query) && !item.dataset.search.includes(query);
  });
}

function renderDashboard() {
  main.innerHTML = dashboardMarkup;
  main.querySelector("#queue").classList.add("searchable-list");
  const barangayCount = new Set(incidents.map((incident) => incident.location)).size;
  main.querySelector(".grid .card small").textContent =
    `${incidents.length} open incidents across ${barangayCount} ${barangayCount === 1 ? "barangay" : "barangays"}`;
  renderQueue();
  renderPins();
  applySearch();
}

function renderSection(section) {
  const title = sectionNames[section] || sectionNames.dashboard;
  main.innerHTML = `<p class="crumb">Operations / ${title}</p><h1>${title}</h1>`;
  if (section === "dispatch" || section === "incidents") {
    const heading = section === "dispatch" ? "Dispatch queue" : "Open incidents";
    const card = document.createElement("section");
    card.className = "card page-placeholder searchable-list";
    const cardTitle = document.createElement("h3");
    cardTitle.textContent = heading;
    const list = document.createElement("div");
    incidents.forEach((incident) => list.append(makeIncidentItem(incident)));
    card.append(cardTitle, list);
    main.append(card);
  } else if (section === "vehicles") {
    const card = document.createElement("section");
    card.className = "card page-placeholder";
    card.innerHTML = "<h3>Fleet readiness</h3><p>3 of 7 vehicles are ready for dispatch.</p><p>E-02, E-04 and A-01 are available.</p>";
    main.append(card);
  } else {
    const card = document.createElement("section");
    card.className = "card page-placeholder";
    const heading = document.createElement("h3");
    heading.textContent = title;
    const message = document.createElement("p");
    message.textContent = `No ${title.toLowerCase()} records are available in this dashboard yet.`;
    card.append(heading, message);
    main.append(card);
  }
  applySearch();
}

function navigate(section, updateHistory) {
  const destination = sectionNames[section] ? section : "dashboard";
  currentSection = destination;
  document.querySelectorAll("aside a[data-section]").forEach((link) => {
    const active = link.dataset.section === destination;
    link.classList.toggle("active", active);
    if (active) link.setAttribute("aria-current", "page");
    else link.removeAttribute("aria-current");
  });
  if (updateHistory) {
    const url = new URL(window.location.href);
    url.searchParams.set("section", destination);
    window.history.pushState({ section: destination }, "", url);
  }
  if (destination === "dashboard") renderDashboard();
  else renderSection(destination);
  window.scrollTo({ top: 0, behavior: "smooth" });
}

document.querySelectorAll("aside a[data-section]").forEach((link) => {
  link.addEventListener("click", (event) => {
    event.preventDefault();
    navigate(link.dataset.section, true);
  });
});
window.addEventListener("popstate", () => {
  navigate(new URLSearchParams(window.location.search).get("section") || "dashboard", false);
});

document.querySelector("header .btn.primary").addEventListener("click", () => incidentDialog.showModal());
document.getElementById("cancelIncident").addEventListener("click", () => incidentDialog.close());
incidentDialog.addEventListener("click", (event) => {
  if (event.target === incidentDialog) incidentDialog.close();
});
incidentForm.addEventListener("submit", (event) => {
  event.preventDefault();
  const data = new FormData(incidentForm);
  const type = String(data.get("type")).trim();
  const location = String(data.get("location")).trim();
  if (!type || !location) return;
  const nextId = Math.max(...incidents.map((incident) => Number(incident.id.slice(4))), 2408) + 1;
  incidents.unshift({
    id: `INC-${nextId}`, type, location, priority: "New", status: "Awaiting dispatch",
    x: 195, y: 82, color: "orange"
  });
  notifications.unshift({ text: `INC-${nextId} · ${type} reported in ${location}`, unread: true });
  incidentForm.reset();
  incidentDialog.close();
  renderNotifications();
  navigate(currentSection, false);
});

function toggleNotifications(forceOpen) {
  const shouldOpen = typeof forceOpen === "boolean" ? forceOpen : popup.classList.contains("hidden");
  popup.classList.toggle("hidden", !shouldOpen);
  popup.setAttribute("aria-hidden", String(!shouldOpen));
  bell.setAttribute("aria-expanded", String(shouldOpen));
  renderNotifications();
  applySearch();
}

bell.addEventListener("click", () => toggleNotifications());
popup.classList.add("hidden");
popup.setAttribute("aria-hidden", "true");
bell.setAttribute("aria-expanded", "false");
document.getElementById("close").addEventListener("click", () => toggleNotifications(false));
document.getElementById("readAll").addEventListener("click", () => {
  notifications.forEach((notification) => { notification.unread = false; });
  renderNotifications();
  applySearch();
});
main.addEventListener("click", (event) => {
  const button = event.target.closest("button");
  if (!button) return;
  if (button.textContent.trim() === "View dispatch queue") navigate("dispatch", true);
  if (button.textContent.trim() === "View fleet") navigate("vehicles", true);
});
searchInput.addEventListener("input", applySearch);

renderNotifications();
navigate(new URLSearchParams(window.location.search).get("section") || "dashboard", false);

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Puksa</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="AdminDashboard.css?v=2">
</head>
<body class="admin-page">

  <svg class="icon-sprite" aria-hidden="true">
    <symbol id="i-grid" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></symbol>
    <symbol id="i-send" viewBox="0 0 24 24"><path d="M21 3 3 10l7 4 4 7z"/><path d="m21 3-11 11"/></symbol>
    <symbol id="i-flame" viewBox="0 0 24 24"><path d="M12 3c1 4 6 6 6 11a6 6 0 0 1-12 0c0-2 1-4 2.5-5 0 2 1 3 2 3 1.5-2 .5-5 1.5-9z"/></symbol>
    <symbol id="i-phone" viewBox="0 0 24 24"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></symbol>
    <symbol id="i-message" viewBox="0 0 24 24"><path d="M4 4h16a1 1 0 0 1 1 1v11a1 1 0 0 1-1 1H8l-5 4V5a1 1 0 0 1 1-1z"/><path d="M8 9h8M8 13h5"/></symbol>
    <symbol id="i-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v1M16 4a4 4 0 0 1 0 8M19 14.5a6 6 0 0 1 3 5.5v1"/></symbol>
    <symbol id="i-truck" viewBox="0 0 24 24"><path d="M5 18H3a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1h11v13H9M14 9h4l4 4v5h-3M15 18h-1"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/></symbol>
    <symbol id="i-box" viewBox="0 0 24 24"><path d="m12 2 9 5v10l-9 5-9-5V7z"/><path d="m3 7 9 5 9-5M12 12v10"/></symbol>
    <symbol id="i-heart" viewBox="0 0 24 24"><path d="M12 21 4 13a5 5 0 0 1 8-6 5 5 0 0 1 8 6z"/></symbol>
    <symbol id="i-file" viewBox="0 0 24 24"><path d="M6 2h8l5 5v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z"/><path d="M14 2v5h5M9 13h6M9 17h6"/></symbol>
    <symbol id="i-chart" viewBox="0 0 24 24"><path d="M3 3v18h18M8 17v-5M13 17V8M18 17V5"/></symbol>
    <symbol id="i-folder" viewBox="0 0 24 24"><path d="M3 5h6l2 3h10v11a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1z"/></symbol>
    <symbol id="i-flag" viewBox="0 0 24 24"><path d="M5 22V3h14l-3 5.5 3 5.5H5"/></symbol>
    <symbol id="i-list" viewBox="0 0 24 24"><path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/></symbol>
    <symbol id="i-settings" viewBox="0 0 24 24"><path d="M3 8h9M18 8h3M3 16h3M12 16h9"/><circle cx="15" cy="8" r="3"/><circle cx="9" cy="16" r="3"/></symbol>
    <symbol id="i-shield" viewBox="0 0 24 24"><path d="m12 2 8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5z"/><path d="m8.5 12 2.5 2.5 4.5-5"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m21 21-5-5"/></symbol>
    <symbol id="i-clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></symbol>
    <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M6 9a6 6 0 0 1 12 0c0 6 2 7 2 8H4c0-1 2-2 2-8zM10 21h4"/></symbol>
    <symbol id="i-user" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M5 21v-1a6 6 0 0 1 6-6h2a6 6 0 0 1 6 6v1"/></symbol>
    <symbol id="i-right" viewBox="0 0 24 24"><path d="m9 5 7 7-7 7"/></symbol>
    <symbol id="i-down" viewBox="0 0 24 24"><path d="m5 9 7 7 7-7"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24"><path d="M4 6h16M4 12h16M4 18h16"/></symbol>
    <symbol id="i-logout" viewBox="0 0 24 24"><path d="M9 21H4V3h5M15 7l5 5-5 5M20 12H9"/></symbol>
  </svg>

  <div class="admin-app">

    <aside class="sidebar">
      <div class="brand">
        <span class="brand-logo">
          <svg viewBox="0 0 24 24" aria-hidden="true">
            <path fill="#f58220" d="M12 1c1 5 7 7 7 13a7 7 0 0 1-14 0c0-3 1.5-5 3-6 0 2 1 3 2 3 1.5-2 .5-6 2-10z"/>
            <path fill="#ffd166" d="M12 11c.5 2.5 3 3.5 3 6a3 3 0 0 1-6 0c0-2.5 2.5-3.5 3-6z"/>
          </svg>
        </span>
        <div>
          <strong>PUKSA</strong>
          <span>BFP Pasig Central Station</span>
        </div>
      </div>

      <nav>
        <h2>Operations</h2>
        <a href="admin.php" class="active"><svg><use href="#i-grid"/></svg>Dashboard<svg class="arrow"><use href="#i-right"/></svg></a>
        <a href="#"><svg><use href="#i-send"/></svg>Dispatch</a>
        <a href="#"><svg><use href="#i-flame"/></svg>Incidents</a>
        <a href="#"><svg><use href="#i-phone"/></svg>Call monitoring</a>
        <a href="#"><svg><use href="#i-message"/></svg>Communication log</a>

        <h2>Resources</h2>
        <a href="#"><svg><use href="#i-users"/></svg>Personnel</a>
        <a href="#"><svg><use href="#i-truck"/></svg>Vehicles</a>
        <a href="#"><svg><use href="#i-box"/></svg>Equipment</a>
        <a href="#"><svg><use href="#i-heart"/></svg>Volunteers</a>

        <h2>Records</h2>
        <a href="#"><svg><use href="#i-file"/></svg>Reports</a>
        <a href="#"><svg><use href="#i-chart"/></svg>Analytics</a>
        <a href="#"><svg><use href="#i-folder"/></svg>Documents</a>
        <a href="#"><svg><use href="#i-flag"/></svg>Citizen reports</a>
        <a href="#"><svg><use href="#i-list"/></svg>Checklists</a>

        <hr>
        <a href="#"><svg><use href="#i-settings"/></svg>Settings</a>
      </nav>

      <div class="station">
        <svg><use href="#i-shield"/></svg>
        <div>
          <strong>Station operations</strong>
          <span>Pasig City · NCR</span>
        </div>
      </div>
    </aside>

    <div class="overlay" id="overlay"></div>

    <div class="main-area">

      <header class="topbar">
        <button type="button" class="icon-button menu-button" id="menuButton" aria-label="Open menu">
          <svg><use href="#i-menu"/></svg>
        </button>

        <form class="search" id="searchForm">
          <svg><use href="#i-search"/></svg>
          <input type="search" placeholder="Search incidents, units, personnel">
        </form>

        <div class="topbar-right">
          <span class="clock"><svg><use href="#i-clock"/></svg><span id="clock"></span></span>
          <span class="shift"><svg><use href="#i-shield"/></svg>Shift B</span>

          <button type="button" class="new-incident" aria-label="New incident">
            <svg><use href="#i-plus"/></svg><span>New incident</span>
          </button>

          <button type="button" class="icon-button" aria-label="Notifications">
            <svg><use href="#i-bell"/></svg>
          </button>

          <div class="profile">
            <button type="button" class="profile-button" id="profileButton" aria-label="Profile menu">
              <span class="avatar"><svg><use href="#i-user"/></svg></span>
              <span class="profile-text">
                <strong id="profileName"></strong>
                <span id="profileRole"></span>
              </span>
              <svg class="chevron"><use href="#i-down"/></svg>
            </button>
            <div class="profile-menu" id="profileMenu" hidden>
              <button type="button" id="signOutButton"><svg><use href="#i-logout"/></svg>Sign out</button>
            </div>
          </div>
        </div>
      </header>

      <main class="content">
        <h1>Dashboard</h1>
        <p id="welcome"></p>
      </main>
    </div>
  </div>

  <script>
    function showTime() {
      const now = new Date();
      const time = now.toLocaleTimeString("en-GB", { timeZone: "Asia/Manila" });
      document.getElementById("clock").textContent = time + " PHT";
    }

    showTime();
    setInterval(showTime, 1000);

    document.getElementById("profileName").textContent = localStorage.getItem("profileName");
    document.getElementById("profileRole").textContent = localStorage.getItem("profileRole");
    document.getElementById("welcome").textContent = localStorage.getItem("welcome");
  </script>

  <script type="module">
    import { auth, db } from "./firebase.js";
    import { onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";
    import { doc, getDoc } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-firestore.js";

    onAuthStateChanged(auth, async function (user) {
      if (user == null) {
        localStorage.clear();
        window.location.href = "login.php";
        return;
      }

      try {
        const snapshot = await getDoc(doc(db, "users", user.uid));

        if (!snapshot.exists()) {
          await signOut(auth);
          return;
        }

        const profile = snapshot.data();

        if (profile.account_status != "Active") {
          await signOut(auth);
          return;
        }

        if (profile.role != "Administrator") {
          window.location.href = "dashboard.php";
          return;
        }

        document.getElementById("profileName").textContent = profile.first_name + " " + profile.last_name;
        document.getElementById("profileRole").textContent = profile.role;
        document.getElementById("welcome").textContent = "Welcome, " + profile.first_name + "!";

        localStorage.setItem("profileName", profile.first_name + " " + profile.last_name);
        localStorage.setItem("profileRole", profile.role);
        localStorage.setItem("welcome", "Welcome, " + profile.first_name + "!");
      } catch (error) {
        console.error(error);
      }
    });

    const profileMenu = document.getElementById("profileMenu");

    document.getElementById("profileButton").addEventListener("click", function () {
      profileMenu.hidden = !profileMenu.hidden;
    });

    document.addEventListener("click", function (event) {
      if (!event.target.closest(".profile")) {
        profileMenu.hidden = true;
      }
    });

    document.getElementById("signOutButton").addEventListener("click", function () {
      localStorage.clear();
      signOut(auth);
    });

    document.getElementById("menuButton").addEventListener("click", function () {
      document.body.classList.add("sidebar-open");
    });

    document.getElementById("overlay").addEventListener("click", function () {
      document.body.classList.remove("sidebar-open");
    });

    document.getElementById("searchForm").addEventListener("submit", function (event) {
      event.preventDefault();
    });
  </script>
</body>
</html>

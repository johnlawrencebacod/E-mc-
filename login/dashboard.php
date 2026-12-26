<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dashboard</title>
</head>
<body>
  <h2>User Dashboard</h2>
  <p id="welcome">Loading...</p>
  <button id="logout">Logout</button>

  <script type="module">
    import { auth, db } from "./firebase.js";
    import { onAuthStateChanged, signOut } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";
    import { doc, getDoc } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-firestore.js";

    const welcome = document.getElementById("welcome");

    onAuthStateChanged(auth, async (user) => {
      if (!user) {
        window.location.href = "login.php";
        return;
      }
      try {
        const profile = await getDoc(doc(db, "users", user.uid));
        welcome.textContent = profile.exists()
          ? `Welcome ${profile.data().first_name}!`
          : "No profile was found.";
      } catch (error) {
        welcome.textContent = error.code || error.message;
      }
    });

    document.getElementById("logout").addEventListener("click", () => signOut(auth));
  </script>
</body>
</html>
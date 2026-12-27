<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
</head>
<body class="login-page">

  <section class="login-left">
    <div class="login-brand">
      <img class="login-logo" src="logoBFP.png" alt="Pasig Alert BFP logo">
      <h1>Bureau of Fire Protection</h1>
      <p class="login-city">Pasig City</p>
      <p class="login-tagline">Fire and emergency response management system</p>
    </div>
  </section>

  <main class="login-right">
    <div class="login-card">
      <h2>Admin</h2>

      <form id="loginForm" method="post">
        <div class="login-field">
          <label for="email">Email</label>
          <input type="email" id="email" placeholder="admin@example.com" autocomplete="username" required>
        </div>

        <div class="login-field">
          <label for="password">Password</label>
          <div class="password-box">
            <input type="password" id="password" placeholder="Enter your password" autocomplete="current-password" required>
            <button type="button" class="eye" id="togglePassword" aria-label="Show password">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                <circle cx="12" cy="12" r="3"/>
                <path class="slash" d="M3 3l18 18"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="login-options">
          <label><input type="checkbox" id="remember"> Keep me signed in</label>
          <button type="button" class="link-button" id="forgotPassword">Forgot password?</button>
        </div>

        <button type="submit" class="sign-in" id="signInButton">Sign in</button>
        <p id="message" class="login-message" role="status"></p>
      </form>

      <div class="login-notice">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" aria-hidden="true">
          <path d="M12 2l8 3v6c0 5-3.4 9.3-8 11-4.6-1.7-8-6-8-11V5l8-3z"/>
        </svg>
        <p>Authorized personnel only. Activity on this system may be logged.</p>
      </div>

      <div class="login-help">
        <p>Need access? Contact the station administrator.</p>
        <a href="register.php">Create an account</a>
      </div>
    </div>

    <p class="login-copyright">© 2026 Puksa · BFP Pasig Central Station</p>
  </main>

  <script type="module">
    import { auth, db } from "./firebase.js";
    import { signInWithEmailAndPassword, signOut, setPersistence, browserLocalPersistence, browserSessionPersistence, sendPasswordResetEmail } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";
    import { doc, getDoc } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-firestore.js";

    const message = document.getElementById("message");
    const signInButton = document.getElementById("signInButton");

    function showMessage(text, type) {
      message.textContent = text;
      message.className = "login-message " + type;
    }

    function getErrorMessage(code) {
      if (code == "auth/invalid-credential" || code == "auth/user-not-found" || code == "auth/wrong-password") {
        return "Incorrect email or password.";
      } else if (code == "auth/invalid-email") {
        return "Enter a valid email address.";
      } else if (code == "auth/user-disabled") {
        return "Account not found or inactive.";
      } else if (code == "auth/too-many-requests") {
        return "Too many attempts. Please try again later.";
      } else if (code == "auth/network-request-failed") {
        return "No connection. Check your internet and try again.";
      } else {
        return "Something went wrong. Please try again.";
      }
    }

    document.getElementById("togglePassword").addEventListener("click", function () {
      const password = document.getElementById("password");
      const button = document.getElementById("togglePassword");

      if (password.type == "password") {
        password.type = "text";
        button.classList.add("showing");
      } else {
        password.type = "password";
        button.classList.remove("showing");
      }
    });

    document.getElementById("loginForm").addEventListener("submit", async function (event) {
      event.preventDefault();

      const email = document.getElementById("email").value.trim();
      const password = document.getElementById("password").value;
      const remember = document.getElementById("remember").checked;

      signInButton.disabled = true;
      showMessage("Logging in...", "");

      try {
        if (remember) {
          await setPersistence(auth, browserLocalPersistence);
        } else {
          await setPersistence(auth, browserSessionPersistence);
        }

        const result = await signInWithEmailAndPassword(auth, email, password);
        const user = result.user;
        const snapshot = await getDoc(doc(db, "users", user.uid));

        if (!snapshot.exists()) {
          await signOut(auth);
          showMessage("Account not found or inactive.", "error");
          signInButton.disabled = false;
          return;
        }

        const profile = snapshot.data();

        if (profile.account_status != "Active") {
          await signOut(auth);
          showMessage("Account not found or inactive.", "error");
          signInButton.disabled = false;
          return;
        }

        localStorage.setItem("profileName", profile.first_name + " " + profile.last_name);
        localStorage.setItem("profileRole", profile.role);
        localStorage.setItem("welcome", "Welcome, " + profile.first_name + "!");

        if (profile.role == "Administrator") {
          window.location.href = "admin.php";
        } else {
          window.location.href = "dashboard.php";
        }
      } catch (error) {
        console.error(error);
        await signOut(auth);
        showMessage(getErrorMessage(error.code), "error");
        signInButton.disabled = false;
      }
    });

    document.getElementById("forgotPassword").addEventListener("click", async function () {
      const email = document.getElementById("email").value.trim();

      if (email == "") {
        showMessage("Enter your email first, then click Forgot password.", "error");
        return;
      }

      try {
        await sendPasswordResetEmail(auth, email);
        showMessage("If this email has an account, a reset link has been sent.", "success");
      } catch (error) {
        console.error(error);
        if (error.code == "auth/user-not-found") {
          showMessage("If this email has an account, a reset link has been sent.", "success");
        } else {
          showMessage(getErrorMessage(error.code), "error");
        }
      }
    });
  </script>
</body>
</html>

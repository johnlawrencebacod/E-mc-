<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login</title>
  <link href="https:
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
    import {
      signInWithEmailAndPassword,
      signOut,
      setPersistence,
      browserLocalPersistence,
      browserSessionPersistence,
      sendPasswordResetEmail
    } from "https:
    import { doc, getDoc } from "https:

    const el = (id) => document.getElementById(id);

    const errors = {
      "auth/invalid-credential": "Incorrect email or password.",
      "auth/user-not-found": "Incorrect email or password.",
      "auth/wrong-password": "Incorrect email or password.",
      "auth/invalid-email": "Enter a valid email address.",
      "auth/user-disabled": "Account not found or inactive.",
      "auth/too-many-requests": "Too many attempts. Please try again later.",
      "auth/network-request-failed": "No connection. Check your internet and try again."
    };

    function showMessage(text, type = "") {
      el("message").textContent = text;
      el("message").className = `login-message ${type}`;
    }

    function showError(error) {
      console.error(error);
      showMessage(errors[error.code] || "Something went wrong. Please try again.", "error");
    }

    
    el("togglePassword").addEventListener("click", () => {
      const show = el("password").type === "password";
      el("password").type = show ? "text" : "password";
      el("togglePassword").classList.toggle("showing", show);
      el("togglePassword").setAttribute("aria-label", show ? "Hide password" : "Show password");
    });

    
    el("loginForm").addEventListener("submit", async (e) => {
      e.preventDefault();
      el("signInButton").disabled = true;
      showMessage("Logging in...");

      try {
        await setPersistence(
          auth,
          el("remember").checked ? browserLocalPersistence : browserSessionPersistence
        );

        const { user } = await signInWithEmailAndPassword(auth, el("email").value.trim(), el("password").value);
        const profile = await getDoc(doc(db, "users", user.uid));

        if (!profile.exists() || profile.data().account_status !== "Active") {
          await signOut(auth);
          showMessage("Account not found or inactive.", "error");
          return;
        }

        window.location.href = profile.data().role === "Administrator" ? "admin.php" : "dashboard.php";
      } catch (error) {
        if (auth.currentUser) await signOut(auth).catch(console.error);
        showError(error);
      } finally {
        el("signInButton").disabled = false;
      }
    });

    
    el("forgotPassword").addEventListener("click", async () => {
      if (!el("email").value.trim() || !el("email").reportValidity()) {
        showMessage("Enter your email first, then click Forgot password.", "error");
        el("email").focus();
        return;
      }

      const sent = "If this email has an account, a reset link has been sent.";
      try {
        await sendPasswordResetEmail(auth, el("email").value.trim());
        showMessage(sent, "success");
      } catch (error) {
        if (error.code === "auth/user-not-found") showMessage(sent, "success");
        else showError(error);
      }
    });
  </script>
</body>
</html>
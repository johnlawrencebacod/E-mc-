<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https:
  <link rel="stylesheet" href="style.css">
</head>
<body class="register-page">

  <section class="register-brand">
    <h1>Puksa</h1>
    <p>BFP Pasig Central Station</p>
  </section>

  <main class="register-card">
    <header class="register-header">
      <h2>Account registration</h2>
      <p>Fill in all fields unless marked optional.</p>
    </header>

    <div class="register-scroll">
      <form id="registerForm" method="post">

        <h3>Personal information</h3>
        <div class="register-grid three">
          <div class="register-field">
            <label for="first_name">First name</label>
            <input type="text" id="first_name" placeholder="First name" autocomplete="given-name" required>
          </div>
          <div class="register-field">
            <label for="middle_name">Middle name <span>(optional)</span></label>
            <input type="text" id="middle_name" placeholder="Middle name" autocomplete="additional-name">
          </div>
          <div class="register-field">
            <label for="last_name">Last name</label>
            <input type="text" id="last_name" placeholder="Last name" autocomplete="family-name" required>
          </div>
        </div>

        <div class="register-grid three">
          <div class="register-field">
            <label for="birthdate">Birthdate</label>
            <input type="date" id="birthdate" autocomplete="bday" required>
          </div>
          <div class="register-field">
            <label for="gender">Gender</label>
            <select id="gender" required>
              <option value="">Select</option>
              <option>Male</option>
              <option>Female</option>
              <option>Prefer not to say</option>
            </select>
          </div>
          <div class="register-field">
            <label for="rank">Rank</label>
            <input type="text" id="rank" list="rankList" placeholder="Search rank" autocomplete="off" required>
            <datalist id="rankList">
              <option value="Fire Officer I (FO1)">
              <option value="Fire Officer II (FO2)">
              <option value="Fire Officer III (FO3)">
              <option value="Senior Fire Officer I (SFO1)">
              <option value="Senior Fire Officer II (SFO2)">
              <option value="Senior Fire Officer III (SFO3)">
              <option value="Senior Fire Officer IV (SFO4)">
              <option value="Fire Inspector (FINSP)">
              <option value="Fire Senior Inspector (FSINSP)">
              <option value="Fire Chief Inspector (FCINSP)">
              <option value="Fire Superintendent (FSUPT)">
              <option value="Fire Senior Superintendent (FSSUPT)">
              <option value="Fire Chief Superintendent (FCSUPT)">
              <option value="Fire Director (FDIR)">
              <option value="Non-Uniformed Personnel (NUP)">
            </datalist>
          </div>
        </div>

        <fieldset class="register-roles">
          <legend>Role</legend>
          <label><input type="radio" name="role" value="Administrator" required> Administrator</label>
          <label><input type="radio" name="role" value="Dispatcher"> Dispatcher</label>
          <label><input type="radio" name="role" value="Field personnel"> Field personnel</label>
        </fieldset>

        <h3>Contact information</h3>
        <div class="register-grid two">
          <div class="register-field">
            <label for="email">Email</label>
            <input type="email" id="email" placeholder="example@email.com" autocomplete="email" required>
          </div>
          <div class="register-field">
            <label for="contact_no">Contact no.</label>
            <input type="tel" id="contact_no" placeholder="09123456789" pattern="09[0-9]{9}" maxlength="11" title="Enter 11 digits starting with 09" autocomplete="tel-national" required>
          </div>
        </div>
        <div class="register-field">
          <label for="address">Address</label>
          <input type="text" id="address" placeholder="House no., street, barangay, city" autocomplete="street-address" required>
        </div>

        <h3>Account security</h3>
        <div class="register-grid two">
          <div class="register-field">
            <label for="password">Password</label>
            <div class="register-password">
              <input type="password" id="password" placeholder="At least 8 characters" minlength="8" autocomplete="new-password" required>
              <button type="button" class="eye" id="togglePassword" aria-label="Show passwords">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/>
                  <circle cx="12" cy="12" r="3"/>
                  <path class="slash" d="M3 3l18 18"/>
                </svg>
              </button>
            </div>
          </div>
          <div class="register-field">
            <label for="confirm_password">Confirm password</label>
            <input type="password" id="confirm_password" placeholder="Repeat password" autocomplete="new-password" required>
          </div>
        </div>

        <label class="register-terms">
          <input type="checkbox" id="terms" required>
          <span>I agree to the <a href="terms.php" target="_blank">terms of use</a></span>
        </label>

        <button type="submit" class="register-button" id="registerButton">Create account</button>
        <p id="message" class="register-message" role="status"></p>
        <p class="register-notice">New accounts are reviewed by the administrator.</p>
        <p class="register-login">Already have an account? <a href="login.php">Sign in</a></p>
      </form>
    </div>
  </main>

  <script type="module">
    import { auth, db } from "./firebase.js";
    import { createUserWithEmailAndPassword, deleteUser, signOut } from "https:
    import { doc, setDoc, serverTimestamp } from "https:

    const el = (id) => document.getElementById(id);
    const val = (id) => el(id).value.trim();
    const form = el("registerForm");

    const errors = {
      "auth/email-already-in-use": "This email already has an account. Try signing in.",
      "auth/invalid-email": "Enter a valid email address.",
      "auth/weak-password": "Choose a stronger password.",
      "auth/network-request-failed": "No connection. Check your internet and try again.",
      "permission-denied": "Your account could not be saved. Contact the administrator."
    };

    function showMessage(text, type = "") {
      el("message").textContent = text;
      el("message").className = `register-message ${type}`;
      el("message").scrollIntoView({ block: "nearest" });
    }

    
    el("birthdate").max = new Date().toLocaleDateString("en-CA");

    
    const ranks = [...el("rankList").options].map((option) => option.value);
    function checkRank() {
      const ok = !val("rank") || ranks.includes(val("rank"));
      el("rank").setCustomValidity(ok ? "" : "Choose a rank from the list.");
    }
    el("rank").addEventListener("input", checkRank);

    
    function checkPasswords() {
      const same = el("password").value === el("confirm_password").value;
      el("confirm_password").setCustomValidity(same ? "" : "Passwords do not match.");
    }
    el("password").addEventListener("input", checkPasswords);
    el("confirm_password").addEventListener("input", checkPasswords);

    
    el("togglePassword").addEventListener("click", () => {
      const show = el("password").type === "password";
      el("password").type = el("confirm_password").type = show ? "text" : "password";
      el("togglePassword").classList.toggle("showing", show);
      el("togglePassword").setAttribute("aria-label", show ? "Hide passwords" : "Show passwords");
    });

    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      el("registerButton").disabled = true;
      showMessage("Creating account...");
      let user = null;

      try {
        ({ user } = await createUserWithEmailAndPassword(auth, val("email"), el("password").value));

        await setDoc(doc(db, "users", user.uid), {
          first_name: val("first_name"),
          middle_name: val("middle_name"),
          last_name: val("last_name"),
          birthdate: val("birthdate"),
          gender: val("gender"),
          rank: val("rank"),
          email: user.email,
          contact_no: val("contact_no"),
          address: val("address"),
          requested_role: form.elements.role.value,
          role: "User",
          account_status: "Pending",
          created_at: serverTimestamp()
        });
      } catch (error) {
        console.error(error);
        
        if (user) await deleteUser(user).catch(console.error);
        showMessage(errors[error.code] || "Something went wrong. Please try again.", "error");
        el("registerButton").disabled = false;
        return;
      }

      await signOut(auth).catch(console.error);
      form.reset();
      el("registerButton").disabled = false;
      showMessage("Account created. You can sign in once the administrator approves it.", "success");
    });
  </script>
</body>
</html>
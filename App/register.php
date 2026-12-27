<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Register</title>
  <link href="https://fonts.googleapis.com/css2?family=Crimson+Text:wght@700&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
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
    import { createUserWithEmailAndPassword, deleteUser, signOut } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";
    import { doc, setDoc, serverTimestamp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-firestore.js";

    const message = document.getElementById("message");
    const registerButton = document.getElementById("registerButton");

    function showMessage(text, type) {
      message.textContent = text;
      message.className = "register-message " + type;
      message.scrollIntoView({ block: "nearest" });
    }

    function getErrorMessage(code) {
      if (code == "auth/email-already-in-use") {
        return "This email already has an account. Try signing in.";
      } else if (code == "auth/invalid-email") {
        return "Enter a valid email address.";
      } else if (code == "auth/weak-password") {
        return "Choose a stronger password.";
      } else if (code == "auth/network-request-failed") {
        return "No connection. Check your internet and try again.";
      } else if (code == "permission-denied") {
        return "Your account could not be saved. Contact the administrator.";
      } else {
        return "Something went wrong. Please try again.";
      }
    }

    function isRankInList(rank) {
      const options = document.getElementById("rankList").options;
      for (let i = 0; i < options.length; i++) {
        if (options[i].value == rank) {
          return true;
        }
      }
      return false;
    }

    document.getElementById("birthdate").max = new Date().toLocaleDateString("en-CA");

    document.getElementById("togglePassword").addEventListener("click", function () {
      const password = document.getElementById("password");
      const confirmPassword = document.getElementById("confirm_password");
      const button = document.getElementById("togglePassword");

      if (password.type == "password") {
        password.type = "text";
        confirmPassword.type = "text";
        button.classList.add("showing");
      } else {
        password.type = "password";
        confirmPassword.type = "password";
        button.classList.remove("showing");
      }
    });

    document.getElementById("registerForm").addEventListener("submit", async function (event) {
      event.preventDefault();

      const firstName = document.getElementById("first_name").value.trim();
      const middleName = document.getElementById("middle_name").value.trim();
      const lastName = document.getElementById("last_name").value.trim();
      const birthdate = document.getElementById("birthdate").value;
      const gender = document.getElementById("gender").value;
      const rank = document.getElementById("rank").value.trim();
      const role = document.querySelector('input[name="role"]:checked').value;
      const email = document.getElementById("email").value.trim();
      const contactNo = document.getElementById("contact_no").value.trim();
      const address = document.getElementById("address").value.trim();
      const password = document.getElementById("password").value;
      const confirmPassword = document.getElementById("confirm_password").value;

      if (!isRankInList(rank)) {
        showMessage("Choose a rank from the list.", "error");
        return;
      }

      if (password != confirmPassword) {
        showMessage("Passwords do not match.", "error");
        return;
      }

      registerButton.disabled = true;
      showMessage("Creating account...", "");

      let user = null;

      try {
        const result = await createUserWithEmailAndPassword(auth, email, password);
        user = result.user;

        await setDoc(doc(db, "users", user.uid), {
          first_name: firstName,
          middle_name: middleName,
          last_name: lastName,
          birthdate: birthdate,
          gender: gender,
          rank: rank,
          email: email,
          contact_no: contactNo,
          address: address,
          requested_role: role,
          role: "User",
          account_status: "Pending",
          created_at: serverTimestamp()
        });

        await signOut(auth);
        document.getElementById("registerForm").reset();
        showMessage("Account created. You can sign in once the administrator approves it.", "success");
      } catch (error) {
        console.error(error);

        if (user != null) {
          try {
            await deleteUser(user);
          } catch (deleteError) {
            console.error(deleteError);
          }
        }

        showMessage(getErrorMessage(error.code), "error");
      }

      registerButton.disabled = false;
    });
  </script>
</body>
</html>

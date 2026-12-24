import { initializeApp } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-app.js";
import { getAuth } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-auth.js";
import { getFirestore } from "https://www.gstatic.com/firebasejs/13.5.1/firebase-firestore.js";

const firebaseConfig = {
  apiKey: "AIzaSyCX6EhbgRrGbXiv2AJ6PwsDn340-RH0hLw",
  authDomain: "puksa-d41d3.firebaseapp.com",
  projectId: "puksa-d41d3",
  storageBucket: "puksa-d41d3.firebasestorage.app",
  messagingSenderId: "310459744454",
  appId: "1:310459744454:web:b9d64a3ae1f78e10cdd7c7"
};

const app = initializeApp(firebaseConfig);
export const auth = getAuth(app);
export const db = getFirestore(app);
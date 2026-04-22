function showMessage(text, color = "green") {
 const msg = document.getElementById("message");
 if (msg) {
   msg.innerText = text;
   msg.style.color = color;
 }
}
function registerUser() {
 const email = document.getElementById("registerEmail").value;
 const password = document.getElementById("registerPassword").value;
 auth.createUserWithEmailAndPassword(email, password)
   .then((userCredential) => {
     const user = userCredential.user;
     fetch("php/save_user.php", {
       method: "POST",
       headers: {
         "Content-Type": "application/x-www-form-urlencoded"
       },
       body: `email=${encodeURIComponent(user.email)}&firebase_uid=${encodeURIComponent(user.uid)}`
     })
     .then(res => res.text())
     .then(data => {
       showMessage("Registracija uspješna. " + data, "green");
     });
   })
   .catch((error) => {
     showMessage(error.message, "red");
   });
}
function loginUser() {
 const email = document.getElementById("loginEmail").value;
 const password = document.getElementById("loginPassword").value;
 auth.signInWithEmailAndPassword(email, password)
   .then(() => {
     showMessage("Prijava uspješna.", "green");
     setTimeout(() => {
       window.location.href = "dashboard.html";
     }, 1000);
   })
   .catch((error) => {
     showMessage(error.message, "red");
   });
}
function logoutUser() {
 auth.signOut()
   .then(() => {
     window.location.href = "index.html";
   })
   .catch((error) => {
     showMessage(error.message, "red");
   });
}
function goDashboard() {
 window.location.href = "dashboard.html";
}
function goAdmin() {
 window.location.href = "admin.html";
}
function loadTermini() {
 fetch("php/get_termini.php")
   .then(res => res.json())
   .then(data => {
     const table = document.getElementById("terminiTable");
     if (!table) return;
     table.innerHTML = "";
     data.forEach(t => {
       table.innerHTML += `
<tr>
<td>${t.id}</td>
<td>${t.naziv}</td>
<td>${t.datum}</td>
<td>${t.vrijeme}</td>
<td><button onclick="reserveTermin(${t.id})">Rezerviši</button></td>
</tr>
       `;
     });
   });
}
function reserveTermin(terminId) {
 auth.onAuthStateChanged((user) => {
   if (!user) {
     showMessage("Moraš biti prijavljena.", "red");
     return;
   }
   fetch("php/reserve.php", {
     method: "POST",
     headers: {
       "Content-Type": "application/x-www-form-urlencoded"
     },
     body: `firebase_uid=${encodeURIComponent(user.uid)}&termin_id=${encodeURIComponent(terminId)}`
   })
   .then(res => res.text())
   .then(data => {
     showMessage(data, "green");
     loadMyReservations();
   });
 });
}
function loadMyReservations() {
 auth.onAuthStateChanged((user) => {
   if (!user) return;
   fetch("php/my_reservations.php", {
     method: "POST",
     headers: {
       "Content-Type": "application/x-www-form-urlencoded"
     },
     body: `firebase_uid=${encodeURIComponent(user.uid)}`
   })
   .then(res => res.json())
   .then(data => {
     const table = document.getElementById("myReservationsTable");
     if (!table) return;
     table.innerHTML = "";
     data.forEach(r => {
       table.innerHTML += `
<tr>
<td>${r.reservation_id}</td>
<td>${r.naziv}</td>
<td>${r.datum}</td>
<td>${r.vrijeme}</td>
<td><button onclick="deleteReservation(${r.reservation_id})">Obriši</button></td>
</tr>
       `;
     });
   });
 });
}
function deleteReservation(id) {
 fetch("php/delete_reservation.php", {
   method: "POST",
   headers: {
     "Content-Type": "application/x-www-form-urlencoded"
   },
   body: `id=${encodeURIComponent(id)}`
 })
 .then(res => res.text())
 .then(data => {
   showMessage(data, "green");
   loadMyReservations();
 });
}
function loadTerminiForAdmin() {
 fetch("php/get_termini.php")
   .then(res => res.json())
   .then(data => {
     const table = document.getElementById("adminTerminiTable");
     if (!table) return;
     table.innerHTML = "";
     data.forEach(t => {
       table.innerHTML += `
<tr>
<td>${t.id}</td>
<td>${t.naziv}</td>
<td>${t.datum}</td>
<td>${t.vrijeme}</td>
<td><button onclick="deleteTermin(${t.id})">Obriši</button></td>
</tr>
       `;
     });
   });
}
function addTermin() {
 const naziv = document.getElementById("naziv").value;
 const datum = document.getElementById("datum").value;
 const vrijeme = document.getElementById("vrijeme").value;
 fetch("php/add_termin.php", {
   method: "POST",
   headers: {
     "Content-Type": "application/x-www-form-urlencoded"
   },
   body: `naziv=${encodeURIComponent(naziv)}&datum=${encodeURIComponent(datum)}&vrijeme=${encodeURIComponent(vrijeme)}`
 })
 .then(res => res.text())
 .then(data => {
   showMessage(data, "green");
   loadTerminiForAdmin();
 });
}
function deleteTermin(id) {
 fetch("php/delete_termin.php", {
   method: "POST",
   headers: {
     "Content-Type": "application/x-www-form-urlencoded"
   },
   body: `id=${encodeURIComponent(id)}`
 })
 .then(res => res.text())
 .then(data => {
   showMessage(data, "green");
   loadTerminiForAdmin();
 });
}
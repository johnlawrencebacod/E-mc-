function showTime() {
  const now = new Date();                                                   // 1. Get the time now
  const time = now.toLocaleTimeString("en-GB", { timeZone: "Asia/Manila" }); // 2. Change it to Philippine time
  document.getElementById("clock").textContent = time + " PHT";             // 3. Show it on the page
}

showTime();                  // Show the time right away
setInterval(showTime, 1000); // Repeat every 1 second (1000 milliseconds)
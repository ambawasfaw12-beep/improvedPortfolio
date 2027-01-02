document.addEventListener("DOMContentLoaded", () => {
  const form = document.querySelector("form");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();

    const name = form.querySelector('input[name="name"]').value.trim();
    const email = form.querySelector('input[name="email"]').value.trim();
    const message = form.querySelector('textarea[name="message"]').value.trim();
    const btn = form.querySelector("button");

    if (!name || !email || !message) {
      alert("Please fill all fields");
      return;
    }

    btn.disabled = true;
    btn.textContent = "Sending...";

    try {
      const res = await fetch("../backend/api.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({
          sender_name: name,
          sender_email: email,
          message: message
        })
      });

      const data = await res.json();

      if (data.success) {
        alert("Message sent successfully! Thank you.");
        form.reset();
      } else {
        alert(data.message || "Something went wrong");
      }
    } catch (err) {
      alert("Network error. Please try again later.");
    } finally {
      btn.disabled = false;
      btn.textContent = "Send message";
    }
  });
});
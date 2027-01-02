const API = "../backend/api.php";

async function loadMessages() {
  const container = document.getElementById("messages");
  container.innerHTML = `<div class="empty">Loading messages...</div>`;

  try {
    const res = await fetch(API);
    const data = await res.json();

    if (!data.success) {
      container.innerHTML = `<div class="empty">Error: ${data.message}</div>`;
      return;
    }

    if (data.data.length === 0) {
      container.innerHTML = `<div class="empty">No messages yet.</div>`;
      return;
    }

    container.innerHTML = data.data.map(msg => `
      <div class="card" data-id="${msg.id}">
        <div class="card-header">
          <div>
            <h3>${escapeHtml(msg.sender_name)}</h3>
            <div class="meta">
              ${escapeHtml(msg.sender_email)} · 
              ${formatDate(msg.created_at)} · 
              <span class="badge ${msg.status}">${msg.status}</span>
            </div>
          </div>
        </div>

        <div class="message-text">${escapeHtml(msg.message)}</div>

        <div class="actions">
          <select onchange="updateStatus(${msg.id}, this.value)">
            <option value="new" ${msg.status === 'new' ? 'selected' : ''}>new</option>
            <option value="read" ${msg.status === 'read' ? 'selected' : ''}>read</option>
            <option value="replied" ${msg.status === 'replied' ? 'selected' : ''}>replied</option>
          </select>

          <button class="btn btn-danger" onclick="deleteMessage(${msg.id})">Delete</button>
        </div>
      </div>
    `).join("");

  } catch (err) {
    container.innerHTML = `<div class="empty">Network error. Check console.</div>`;
    console.error(err);
  }
}

async function updateStatus(id, status) {
  try {
    const res = await fetch(`${API}?id=${id}`, {
      method: "PUT",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({ status })
    });
    const data = await res.json();
    if (data.success) {
      loadMessages(); // refresh
    } else {
      alert(data.message || "Update failed");
    }
  } catch (err) {
    alert("Network error");
  }
}

async function deleteMessage(id) {
  if (!confirm("Are you sure you want to delete this message?")) return;

  try {
    const res = await fetch(`${API}?id=${id}`, { method: "DELETE" });
    const data = await res.json();
    if (data.success) {
      loadMessages();
    } else {
      alert(data.message || "Delete failed");
    }
  } catch (err) {
    alert("Network error");
  }
}

function escapeHtml(text) {
  const div = document.createElement("div");
  div.textContent = text;
  return div.innerHTML;
}

function formatDate(dateStr) {
  const d = new Date(dateStr);
  return d.toLocaleString();
}

document.getElementById("refreshBtn").addEventListener("click", loadMessages);
loadMessages();
async function loadMessages() {
    const res = await fetch('api/admin/get_messages.php');
    const data = await res.json();

    const tbody = document.getElementById('messages-body');
    tbody.innerHTML = '';

    if (data.length === 0) {
        tbody.innerHTML = '<tr><td colspan="5">No messages found</td></tr>';
        return;
    }

    data.forEach(msg => {
        const tr = document.createElement('tr');

        tr.innerHTML = `
            <td>${msg.name}</td>
            <td>${msg.email}</td>
            <td>${msg.message}</td>
            <td>${msg.created_at}</td>
            <td>
                <button class="btn btn-danger" onclick="deleteMessage(${msg.id})">
                    Delete
                </button>
            </td>
        `;

        tbody.appendChild(tr);
    });
}

async function deleteMessage(id) {
    if (!confirm('Delete this message?')) return;

    const form = new FormData();
    form.append('id', id);

    const res = await fetch('api/admin/delete_message.php', {
        method: 'POST',
        body: form
    });

    const data = await res.json();

    if (data.success) {
        loadMessages();
    } else {
        alert('Failed to delete message');
    }
}

document.addEventListener('DOMContentLoaded', loadMessages);

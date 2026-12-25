// admin_users.js
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('userSearch');
    const tableBody = document.getElementById('userTableBody');

    // Safety Check: Ensure elements exist before running logic
    if (!searchInput || !tableBody) return;

    // We use the variable 'rootUrl' which is defined in the PHP view
    searchInput.addEventListener('keyup', function () {
        const searchTerm = this.value.trim();

        // Prepare JSON data
        const payload = { query: searchTerm };

        fetch(rootUrl + '/admin/search_users_json', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(payload)
        })
            .then(response => response.json())
            .then(users => {
                // Clear the table
                tableBody.innerHTML = '';

                if (users.length === 0) {
                    tableBody.innerHTML = '<tr><td colspan="5" style="text-align:center; padding:20px; color:#777;">No students found with that ID or Name.</td></tr>';
                    return;
                }

                // Rebuild the table rows
                users.forEach(user => {

                    // Determine Status Color Class (Robust Logic)
                    let statusClass = 'status-pending'; // Default
                    if (user.status && user.status.toLowerCase() === 'approved') {
                        statusClass = 'status-approved';
                    } else if (user.status && user.status.toLowerCase() === 'rejected') {
                        statusClass = 'status-rejected';
                    }

                    // Build the Row HTML
                    const row = `
                <tr>
                    <td>
                        <strong>${escapeHtml(user.fullname)}</strong><br>
                        <small style="color:#777;">${escapeHtml(user.gender || 'N/A')}</small>
                    </td>
                    <td>
                        <span style="color:rgb(53,90,255); font-weight:bold;">${escapeHtml(user.student_id)}</span><br>
                        <small>${escapeHtml(user.department)}</small>
                    </td>
                    <td>
                        <div>&#9993; ${escapeHtml(user.email)}</div>
                        <div style="margin-top:4px;">&#128222; ${escapeHtml(user.mobile || 'N/A')}</div>
                    </td>
                    <td>
                        <span class="status-badge ${statusClass}">
                            ${escapeHtml(user.status)}
                        </span>
                    </td>
                    <td>
                        <a href="${rootUrl}/admin/edit_user/${user.id}" 
                            class="btn-action btn-edit">
                            Edit
                        </a>
                        ${deleteButton(rootUrl + '/admin/delete_user/' + user.id, 'Are you sure? This will PERMANENTLY remove this user from the database.')}
                    </td>
                </tr>
                `;

                    tableBody.innerHTML += row;
                });
            })
            .catch(error => {
                console.error('Error fetching search results:', error);
            });
    });
});
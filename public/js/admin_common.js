// Shared by admin_users.js and admin_products.js

// Show text a user typed as plain text, never as HTML.
// Text that was already encoded when it was saved (like &#39;) is left as it is.
function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&(?!(?:#\d+|#x[0-9a-f]+|[a-z][a-z0-9]*);)/gi, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

// Delete button as a protected form. 'csrfToken' is defined in the PHP view.
function deleteButton(url, question) {
    return `
        <form action="${escapeHtml(url)}" method="POST" style="display:inline;"
              data-confirm="${escapeHtml(question)}" onsubmit="return confirm(this.dataset.confirm);">
            <input type="hidden" name="csrf_token" value="${escapeHtml(csrfToken)}">
            <button type="submit" class="btn-action btn-reject">Delete</button>
        </form>`;
}

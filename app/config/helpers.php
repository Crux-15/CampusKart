<?php
// Print text a user typed as plain text, never as HTML.
// The last argument (false) is there because older rows were already encoded when saved.
function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', false);
}

// Secret code for this login session. Forms that change data send it back,
// so another website can't trigger those actions for a logged-in admin.
function csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field() {
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_valid() {
    return isset($_POST['csrf_token']) && is_string($_POST['csrf_token'])
        && hash_equals(csrf_token(), $_POST['csrf_token']);
}

/** 30000.00 becomes 30,000 */
function price($value) {
    return number_format((float) $value, fmod((float) $value, 1) == 0 ? 0 : 2);
}
?>

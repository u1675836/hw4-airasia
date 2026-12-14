<?php
require_once __DIR__.'/auth.php';
function require_role(string $role): void {
 if (($_SESSION['role'] ?? '') !== $role) { http_response_code(403); exit('Access denied.'); }
}

<?php
$hash = password_hash("admin123", PASSWORD_DEFAULT);
echo "Salin query SQL ini ke tab SQL phpMyAdmin:<br><br>";
echo "<code>UPDATE users SET password = '" . $hash . "' WHERE username = 'admin';</code>";

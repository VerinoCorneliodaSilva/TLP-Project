<?php
// Proteger a pasta de uploads
header('HTTP/1.0 403 Forbidden');
echo 'Acesso proibido.';
exit;
?>

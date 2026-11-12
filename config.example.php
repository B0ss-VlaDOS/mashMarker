<?php
// Copy OUTSIDE DocumentRoot, e.g. /etc/mesh-journal/config.php.
// Set MESH_CONFIG to that filename in Apache or PHP-FPM.
return [
    'MESH_DATA_DIR'=>'/var/lib/mesh-journal',
    'MESH_ALLOW_REMOTE'=>false,
    'MESH_PASSWORD_HASH'=>'',
    'MESH_SESSION_IDLE'=>3600,
    'MESH_RETENTION_DAYS'=>30,
    'MESH_PAUSE_MS'=>800,
];

<?php

declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';

json_response([
    'success' => false,
    'error' => 'Module nuclei à venir. Les cibles resteront limitées aux domaines autorisés.',
], 501);

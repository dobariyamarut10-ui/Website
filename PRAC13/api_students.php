<?php
/**
 * Practical 13: Dedicated Students JSON API endpoint
 * Delegates to api.php with entity=students
 */
$_GET['entity'] = 'students';
require_once __DIR__ . '/api.php';

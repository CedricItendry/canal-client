<?php
require_once __DIR__ . '/../../core/Auth.php';

Auth::deconnecter();
Response::json(['ok' => true]);
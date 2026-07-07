<?php
require_once __DIR__ . '/includes/bootstrap.php';
session_destroy();
session_start();
flash('success', 'Logged out successfully.');
redirect('/index.php');

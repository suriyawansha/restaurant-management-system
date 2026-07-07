<?php
require_once __DIR__ . '/../includes/bootstrap.php';
requireRole('staff', 'admin');
redirect('/staff/order-queue.php');

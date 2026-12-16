<?php

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

include __DIR__ . '/../controller/payments/payments.php';

$pay = new PayMents();

echo $pay->connect();



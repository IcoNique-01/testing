<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $raw_input = file_get_contents('php://input');
    $reverse = json_decode($raw_input, true);

    $first_name = $reverse['first_name'] ?? '';
    $last_name = $reverse['last_name'] ?? '';
    $email = $reverse['email'] ?? '';

    if(empty($first_name) || empty($last_name) || empty($email)){
        echo json_encode(['success' => false, 'message' => 'Fill all my fields.']);
        exit();
    }
    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        echo json_encode(['success' => false, 'message' => 'Input a valid email.']);
        exit();
    }

    echo json_encode(['success' => true, 'message' => 'Authentication successfully']);
    exit();
} else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access Detected']);
    exit();
}
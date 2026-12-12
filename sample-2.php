<?php

if($_SERVER['REQUEST_METHOD'] === "POST"){
    $file = file_get_contents('php://input');
    $drop = json_decode($file, true);

    
}else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access detected']);
    exit();
}
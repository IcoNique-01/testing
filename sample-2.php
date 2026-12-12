<?php

if($_SERVER['REQUEST_METHOD'] === "POST"){

}else {
    echo json_encode(['success' => false, 'message' => 'Unauthorized Access detected']);
    exit();
}
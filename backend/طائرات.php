<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    '/get' => 'getPlanes',
    '/add' => 'addPlane',
    '/edit/:id' => 'editPlane',
    '/delete/:id' => 'deletePlane'
);

// Route the request
$match = false;
foreach ($routes as $route => $func) {
    if (strpos($route, '/') !== false) {
        $routeParts = explode('/', $route);
        $uriParts = explode('/', $_SERVER['REQUEST_URI']);
        if (count($routeParts) == count($uriParts)) {
            $match = true;
            for ($i = 0; $i < count($routeParts); $i++) {
                if ($routeParts[$i] != $uriParts[$i]) {
                    $match = false;
                    break;
                }
            }
        }
    } else {
        if ($_SERVER['REQUEST_URI'] == $route) {
            $match = true;
        }
    }
    if ($match) {
        break;
    }
}

if ($match) {
    $func = $routes[$route];
    $func();
} else {
    http_response_code(404);
    echo json_encode(array('error' => 'Not Found'));
}

function getPlanes() {
    global $db;
    $stmt = $db->prepare('SELECT * FROM طائرات');
    $stmt->execute();
    $planes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($planes);
}

function addPlane() {
    global $db;
    if (!isset($input['name']) || !isset($input['model']) || !isset($input['year'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $name = $db->quote($input['name']);
    $model = $db->quote($input['model']);
    $year = $db->quote($input['year']);
    $stmt = $db->prepare('INSERT INTO طائرات (name, model, year) VALUES (:name, :model, :year)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':model', $model);
    $stmt->bindParam(':year', $year);
    if ($stmt->execute()) {
        http_response_code(201);
        echo json_encode(array('message' => 'Plane added successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to add plane'));
    }
}

function editPlane() {
    global $db;
    $id = $_GET['id'];
    if (!is_numeric($id)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        return;
    }
    if (!isset($input['name']) || !isset($input['model']) || !isset($input['year'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    $name = $db->quote($input['name']);
    $model = $db->quote($input['model']);
    $year = $db->quote($input['year']);
    $stmt = $db->prepare('UPDATE طائرات SET name = :name, model = :model, year = :year WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':model', $model);
    $stmt->bindParam(':year', $year);
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Plane updated successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to update plane'));
    }
}

function deletePlane() {
    global $db;
    $id = $_GET['id'];
    if (!is_numeric($id)) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        return;
    }
    if ($_SESSION['role'] != 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        return;
    }
    $stmt = $db->prepare('DELETE FROM طائرات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    if ($stmt->execute()) {
        http_response_code(200);
        echo json_encode(array('message' => 'Plane deleted successfully'));
    } else {
        http_response_code(500);
        echo json_encode(array('error' => 'Failed to delete plane'));
    }
}
<?php
require 'config.php';

// Read and clean the form input
function clean($field)
{
    return trim($_POST[$field] ?? '');
}

// ---------- CREATE ----------
function CreateStd($conn)
{
    $fullname = clean('fullname');
    $phone = clean('phone');
    $password = $_POST['Password'] ?? '';

    if ($fullname == "" || trim($password) == "") {
        return ["status" => false, "message" => "Fullname and password are required"];
    }

    // Check whether the student already exists
    $check = $conn->execute_query("SELECT id FROM students WHERE fullname = ?", [$fullname]);
    if ($check->num_rows > 0) {
        return ["status" => false, "message" => "Student already exists"];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO students (fullname, passwords, phone) VALUES (?, ?, ?)";
    $conn->execute_query($sql, [$fullname, $hash, $phone]);

    return [
        "status" => true,
        "message" => "Student registered successfully",
        "data" => ["id" => $conn->insert_id, "fullname" => $fullname, "phone" => $phone]
    ];
}

// ---------- READ ALL ----------
function ReadAll($conn)
{
    $sql = "SELECT id, fullname, phone FROM students ORDER BY id";
    $result = $conn->query($sql);
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    return [
        "status" => true,
        "message" => $result->num_rows . " Students retrieved successfully",
        "data" => $students
    ];
}

// ---------- FIND BY ID ----------
function readone($conn)
{
    $id = (int)($_POST['id'] ?? 0);
    $sql = "SELECT id, fullname, phone FROM students WHERE id = ?";
    $result = $conn->execute_query($sql, [$id]);

    if ($result->num_rows == 0) {
        return ["status" => false, "message" => "students not found"];
    }

    return [
        "status" => true,
        "message" => "Student found",
        "data" => $result->fetch_assoc()
    ];
}

// ---------- FIND BY NAME ----------
function readname($conn)
{
    $fullname = clean('fullname');
    if ($fullname == "") {
        return ["status" => false, "message" => "Enter a name to search"];
    }

    // Match any part of the student's name
    $sql = "SELECT id, fullname, phone FROM students WHERE fullname LIKE ? ORDER BY id";
    $result = $conn->execute_query($sql, ["%" . $fullname . "%"]);

    if ($result->num_rows == 0) {
        return ["status" => false, "message" => "students"];
    }

    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    return [
        "status" => true,
        "message" => $result->num_rows . " Students retrieved successfully",
        "data" => $students
    ];
}

// ---------- UPDATE ----------
function updatestd($conn)
{
    $id = (int)($_POST['id'] ?? 0);
    $fullname = clean('fullname');
    $phone = clean('phone');
    $password = $_POST['Password'] ?? '';

    if ($fullname == "" || trim($password) == "") {
        return ["status" => false, "message" => "Fullname and password are required"];
    }

    $check = $conn->execute_query("SELECT id FROM students WHERE id = ?", [$id]);
    if ($check->num_rows == 0) {
        return ["status" => false, "message" => "students not found"];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $sql = "UPDATE students SET fullname = ?, passwords = ?, phone = ? WHERE id = ?";
    $conn->execute_query($sql, [$fullname, $hash, $phone, $id]);

    return ["status" => true, "message" => "Student updated successfully"];
}

// ---------- DELETE ----------
function deletestd($conn)
{
    $id = (int)($_POST['id'] ?? 0);
    $conn->execute_query("DELETE FROM students WHERE id = ?", [$id]);

    if ($conn->affected_rows == 0) {
        return ["status" => false, "message" => "students not found"];
    }

    return ["status" => true, "message" => "Student Deleted"];
}

// ---------- DISPLAY INFORMATION ----------
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    if ($action == 'createstd') {
        $response = CreateStd($conn);
    } elseif ($action == 'updatestd') {
        $response = updatestd($conn);
    } elseif ($action == 'deleteone') {
        $response = deletestd($conn);
    } elseif ($action == 'readone') {
        $response = readone($conn);
    } elseif ($action == 'readall') {
        $response = ReadAll($conn);
    } elseif ($action == 'readname') {
        $response = readname($conn);
    } else {
        $response = ["status" => false, "message" => "Invalid action"];
    }

    echo json_encode($response, JSON_PRETTY_PRINT);
}

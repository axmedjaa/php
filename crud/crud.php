
<?php
require 'config.php';

function clean($conn, $field)
{
    return trim($_POST[$field] ?? '');
}

function createstd($conn)
{
    $fullname = clean($conn, 'fullname');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');

    if ($fullname == "" || $password == "" || $phone == "") {
        return [
            "status" => false,
            "message" => "fullname, password and phone are required"
        ];
    }

    $check = $conn->query("SELECT id FROM students WHERE fullname='$fullname'");

    if ($check->num_rows > 0) {
        return [
            "status" => false,
            "message" => "student already exists"
        ];
    }

    $sql = "INSERT INTO students (fullname,password,phone)
            VALUES('$fullname',PASSWORD('$password'),'$phone')";

    if ($conn->query($sql)) {
        return [
            "status" => true,
            "message" => "student registered successfully",
            "data" => [
                "id" => $conn->insert_id
            ]
        ];
    }

    return [
        "status" => false,
        "message" => "registration failed"
    ];
}

function readAll($conn)
{

    $sql = "SELECT id,fullname,phone FROM students ORDER BY id DESC";
    $result = $conn->query($sql);
    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    return [
        'status' => true,
        'message' => $result->num_rows . ' student found',
        'data' => $students
    ];
}

function readOne($conn)
{

    $id = (int)($_POST['id'] ?? 0);

    $sql = "SELECT id,fullname,phone FROM students WHERE id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        return [
            'status' => false,
            'message' => 'student not found'
        ];
    }

    return [
        'status' => true,
        'message' => 'student found',
        'data' => $result->fetch_assoc()
    ];
}
// READ STUDENT BY NAME
function readname($conn)
{

    $fullname = clean($conn, 'fullname');

    if ($fullname == "") {
        return [
            'status' => false,
            'message' => 'fullname is required'
        ];
    }

    $sql = "SELECT id,fullname,phone FROM students
          WHERE fullname LIKE '%$fullname%'";

    $result = $conn->query($sql);

    $students = [];

    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }

    if (count($students) == 0) {
        return [
            'status' => false,
            'message' => 'students not found'
        ];
    }

    return [
        'status' => true,
        'message' => 'students found',
        'data' => $students
    ];
}
function countStudents($conn)
{

    $sql = "SELECT COUNT(*) AS total FROM students";
    $result = $conn->query($sql);
    $row = $result->fetch_assoc();

    return [
        'status' => true,
        'message' => 'total students',
        'data' => [
            'total' => $row['total']
        ]
    ];
}
function update($conn)
{

    $id = (int)($_POST['id'] ?? 0);
    $fullname = clean($conn, 'fullname');
    $password = clean($conn, 'password');
    $phone = clean($conn, 'phone');

    if ($id == 0 || $fullname == "" || $password == "" || $phone == "") {
        return [
            'status' => false,
            'message' => 'id, fullname, password and phone are required'
        ];
    }

    $sql = "UPDATE students SET fullname='$fullname',
          password=PASSWORD('$password'),
          phone='$phone' WHERE id=$id";

    if ($conn->query($sql)) {
        return [
            'status' => true,
            'message' => 'student updated successfully'
        ];
    }

    return [
        'status' => false,
        'message' => 'student update failed'
    ];
}

function delete($conn)
{

    $id = (int)($_POST['id'] ?? 0);

    $sql = "SELECT id from students where id=$id";
    $result = $conn->query($sql);

    if ($result->num_rows == 0) {
        return [
            'status' => false,
            'message' => 'student not found'
        ];
    }

    $del = "DELETE from students where id=$id";

    if ($conn->query($del)) {
        return [
            'status' => true,
            'message' => 'student deleted successfully'
        ];
    }

    return [
        'status' => false,
        'message' => 'delete failed'
    ];
}

// MAIN REQUEST HANDLER

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    if ($_POST['action'] == 'createstd') {
        $response = createstd($conn);
    } else if ($_POST['action'] == 'updatestd') {
        $response = update($conn);
    } else if ($_POST['action'] == 'deleteone') {
        $response = delete($conn);
    } else if ($_POST['action'] == 'readname') {
        $response = readname($conn);
    } else if ($_POST['action'] == 'readone') {
        $response = readOne($conn);
    } else if ($_POST['action'] == 'count') {
        $response = countStudents($conn);
    } else if ($_POST['action'] == 'readall') {
        $response = readAll($conn);
    } else {
        $response = [
            'status' => false,
            'message' => 'invalid action'
        ];
    }

    header('content-type:application/json');

    echo json_encode([
        "students" => $response
    ], JSON_PRETTY_PRINT);
}

?>

<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

require "db.php";

$method = $_SERVER["REQUEST_METHOD"];
$id = isset($_GET["id"]) ? (int)$_GET["id"] : null;

if ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);

    if (empty($data["sender_name"]) || empty($data["sender_email"]) || empty($data["message"])) {
        echo json_encode(["success" => false, "message" => "All fields are required"]);
        exit;
    }

    $stmt = $pdo->prepare("
        INSERT INTO messages (sender_name, sender_email, message)
        OUTPUT INSERTED.id
        VALUES (?, ?, ?)
    ");
    
    $stmt->execute([
        htmlspecialchars(trim($data["sender_name"])),
        filter_var(trim($data["sender_email"]), FILTER_SANITIZE_EMAIL),
        htmlspecialchars(trim($data["message"]))
    ]);

    $newId = $stmt->fetchColumn();

    echo json_encode([
        "success" => true,
        "message" => "Message sent successfully!",
        "id" => $newId
    ]);
    exit;
}


if ($method === "GET") {
    if ($id) {
        $stmt = $pdo->prepare("SELECT * FROM messages WHERE id = ?");
        $stmt->execute([$id]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($row 
            ? ["success" => true, "data" => $row] 
            : ["success" => false, "message" => "Message not found"]
        );
    } else {
        $stmt = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC");
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode(["success" => true, "data" => $rows]);
    }
    exit;
}


if ($method === "PUT") {
    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID is required"]);
        exit;
    }

    $data = json_decode(file_get_contents("php://input"), true);

    $stmt = $pdo->prepare("
        UPDATE messages 
        SET sender_name = ?, 
            sender_email = ?, 
            message = ?, 
            status = ?
        WHERE id = ?
    ");
    
    $stmt->execute([
        htmlspecialchars(trim($data["sender_name"] ?? "")),
        filter_var(trim($data["sender_email"] ?? ""), FILTER_SANITIZE_EMAIL),
        htmlspecialchars(trim($data["message"] ?? "")),
        $data["status"] ?? "new",
        $id
    ]);

    echo json_encode(["success" => true, "message" => "Message updated successfully"]);
    exit;
}

if ($method === "DELETE") {
    if (!$id) {
        echo json_encode(["success" => false, "message" => "ID is required"]);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);

    echo json_encode(["success" => true, "message" => "Message deleted successfully"]);
    exit;
}

echo json_encode(["success" => false, "message" => "Invalid request method"]);
?>
<?php
//require_once "vendor/econea/nusoap/src/nusoap.php";
require_once "config/database.php";
// Lógica del servicio
function SelectUsersService() {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM users");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return array("error" => $e->getMessage());
    }
}

// Lógica del servicio
function UpdateUserService($data) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("UPDATE users SET user_name = :user_name, lastname = :lastname, doc_type_id = :doc_type_id, usu_correo = :usu_correo, num_doc = :num_doc, address = :address, phone = :phone WHERE user_id = :user_id");
        $stmt->execute([
            ':user_id' => $data['user_id'],
            ':user_name' => $data['user_name'],
            ':lastname'  => $data['lastname'],
            ':doc_type_id' => $data['doc_type_id'],
            ':usu_correo' => $data['usu_correo'],
            ':num_doc'   => $data['num_doc'],
            ':address'   => $data['address'],
            ':phone'     => $data['phone']
        ]);
        return "Usuario Actualizado correctamente";
    } catch (PDOException $e) {
        return array("error" => $e->getMessage());
    }
}

// Lógica del servicio
function SelectUserService($data) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = :user_id");
        $stmt->execute([
            ':user_id' => $data['user_id']
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return array("error" => $e->getMessage());
    }
}

// Lógica del servicio
function InsertUserService($data) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("INSERT INTO users (user_name, lastname, doc_type_id, usu_correo, num_doc, address, phone, created_date)
                               VALUES (:user_name, :lastname, :doc_type_id, :usu_correo, :num_doc, :address, :phone, NOW())");

        $stmt->execute([
            ':user_name' => $data['user_name'],
            ':lastname'  => $data['lastname'],
            ':doc_type_id' => $data['doc_type_id'],
            ':usu_correo' => $data['usu_correo'],
            ':num_doc'   => $data['num_doc'],
            ':address'   => $data['address'],
            ':phone'     => $data['phone']
        ]);

        return "Usuario insertado correctamente";
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}

// Lógica del servicio
function DeleteUserService($data) {
    global $pdo;

    try {
        $stmt = $pdo->prepare("DELETE FROM users WHERE user_id = :user_id");
        $stmt->execute([
            ':user_id' => $data['user_id']
        ]);
        return "Usuario eliminado correctamente";
    } catch (PDOException $e) {
        return array("error" => $e->getMessage());
    }
}

<?php

include("connect.php");


$id = $_GET['id'];

    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT cantidad FROM carrito WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_STR);
    $stmt->execute();

    $cant = $stmt->fetchColumn();

    if ($cant > 1) { $sql=
"UPDATE carrito
 SET cantidad = cantidad - 1  WHERE id=$id;";
    } else {
$sql = "DELETE FROM carrito WHERE id=$id ;";
       
    }


if ($conn->query($sql) === TRUE) {
    header("Location: carrito.php");
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>

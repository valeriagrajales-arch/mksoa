<?php

include("connect.php");

$id = $_GET['id'];


    $pdo = new PDO("mysql:host=$servername;dbname=$database;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $stmt = $pdo->prepare("SELECT COUNT(*) FROM carrito WHERE id = :id");
    $stmt->bindParam(":id", $id, PDO::PARAM_STR);
    $stmt->execute();

    $count = $stmt->fetchColumn();

    if ($count > 0) { $sql=
"UPDATE carrito
 SET cantidad = cantidad + 1 WHERE id=$id;";} else {
$sql = "INSERT INTO carrito (nombre, precio, cantidad, id) VALUES ('$nombre', '$precio', 1 ,'$id')";
 }


if ($conn->query($sql) === TRUE) {
    header("Location: carrito.php");
} else {
    echo "Error: " . $conn->error;
}
$conn->close();
?>

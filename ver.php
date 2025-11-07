
<?php
include("connect.php");

$sql = "SELECT * FROM carrito";
$result = $conn->query($sql);

echo '<table class="table table-bordered table-striped mt-3">';
echo '<thead class="table-dark">

        <tr>
            <th>NOMBRE</th>
            <th>PRECIO</th>
            <th>CANTIDAD</th>
            <th>ID</th>
            <th>Acciones</th>
        </tr>
      </thead>';
echo '<tbody>';

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['nombre']}</td>
            <td>{$row['precio']}</td>
            <td>{$row['cantidad']}</td>
            <td>{$row['id']}</td>
            <td>
                <a href='mas.php?id={$row['id']}' class='btn btn-danger btn-sm' >+1</a>
               <a href='menos.php?id={$row['id']}' class='btn btn-danger btn-sm' >-1</a>
            </td>
          </tr>";
}
echo '</tbody></table>';
$conn->close();
?>


<?php
require 'db.php';

$search = $_GET['search'] ?? '';

$sql = "SELECT * FROM bookings 
        WHERE name LIKE ? OR event LIKE ? 
        ORDER BY id DESC";

$stmt = $conn->prepare($sql);
$like = "%$search%";
$stmt->bind_param("ss", $like, $like);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
?>
<tr>
  <td><?= $row['id'] ?></td>
  <td><?= htmlspecialchars($row['name']) ?></td>
  <td><?= $row['event'] ?></td>
  <td>₹<?= $row['total'] ?></td>
  <td><?= $row['status'] ?></td>
  <td>
    <button class="btn approve" onclick="update(<?= $row['id'] ?>,'Approved')">Approve</button>
    <button class="btn reject" onclick="update(<?= $row['id'] ?>,'Rejected')">Reject</button>
    <button class="btn delete" onclick="deleteBooking(<?= $row['id'] ?>)">Delete</button>
  </td>
</tr>
<?php } ?>
<?php
session_start();

if (!isset($_SESSION['admin'])) {
  header("Location: admin_login.html");
  exit();
}

require 'db.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="datastyle.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
</head>

<body class="admin-page">

<div class="admin-sidebar">
  <div class="sidebar-header">
    <div class="logo-circle">EH</div>
    <h2>Admin Panel</h2>
  </div>

  <div class="sidebar-menu">
    <a href="#" class="active-link" onclick="showSection('b', this)">
      <span class="icon">📅</span> Bookings
    </a>
    <a href="#" onclick="showSection('p', this)">
      <span class="icon">💳</span> Payments
    </a>
    <a href="#" onclick="showSection('u', this)">
      <span class="icon">👥</span> Users
    </a>
    <a href="#" onclick="showSection('e', this)">
      <span class="icon">✉️</span> Enquiries
    </a>
  </div>

  <div class="sidebar-footer">
    <a href="logout.php" class="logout-btn">
      <span class="icon">🚪</span> Logout
    </a>
  </div>
</div>

<div class="main">

  <div class="top-nav">
    <div class="nav-title">Dashboard Overview</div>
    <div class="admin-profile">
      <span class="status-dot"></span>
      <span>Admin Active</span>
    </div>
  </div>

  <div class="dashboard-content">
    <div id="b" class="section active">
      <div class="section-header">
        <div class="header-left">
          <h2>Recent Bookings</h2>
          <p id="lastUpdate" class="subtitle-text"></p>
        </div>
        <div class="header-right">
          <div class="search-container">
            <input type="text" id="searchBox" placeholder="Search by name or event..." onkeyup="searchBookings()">
          </div>
        </div>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Name</th>
              <th>Event</th>
              <th>Total</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="bookingTable"></tbody>
        </table>
      </div>
    </div>

    <div id="p" class="section">
      <div class="section-header">
        <h2>Payments History</h2>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>ID</th><th>Name</th><th>Total</th><th>Status</th></tr>
          </thead>
          <tbody>
          <?php
          $res = $conn->query("SELECT id,name,total,status FROM bookings ORDER BY id DESC");
          while($p = $res->fetch_assoc()){
              $paymentStatus = $p['status'];
              if ($paymentStatus === 'Approved') {
                  $paymentStatus = 'Complete';
              }
          ?>
          <tr>
            <td>#<?= $p['id']?></td>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td class="amount">₹<?= number_format($p['total']) ?></td>
            <td>
                <span class="status <?= strtolower($paymentStatus) ?>">
                  <?= $paymentStatus ?>
                </span>
            </td>
          </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <div id="u" class="section">
      <div class="section-header">
        <h2>Registered Users</h2>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th></tr>
          </thead>
          <tbody>
          <?php
          $users = $conn->query("SELECT * FROM users ORDER BY id DESC");
          while($u = $users->fetch_assoc()){
          ?>
          <tr>
            <td>#<?= $u['id']?></td>
            <td><?= htmlspecialchars($u['name']) ?></td>
            <td><?= htmlspecialchars($u['email']) ?></td>
          </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>

    <div id="e" class="section">
      <div class="section-header">
        <h2>User Enquiries</h2>
      </div>

      <div class="table-wrapper">
        <table>
          <thead>
            <tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Event</th><th>Message</th></tr>
          </thead>
          <tbody>
          <?php
          $res = $conn->query("SELECT * FROM enquiries ORDER BY id DESC");
          while($row = $res->fetch_assoc()){
          ?>
          <tr>
            <td>#<?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['email']) ?></td>
            <td><?= $row['phone'] ?></td>
            <td><span class="event-tag"><?= $row['event'] ?></span></td>
            <td class="message-cell"><?= htmlspecialchars($row['message']) ?></td>
          </tr>
          <?php } ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>

$(function() {
  loadBookings();
});

function showSection(id, el){
  $(".section").removeClass("active");
  $("#" + id).addClass("active");
}

function loadBookings(query = ""){
  $.get("fetch_bookings.php", {search: query}, function(data){
    $("#bookingTable").html(data);
    $("#lastUpdate").text("Updated: " + new Date().toLocaleTimeString());
  });
}

function searchBookings(){
  let q = $("#searchBox").val();
  loadBookings(q);
}

function update(id, status){
  $.post("update_status.php", {id:id, status:status}, function(res){
    if(res.trim() === "success"){
      loadBookings();
    } else {
      alert("Error");
    }
  });
}

function deleteBooking(id){
  if(confirm("Are you sure you want to delete this booking?")){
    $.post("delete_booking.php", {id:id}, function(res){
      if(res.trim() === "success"){
        loadBookings();
      } else {
        alert("Delete failed");
      }
    });
  }
}

</script>

</body>
</html>     
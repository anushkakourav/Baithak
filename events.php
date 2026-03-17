<?php
session_start();

// Only logged-in users can view events
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

include "backend/db.php";

$sql    = "SELECT * FROM mushayara ORDER BY date ASC";
$result = mysqli_query($conn, $sql);
$now    = new DateTime();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Upcoming Mushayaras | Baithak</title>
  <link rel="stylesheet" href="css/event-style.css">
</head>
<body>

<header class="site-header">
  <h1>Baithak</h1>
  <nav class="site-nav">
    <a href="index.html">Home</a>
    <a href="events.php" aria-current="page">Upcoming Mushayaras</a>
    <a href="event.html">Create Event</a>
    <a href="live.php">Live Mushayara</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main class="form-container">
  <h2>Upcoming Mushayaras</h2>

  <?php if (mysqli_num_rows($result) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
      <?php
        $eventTime = new DateTime($row['date']);
        $canJoin   = $eventTime <= $now;
      ?>
      <div class="event-card">
        <h3><?php echo htmlspecialchars($row['title']); ?></h3>
        <p><?php echo nl2br(htmlspecialchars($row['description'])); ?></p>
        <p><strong>Date &amp; Time:</strong> <?php echo htmlspecialchars($row['date']); ?></p>
        <p><strong>Host:</strong> <?php echo htmlspecialchars($row['host']); ?></p>
        <p><strong>Room ID:</strong> <code><?php echo htmlspecialchars($row['room_id']); ?></code></p>

        <?php if ($canJoin): ?>
          <a href="live.php?room=<?php echo urlencode($row['room_id']); ?>" class="btn-primary">
            Join Live
          </a>
        <?php else: ?>
          <button class="btn-disabled" disabled>
            Starts at: <?php echo htmlspecialchars($row['date']); ?>
          </button>
        <?php endif; ?>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p>No Mushayaras scheduled yet! <a href="event.html">Create one</a>.</p>
  <?php endif; ?>
</main>

<footer class="site-footer">
  <p>&copy; 2025 Baithak. All rights reserved.</p>
</footer>

</body>
</html>

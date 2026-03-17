<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: index.html");
    exit();
}

include "backend/db.php";

$room = $_GET['room'] ?? '';
$event = null;

if ($room !== '') {
    $stmt = $conn->prepare("SELECT * FROM mushayara WHERE room_id = ?");
    $stmt->bind_param("s", $room);
    $stmt->execute();
    $res = $stmt->get_result();
    $event = $res->fetch_assoc();
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Live Mushayara | Baithak</title>
  <link rel="stylesheet" href="css/event-style.css">
</head>
<body>
<header class="site-header">
  <h1>Baithak</h1>
  <nav class="site-nav">
    <a href="index.html">Home</a>
    <a href="events.php">Upcoming Mushayaras</a>
    <a href="event.html">Create Event</a>
    <a href="live.php" aria-current="page">Live Mushayara</a>
    <a href="backend/logout.php">Logout</a>
  </nav>
</header>

<main class="form-container">
  <section class="welcome-section">
    <?php if ($room && $event): ?>
  <?php
    // Current time vs event time
    $now       = new DateTime();
    $eventTime = new DateTime($event['date']);
    $canJoinNow = $eventTime <= $now;

    // Find this user's role in this room (if they joined via join_event.php)
    $userRole = null;
    if (isset($_SESSION['user_id'])) {
        $uid  = $_SESSION['user_id'];
        $stmtRole = $conn->prepare("SELECT role FROM participants WHERE user_id = ? AND room_id = ? LIMIT 1");
        $stmtRole->bind_param("is", $uid, $room);
        $stmtRole->execute();
        $resRole = $stmtRole->get_result();
        if ($rowRole = $resRole->fetch_assoc()) {
            $userRole = $rowRole['role'];
        }
        $stmtRole->close();
    }

    // Check if this user is the host of this event
    $isHostUser = ($_SESSION['user_name'] === $event['host'] || $userRole === 'Host');
  ?>

  <h2 id="welcomeMsg">
    Welcome <?php echo htmlspecialchars($_SESSION['user_name']); ?>, you are viewing room <?php echo htmlspecialchars($room); ?>
  </h2>
  <p><strong>Event:</strong> <?php echo htmlspecialchars($event['title']); ?></p>
  <p><strong>Host:</strong> <?php echo htmlspecialchars($event['host']); ?></p>
  <p><strong>Date &amp; Time:</strong> <?php echo htmlspecialchars($event['date']); ?></p>

  <?php if ($canJoinNow): ?>
      <!-- ✅ Event time reached: everyone can join Zoom -->
      <a href="<?php echo htmlspecialchars($event['zoom_link']); ?>" target="_blank" class="btn-primary">
        Join via Zoom
      </a>
  <?php else: ?>
      <?php if ($isHostUser): ?>
          <!-- 🧑‍🎤 Host view before time -->
          <p style="margin-top:1rem;">
            You are the host. This Mushayara is scheduled for 
            <strong><?php echo htmlspecialchars($event['date']); ?></strong>.<br>
            Participants and audience will only be able to join at that time.
          </p>
      <?php else: ?>
          <!-- 👥 Participant/Audience view before time -->
          <p style="margin-top:1rem; color:#b91c1c;">
            The Mushayara has not started yet.<br>
            It is scheduled on <strong><?php echo htmlspecialchars($event['date']); ?></strong>.<br>
            Please join at the scheduled time.
          </p>
      <?php endif; ?>
  <?php endif; ?>

<?php else: ?>
      <h2>Welcome to the Live Mushayara</h2>
      <p>Enter a Room ID to join a live session.</p>
    <?php endif; ?>
  </section>

  <!-- Join Form (for when room is not yet chosen) -->
  <?php if (!$room): ?>
    <section class="join-section">
      <h2>Join a Mushayara</h2>
      <form action="backend/join_event.php" method="POST">
        <fieldset>
          <p>You are joining as: <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></p>
        </fieldset>
        <fieldset>
          <label for="room">Room ID (e.g., MUS123)</label>
          <input type="text" id="room" name="room" placeholder="Enter Room ID" required />
        </fieldset>
        <fieldset>
          <label for="role">Your Role</label>
          <select id="role" name="role" required>
            <option value="Participant">Participant (Poet)</option>
            <option value="Audience">Audience</option>
            <option value="Host">Host (only if you created this event)</option>
          </select>
        </fieldset>
        <button type="submit" class="btn-primary">Join Live</button>
      </form>
    </section>
  <?php endif; ?>

  <!-- Participants list (only when in a room) -->
  <?php if ($room && $event): ?>
    <section class="participants-section">
      <h3>Participants in Room <?php echo htmlspecialchars($room); ?></h3>
      <ul id="participantsList">
        <!-- Filled by JS -->
      </ul>
    </section>
  <?php endif; ?>
</main>

<footer class="site-footer">
  <p>&copy; 2025 Baithak. All rights reserved.</p>
</footer>

<?php if ($room && $event): ?>
<script>
  async function loadParticipants() {
    try {
      const res = await fetch('backend/get_participants.php?room=<?php echo urlencode($room); ?>');
      const data = await res.json();
      const list = document.getElementById('participantsList');
      list.innerHTML = '';

      if (data.length === 0) {
        const li = document.createElement('li');
        li.textContent = 'No participants yet.';
        list.appendChild(li);
        return;
      }

      data.forEach(p => {
        const li = document.createElement('li');
        li.textContent = `${p.username} (${p.role})`;
        list.appendChild(li);
      });
    } catch (e) {
      console.error(e);
    }
  }

  loadParticipants();
  setInterval(loadParticipants, 5000); // refresh every 5 seconds
</script>
<?php endif; ?>

</body>
</html>

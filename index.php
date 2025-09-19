<?php
session_start();

// Initialize participants array in session
if (!isset($_SESSION['participants'])) {
    $_SESSION['participants'] = array();
}

// Handle form submission (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['register'])) {
        // Register new participant (compatible with older PHP)
        $name  = isset($_POST['name'])  ? trim($_POST['name'])  : '';
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';

        if ($name !== '' && $email !== '') {
            $_SESSION['participants'][] = array(
                'name'  => htmlspecialchars($name, ENT_QUOTES, 'UTF-8'),
                'email' => htmlspecialchars($email, ENT_QUOTES, 'UTF-8'),
            );
        }
    } elseif (isset($_POST['clear'])) {
        // Clear all participants
        $_SESSION['participants'] = array();
    } elseif (isset($_POST['delete'])) {
        // Delete one participant
        $id = intval($_POST['delete']);
        if (isset($_SESSION['participants'][$id])) {
            unset($_SESSION['participants'][$id]);
            // Reindex array so IDs stay consistent
            $_SESSION['participants'] = array_values($_SESSION['participants']);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Event Registration</title>
</head>
<body>
    <h2>Register</h2>
    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit" name="register">Register</button>
    </form>

    <h2>Registered Participants</h2>
    <?php if (!empty($_SESSION['participants'])): ?>
        <ul>
            <?php foreach ($_SESSION['participants'] as $index => $participant): ?>
                <li>
                    <?php echo $participant['name']; ?>
                    - <a href="event.php?user=<?php echo $index; ?>">View Details</a>

                    <!-- Delete button -->
                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="display:inline;">
                        <button type="submit" name="delete" value="<?php echo $index; ?>"
                                onclick="return confirm('Delete this participant?');">
                            Delete
                        </button>
                    </form>
                </li>
            <?php endforeach; ?>
        </ul>

        <!-- Clear All button -->
        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" style="margin-top:10px;">
            <button type="submit" name="clear" onclick="return confirm('Clear all participants?');">
                Clear All
            </button>
        </form>
    <?php else: ?>
        <p>No participants registered yet.</p>
    <?php endif; ?>
</body>
</html>

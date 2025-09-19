<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = intval($_POST['delete']);
    if (isset($_SESSION['participants'][$id])) {
        unset($_SESSION['participants'][$id]);
        $_SESSION['participants'] = array_values($_SESSION['participants']); 
    }

    header("Location: index.php");
    exit;
}


$details = null;
$id = null;
if (isset($_GET['user'])) {
    $id = intval($_GET['user']);
    if (isset($_SESSION['participants'][$id])) {
        $details = $_SESSION['participants'][$id];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Participant Details</title>
</head>
<body>
    <h2>Participant Details</h2>
    <?php if ($details): ?>
        <p><strong>Name:</strong> <?php echo $details['name']; ?></p>
        <p><strong>Email:</strong> <?php echo $details['email']; ?></p>

       
        <form method="POST" action="">
            <button type="submit" name="delete" value="<?php echo $id; ?>" 
                    onclick="return confirm('Delete this participant?');">
                Delete Participant
            </button>
        </form>
    <?php else: ?>
        <p>User not found.</p>
    <?php endif; ?>

    <p><a href="index.php">Back to Registration</a></p>
</body>
</html>

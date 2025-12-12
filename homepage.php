<?php
// Start the session
session_start();

// Include required functions
require_once 'includes/functions.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

// Initialize database
$db = new Database();

// Handle form submission
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['content'])) {
    $content = trim($_POST['content']); // Trim whitespace
    if (!empty($content)) {
        // Sanitize the content before saving
        $sanitizedContent = htmlspecialchars($content, ENT_QUOTES, 'UTF-8');
        $result = $db->createPost($_SESSION['user_id'], $sanitizedContent);

        if ($result) {
            $message = "<p style='color: green;'>Posted successfully.</p>";
        } else {
            $message = "<p style='color: red;'>Failed to post.</p>";
        }
    } else {
        $message = "<p style='color: red;'>Please fill this section.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage - CryptoProject</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="homestyles.css"> <!-- Linking external stylesheet -->
</head>
<body>
    <div class="container">
        <h2>Hi, 
            <?php
            // Ensure that the username is set in the session
            echo isset($_SESSION['username']) ? htmlspecialchars($_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'Guest';
            ?>
        </h2>

        <!-- Logout Button -->
        <a href="logout.php" class="logout">Logout</a>

        <!-- Display any message -->
        <div class="message">
            <?php echo isset($message) ? $message : ''; ?>
        </div>

        <!-- Create New Post Form -->
        <form action="" method="POST">
            <div class="form-group">
                <label for="content">What's on your mind:</label>
                <textarea id="content" name="content" required placeholder="Share something with the community"></textarea>
            </div>
            <button type="submit">Post</button>
        </form>

        <!-- Buttons for navigating to posts -->
        <div class="buttons">
            <a href="timeline.php" class="see-posts">My Timeline</a>
            <a href="newsfeed.php" class="see-posts">Newsfeed</a>
        </div>
    </div>
</body>
</html>

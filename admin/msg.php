<?php
session_start();
if (!isset($_SESSION['uname'])) {
    $_SESSION['error'] = "You are not authorized to access the page without login";
    header("Location: index.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "project_c");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin - Contact Messages</title>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php include_once('includes/style.php'); ?>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: left; }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

    <?php include_once('includes/header.php'); ?>
    <?php include_once('includes/sidebar.php'); ?>

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">

                <h2>Contact Form Messages</h2>

                <!-- Debug: Check data -->
                <?php
                echo '<pre>';
                var_dump($result->num_rows);
                echo '</pre>';
                ?>

                <table id="contactMessagesTable">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Message</th><th>Date</th></tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id']) ?></td>
                            <td><?= htmlspecialchars($row['name']) ?></td>
                            <td><?= htmlspecialchars($row['email']) ?></td>
                            <td><?= nl2br(htmlspecialchars($row['msg'])) ?></td>
                            <td><?= htmlspecialchars($row['created_at']) ?></td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                
            </div>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>
</div>
</body>
</html>

<?php $conn->close(); ?>

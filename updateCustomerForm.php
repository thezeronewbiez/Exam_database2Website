<?php
require 'conn.php';

$message = '';

if (isset($_POST['customer_id'])) {
    $customer_id = $_POST['customer_id'];
    $queue_status = $_POST['queue_status'];

    $sql = "UPDATE queue_index SET queue_status = :queue_status WHERE customer_id = :customer_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':queue_status', $queue_status);
    $stmt->bindParam(':customer_id', $customer_id);

    if ($stmt->execute()) {
        $message = '<p style="color:green;">Successfully updated queue status</p>';
        header("Location: index.php");
        exit();
    } else {
        $message = '<p style="color:red;">Failed to update queue status</p>';
    }
}

if (isset($_GET['customer_id'])) {
    $customer_id = $_GET['customer_id'];
    $sql = "SELECT customer.customer_name, gender.gender_name as gender, queue_index.queue_status FROM customer INNER JOIN gender ON customer.customer_gender = gender.gender_id INNER JOIN queue_index ON customer.customer_id = queue_index.customer_id WHERE customer.customer_id = :customer_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':customer_id', $customer_id);
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    $customer_name = $result['customer_name'];
    $customer_gender = $result['gender'];
    $current_status = $result['queue_status'];
} else {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Update Queue Status</title>
</head>

<body>
    <h1>Update Queue Status</h1>
    <?php echo $message; ?>
    <form method="POST" action="">
        <input type="hidden" name="customer_id" value="<?php echo $customer_id; ?>">
        <label>Customer Name:</label>
        <input type="text" value="<?php echo $customer_name; ?>" readonly><br><br>
        <label>Gender:</label>
        <input type="text" value="<?php echo $customer_gender; ?>" readonly><br><br>
        <label>Queue Status:</label>
        <select name="queue_status" required>
            <option value="1" <?php if ($current_status == '1') echo 'selected'; ?>>รอเข้ารับการรักษา</option>
            <option value="2" <?php if ($current_status == '2') echo 'selected'; ?>>เข้ารับการรักษาแล้ว</option>
        </select><br><br>
        <input type="submit" value="Update Status">
    </form>
    <a href="index.php">กลับหน้าหลัก</a>
</body>

</html>

<?php $conn = null;

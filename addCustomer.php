<?php
require 'conn.php';

$message = '';

$sql_select_gender = "SELECT gender_id, gender_name FROM gender";
$stmt_s = $conn->prepare($sql_select_gender);
$stmt_s->execute();

if (!empty($_POST['customer_id']) && !empty($_POST['customer_name'])):
    $image_name = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        $filename = $_FILES['image']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $new_name = uniqid() . '.' . $ext;
            $target = 'Image/' . $new_name;
            if (move_uploaded_file($_FILES['image']['tmp_name'], $target)) {
                $image_name = $new_name;
            } else {
                $message = '<p style="color:red;">Failed to upload image</p>';
            }
        } else {
            $message = '<p style="color:red;">Invalid image format</p>';
        }
    }

    try {
        $conn->beginTransaction();

        $sql_insert_customer = "INSERT INTO customer (customer_id, customer_name, customer_gender) VALUES (:customer_id, :customer_name, :customer_gender)";
        $stmt_customer = $conn->prepare($sql_insert_customer);
        $stmt_customer->bindParam(':customer_id', $_POST['customer_id']);
        $stmt_customer->bindParam(':customer_name', $_POST['customer_name']);
        $stmt_customer->bindParam(':customer_gender', $_POST['gender_id']);
        $stmt_customer->execute();

        $sql_insert_queue = "INSERT INTO queue_index (customer_id, queue_date, queue_id, queue_status, Image) VALUES (:customer_id, :queue_date, :queue_id, '1', :image)";
        $stmt_queue = $conn->prepare($sql_insert_queue);
        $stmt_queue->bindParam(':customer_id', $_POST['customer_id']);
        $stmt_queue->bindParam(':queue_date', $_POST['queue_date']);
        $stmt_queue->bindParam(':queue_id', $_POST['queue_id']);
        $stmt_queue->bindParam(':image', $image_name);
        $stmt_queue->execute();

        $conn->commit();
        $message = '<p style="color:green;">Successfully added new customer!</p>';
    } catch (PDOException $e) {
        $conn->rollBack();
        $message = '<p style="color:red;">Error: ' . $e->getMessage() . '</p>';
    }
endif;
?>

<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>User Registration</title>
</head>

<body>
    <h1>Add Customer</h1>

    <?php echo $message; ?>

    <form action="" method="POST" enctype="multipart/form-data">
        <input type="text" placeholder="รหัสประจำตัวประชาชน" name="customer_id" required> <br><br>
        <input type="text" placeholder="ชื่อ-นามสกุล" name="customer_name" required> <br><br>
        <input type="date" name="queue_date"> <br><br>
        <input type="text" placeholder="ลำดับคิว" name="queue_id" required> <br><br>

        <label>ระบุเพศ</label>
        <select name="gender_id">
            <?php while ($cc = $stmt_s->fetch(PDO::FETCH_ASSOC)) : ?>
                <option value="<?php echo $cc["gender_id"]; ?>">
                    <?php echo $cc["gender_name"]; ?>
                </option>
            <?php endwhile; ?>
        </select>
        <br><br>

        <label>อัปโหลดภาพ:</label>
        <input type="file" name="image" accept="image/*"><br><br>

        <input type="submit" value="Add Customer">
    </form>
</body>

</html>
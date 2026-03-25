<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-F3w7mX95PdgyTmZZMECAngseQB83DfGTowi0iMjiWaeVhAn4FJkqJByhZMI3AhiU" crossorigin="anonymous">
    <title>010-Donlaphon</title>
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12"> <br>
                <h3>รายชื่อลูกค้า <a href="addCustomer.php" class="btn btn-info float-end">+เพิ่มข้อมูล</a> </h3>
                <table class="table table-striped table-hover table-responsive table-bordered">
                    <thead align="center">
                        <tr>
                            <th width="15%">วันที่จองคิว</th>
                            <th width="10%">ลำดับคิว</th>
                            <th width="30%">ชื่อ-นามสกุล</th>
                            <th width="10%">เพศ</th>
                            <th width="15%">สถานะคิว</th>
                            <th width="10%">ภาพผู้ป่วย</th>
                            <th width="5%">แก้ไข</th>
                            <th width="5%">ลบ</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        // https://pad.riseup.net/p/np-db-keep
                        require 'conn.php';
                        $sql = "SELECT customer.customer_id, queue_index.queue_date, queue_index.queue_id, customer.customer_name, gender.gender_name as gender, queue_status.status_name as status, queue_index.Image FROM queue_index INNER JOIN customer ON queue_index.customer_id = customer.customer_id INNER JOIN gender ON customer.customer_gender = gender.gender_id INNER JOIN queue_status ON queue_index.queue_status = queue_status.status_id";
                        $stmt = $conn->prepare($sql);
                        $stmt->execute();
                        $result = $stmt->fetchAll();
                        foreach ($result as $r) { ?>
                            <tr>
                                <td><?= $r['queue_date'] ?></td>
                                <td><?= $r['queue_id'] ?></td>
                                <td><?= $r['customer_name'] ?></td>
                                <td><?= $r['gender'] ?></td>
                                <td><?= $r['status'] ?></td>
                                <td><?php if ($r['Image']) {
                                        echo '<img src="Image/' . $r['Image'] . '" width="50" height="50" alt="Patient Image">';
                                    } else {
                                        echo 'No Image';
                                    } ?></td>
                                <td><a href="updateCustomerForm.php?customer_id=<?= $r['customer_id'] ?>" class="btn btn-warning btn-sm">แก้ไข</a></td>
                                <td><a href="deleteCustomer.php?customer_id=<?= $r['customer_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูล !!');">ลบ</a></td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>

</html>
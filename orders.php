<?php
session_start();
include "header.php";?>
  <script src="https://khalti.s3.ap-south-1.amazonaws.com/KPG/dist/2020.12.17.0.0.0/khalti-checkout.iffe.js"></script>

<?php 

    $user_id = $_SESSION['user']['id'];

    // Fetch orders
    $orders = mysqli_query($connection, "SELECT sticker.name, sticker.image, sticker.price, order_item.quantity, `order`.order_date FROM order_item JOIN sticker ON sticker.id = order_item.sticker_id JOIN `order` ON `order`.id = order_item.order_id WHERE `order`.user_id = $user_id");

    $order_items = mysqli_fetch_all($orders, MYSQLI_ASSOC);

    $grand_total = 0;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>My Orders</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<style>
    body {
        background-color: black;
    }

    h1 {
        color: white;
    }
</style>

<body>
    <div class="container">
        <h1 class="my-4">My Orders</h1>
        <?php if (!empty($order_items)) { ?>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th scope="col">Image</th>
                        <th scope="col">Name</th>
                        <th scope="col">Price</th>
                        <th scope="col">Quantity</th>
                        <th scope="col">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order_items as $item) {
                        $total_price = $item['price'] * $item['quantity'];
                        $grand_total += $total_price;
                        ?>
                        <tr>
                            <td><img src="<?php echo $item['image'] ?>" class="img-fluid" style="max-height: 100px;"
                                    alt="<?php echo $item['name'] ?>"></td>
                            <td><?php echo $item['name'] ?></td>
                            <td>Rs <?php echo $item['price'] ?></td>
                            <td><?php echo $item['quantity'] ?></td>
                            <td>Rs <?php echo $total_price ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="card mt-3">
                <div class="card-body">
                    <h4 class="card-title">Grand Total: Rs <span id="grand-total"><?php echo $grand_total; ?></span></h4>
                </div>
            </div>
            <!-- <a href="order_history.php" class="btn btn-info mt-3">History</a> -->
            <button id="payment-button" class="btn btn-primary mt-3">Pay with Khalti</button>

        <?php } else { ?>
            <p class="alert alert-warning">Your order has been placed. Check history for details.</p>
            <a href="order_history.php" class="btn btn-info mt-3">History</a>
        <?php } ?>
    </div>
 
    <!-- Place this where you need payment button -->
    <!-- Paste this code anywhere in you body tag -->
    <script>
        // var config = {
        //     // replace the publicKey with yours
        //    "publicKey": "test_public_key_1059426c6e474dcd8aba71df6f39df8f",
        //     "productIdentity": "1234567890",
        //     "productName": "Dragon",
        //     "productUrl": "http://gameofthrones.wikia.com/wiki/Dragons",
        //     "paymentPreference": [
        //         "KHALTI"
        //         ],
        //     "eventHandler": {
        //                 onSuccess(payload) {
                        
        //                 },
        //                 onError(error) {
        //                     console.log(error);
        //                 },
        //                 onClose() {
        //                     console.log('widget is closing');
        //                 }
        //             }
        // };

        // var checkout = new KhaltiCheckout(config);
        // var btn = document.getElementById("payment-button");
        // btn.onclick = function () {
        //     const amount = document.getElementById("grand-total")
        //     console.log(amount.innerText)
        //     checkout.show({amount: Number(amount.innerText) * 100});
        // }
    </script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.bundle.min.js"></script>

</body>

</html>
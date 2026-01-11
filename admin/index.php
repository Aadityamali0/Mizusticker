<section class="main-content columns is-fullheight">

    <?php
    require("sidebar.php");
    require("dbconnect.php");

    $stickers_query = mysqli_query($conn, "SELECT COUNT(*) FROM sticker");
    $stickers_count = mysqli_fetch_row($stickers_query)[0];

    $users_query = mysqli_query($conn, "SELECT COUNT(*) FROM user");
    $users_count = mysqli_fetch_row($users_query)[0];

    $orders_query = mysqli_query($conn, "SELECT COUNT(*) FROM `order`");
    $orders_count = mysqli_fetch_row($orders_query)[0];
    ?>

    <div class="column is-10 admin-container">

        <!-- ADMIN SECTION (NOT Bulma section) -->
        <div class="admin-section">

            <div class="card">
                <div class="card-header is-flex is-justify-content-space-between">
                    <p class="card-header-title">Dashboard</p>
                    <a href="logout.php" class="button is-danger">
                        Logout
                    </a>
                </div>

                <div class="card-content">
                    <div class="columns">

                        <div class="column">
                            <div class="card">
                                <div class="card-header">
                                    <p class="card-header-title">Stickers</p>
                                </div>
                                <div class="card-content has-text-centered">
                                    <h1 class="title"><?php echo $stickers_count; ?></h1>
                                </div>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <div class="card-header">
                                    <p class="card-header-title">Users</p>
                                </div>
                                <div class="card-content has-text-centered">
                                    <h1 class="title"><?php echo $users_count; ?></h1>
                                </div>
                            </div>
                        </div>

                        <div class="column">
                            <div class="card">
                                <div class="card-header">
                                    <p class="card-header-title">Orders</p>
                                </div>
                                <div class="card-content has-text-centered">
                                    <h1 class="title"><?php echo $orders_count; ?></h1>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

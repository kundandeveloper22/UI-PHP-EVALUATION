<?php
session_start();
include "db.php";

$result=$conn->query("select * from charging_station");
?>
<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here --><nav
                class="navbar navbar-expand-sm navbar-dark bg-primary"
            >
                <a class="navbar-brand" href="#">Hii <?php echo $_SESSION['name']?></a>
                <button
                    class="navbar-toggler d-lg-none"
                    type="button"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavId"
                    aria-controls="collapsibleNavId"
                    aria-expanded="false"
                    aria-label="Toggle navigation"
                ></button>
                <div class="collapse navbar-collapse" id="collapsibleNavId">
                    <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                        <li class="nav-item">
                            <a class="nav-link active" href="add.php" aria-current="page"
                                >Add Charging Station<span class="visually-hidden">(current)</span></a
                            >
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" href="pdf.php" aria-current="page"
                                >Generate PDF!<span class="visually-hidden">(current)</span></a
                            >
                        </li>
                    </ul>
                    <form class="d-flex my-2 my-lg-0">

                        <button class="btn btn-outline-success my-2 my-sm-0" type="submit" href="logout.php">
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
            
        </header>
        <main>
            <h5>Charging Station DashBoard!</h5>
            <div
                class="table-responsive"
            >
                <table
                    class="table table-primary"
                >
                    <thead>
                        <tr>
                            <th scope="col">Station Name</th>
                            <th scope="col">Station Location</th>
                            <th scope="col">City</th>
                            <th scope="col">Connector Type</th>
                            <th scope="col">Power</th>
                            <th scope="col">Status</th>
                            <th scope="col">Technician Name</th>
                            <th scope="col">Technician Email</th>
                            <th scope="col">Last Date</th>
                            <th scope="col">Update</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                   <?php while($row=$result->fetch_assoc()) {?>
                    <tbody>
                        <tr class="">
                            <td scope="row"><?php echo $row['Station_name']?></td>
                            <td scope="row"><?php echo $row['Station_Location']?></td>
                            <td scope="row"><?php echo $row['City']?></td>
                            <td scope="row"><?php echo $row['Connector_type']?></td>
                            <td scope="row"><?php echo $row['Power']?></td>
                            <td scope="row"><?php echo $row['Status']?></td>
                            <td scope="row"><?php echo $row['TechName']?></td>
                            <td scope="row"><?php echo $row['TechEmail']?></td>
                            <td scope="row"><?php echo $row['LastDate']?></td>
                            <td scope="row"><button><a href="update.php">Update</button></td>
                            <td scope="row"><button><a href="delete.php">Delete</button></td>
                        </tr>
                    </tbody>
                    <?php }?>
                </table>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>

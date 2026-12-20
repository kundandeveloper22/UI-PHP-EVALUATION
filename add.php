<?php
session_start();
include "db.php";

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $n=$_POST['Station_name'];
    $l=$_POST['Station_Location'];
    $c=$_POST['City'];
    $ct=$_POST['Connector_type'];
    $p=$_POST['Power'];
    $s=$_POST['Status'];
    $tn=$_POST['TechName'];
    $te=$_POST['TechEmail'];
    $ld=$_POST['LastDate'];

    $sql=$conn->prepare("insert into charging_station values(?,?,?,?,?,?,?,?,?)");
    $sql->bind_param("ssssissss",$n,$l,$c,$ct,$p,$s,$tn,$te,$ld);
    if($sql->execute()){
        header("Location:home.php");
    }
}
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
            <!-- place navbar here -->
        </header>
        <main>
            <h3>Add Charging Station</h3>
            <div
                class="container"
            >
                <form method="POST">
                    <div class="mb-3">
                        <label for="" class="form-label">Station Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Station_name"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Station Location</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Station_Location"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">City</label>
                        <input
                            type="text"
                            class="form-control"
                            name="City"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Connector Type</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Connector_type"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Power</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Power"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Status</label>
                        <input
                            type="text"
                            class="form-control"
                            name="Status"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="TechName"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Technician Email</label>
                        <input
                            type="text"
                            class="form-control"
                            name="TechEmail"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Last Date</label>
                        <input
                            type="Date"
                            class="form-control"
                            name="LastDate"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                </form>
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

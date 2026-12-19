<?php
include 'db.php';

if(!isset($_SESSION["id"])){
    header("Location:login.php");
}

if(isset($_GET["pid"])){
    $pid = $_GET["pid"];
    $sql = $conn -> prepare("select * from product where pid=?;");
    $sql -> bind_param("i",$pid);
    $sql -> execute();
    $row = $sql -> get_result() -> fetch_assoc();
}

if($_SERVER["REQUEST_METHOD"]==="POST"){
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    $sql = $conn -> prepare("update product set price=?,quantity=? where pid=?");
    $sql -> bind_param("iii",$price,$quantity,$pid);
    if($sql -> execute()){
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
            <div
                class="container col-7 my-3 p-3 bordered shadow rounded"
            >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label"> Product Id</label>
                        <input
                            type="number"
                            class="form-control"
                            name="pid"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $row["pid"]?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label"> Product Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $row["pname"]?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label"> Price </label>
                        <input
                            type="number"
                            class="form-control"
                            name="price"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $row["price"]?>"
                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Quantity</label>
                        <input
                            type="number"
                            class="form-control"
                            name="quantity"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?= $row["quantity"]?>"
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

<?php
$disc_list = file_get_contents('list.json');
$dischi = json_decode($disc_list, true);
?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <title>DISCHI</title>
</head>

<body>
    <div class="container py-5">
        <header class="d-flex justify-content-center py-3">
            <h1>DISCHI</h1>
        </header>
        <div class="d-flex justify-content-center gap-4 flex-wrap">

            <?php
            foreach ($dischi as $disco) {

            ?>
                <div class="card " style="width: 25rem;">
                    <img class="card-img-top" src="<?php echo $disco['cover'] ?>" alt="Card image cap" />
                    <div class="card-body">
                        <h4 class="card-title"><?php echo $disco['titolo'] ?></h4>
                        <p class="card-text"><?php echo $disco['artista'] ?></p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><?php echo $disco['anno'] ?></li>
                        <li class="list-group-item"><?php echo $disco['genere'] ?></li>
                    </ul>
                </div>
            <?php
            }
            ?>
        </div>

        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h4 class="card-title mb-4 text-center">Aggiungi un Disco</h4>
                            <form action="./server.php" method="POST" class="d-flex flex-column gap-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="artista" name="artista" placeholder="">
                                    <label for="artista">Nome artista</label>
                                </div>

                                <div class="form-floating">
                                    <input type="text" class="form-control" id="titolo" name="titolo" placeholder="">
                                    <label for="titolo">Titolo disco</label>
                                </div>

                                <div class="form-floating">
                                    <input type="number" class="form-control" id="anno" name="anno" placeholder="">
                                    <label for="anno">Anno di pubblicazione</label>
                                </div>

                                <div class="form-floating">
                                    <input type="text" class="form-control" id="genere" name="genere" placeholder="">
                                    <label for="genere">Genere</label>
                                </div>

                                <div class="form-floating">
                                    <input type="url" class="form-control" id="cover" name="cover" placeholder="">
                                    <label for="cover">Link cover</label>
                                </div>

                                <button class="btn btn-primary mt-3">Aggiungi Disco</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>












    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>
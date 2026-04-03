<?php

    $hotels = [

        [
            'name' => 'Hotel Belvedere',
            'description' => 'Hotel Belvedere Descrizione',
            'parking' => true,
            'vote' => 4,
            'distance_to_center' => 10.4
        ],
        [
            'name' => 'Hotel Futuro',
            'description' => 'Hotel Futuro Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 2
        ],
        [
            'name' => 'Hotel Rivamare',
            'description' => 'Hotel Rivamare Descrizione',
            'parking' => false,
            'vote' => 1,
            'distance_to_center' => 1
        ],
        [
            'name' => 'Hotel Bellavista',
            'description' => 'Hotel Bellavista Descrizione',
            'parking' => false,
            'vote' => 5,
            'distance_to_center' => 5.5
        ],
        [
            'name' => 'Hotel Milano',
            'description' => 'Hotel Milano Descrizione',
            'parking' => true,
            'vote' => 2,
            'distance_to_center' => 50
        ],

    ];

    $parking_requested = false;

    if(isset($_GET['parking']) && $_GET['parking'] == 'on') {
        $parking_requested = true;
    }

    $min_vote = 0;
    if (isset($_GET['vote']) && is_numeric($_GET['vote']) && $_GET['vote'] >= 0 && $_GET['vote'] <= 5) {
        $min_vote = (int) $_GET['vote'];
    }

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
    <div class="container">
        <h1>HOTELS</h1>
        <hr>
        <h2>FILTRI</h2>
        <form method="GET" class="mt-4">
            <div class="d-flex align-items-center gap-3 mb-3">

                <div class="form-check mb-0">
                    <input class="form-check-input" type="checkbox" id="parking" name="parking"
                        <?= isset($_GET['parking']) ? 'checked' : '' ?>>
                    <label class="form-check-label" for="parking">Presenza parcheggio</label>
                </div>


                <input type="number" class="form-control w-auto" name="vote" placeholder="Vote" min="0" max="5"
                    value="<?= $_GET['vote'] ?? '' ?>">Voto minimo
            </div>


            <div>
                <button type="submit" class="btn btn-primary">Filtra</button>
            </div>
        </form>
        <hr>
        <table class="table table-striped table-hover mt-5">
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Parking</th>
                <th>Vote</th>
                <th>Distance to Center</th>
            </tr>
            <?php foreach($hotels as $hotel) {
                if ($parking_requested) {
                    if (!$hotel['parking']) {
                        continue;
                    }
                }
                if ($hotel['vote'] < $min_vote) {
                        continue;
                    }
                     ?>
            <tr>
                <td><?php echo $hotel['name']; ?></td>
                <td><?php echo $hotel['description']; ?></td>
                <td><?php echo $hotel['parking'] ? 'Yes' : 'No'; ?></td>
                <td><?php echo $hotel['vote']; ?></td>
                <td><?php echo $hotel['distance_to_center']; ?> km</td>
            </tr>
            <?php } ?>
        </table>
    </div>

</body>

</html>
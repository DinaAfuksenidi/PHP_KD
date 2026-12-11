<?php
require_once 'data.php';
require_once 'functions.php';
?>

<!DOCTYPE html>
<html lang="lv">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PRAKTISKAIS DARBS - PHP PAMATI</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>PRAKTISKAIS DARBS - PHP PAMATI</h1>
        <h2>Kursu pieteikumu kalkulators</h2>

        <table border="1">
            <tr>
                <th>Kursa kods</th>
                <th>Kursa nosaukums</th>
                <th>Cena 1 dalībniekam</th>
            </tr>
            <?php
            foreach ($kursi as $key => $value) {
                echo "<tr><td> $key </td><td>" . $value[0] . "</td><td>" . $value[1] . ".00 EUR</td></tr>";

                // var_dump($value[0]);
            }
            ?>
        </table>
        <br>
        <hr>
        <h2>Uzzini cenu, aizpildot informāciju zemāk</h2>

        <div class="form-group">
            <label for="vards">Vārds:</label>
            <input
                type="text"
                id="vards"
                name="vards">
        </div>
        <div class="form-group">
            <label for="epasts">Epasts:</label>
            <input
                type="email"
                id="epasts"
                name="epasts">
        </div>


        <div>
            <form action="" method="post">
                <label for="kursaIzvele">Kursa izvēle:
                    <select name="kursi" id="kursi">
                        <?php foreach ($kursi as $key => $value) : ?>
                            <option value="<?php echo $key; ?>"><?php echo $value[0]; ?></option>
                        <?php endforeach; ?>
                </label>
                </select>
            </form>
            <div class="formContainer">
                <label for="skaits">Dalībnieku skaits (1–5)</label>
                <select id="skaits" name="skaits">
                    <option value=1>1</option>
                    <option value=2>2</option>
                    <option value=3>3</option>
                    <option value=4>4</option>
                    <option value=5>5</option>
                </select>
                <br>
                <hr>

                <input type="submit" value="Uzzināt cenu">
            </div>
            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
                <?php
                $selectedCourse = $_POST['kursi'];
                $courseName = $kursi[$selectedCourse][0];
                $coursePrice = $kursi[$selectedCourse][1];
                $participantCount = $_POST['skaits'];
                ?>
                <h3>Jūs izvēlējāties kursu: <?php echo $courseName; ?></h3>
                <p>Kursa cena: <?php echo $coursePrice; ?> EUR</p>
                <p>Dalībnieku skaits: <?php echo $_POST['skaits']; ?></p>
                <p>Galvenā cena: <?php echo calculateTotalPrice($coursePrice, $_POST['skaits']); ?> EUR</p>
            <?php endif; ?>
        </div>
</body>

</html>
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
    <div class="container" , center>
        <h1>PRAKTISKAIS DARBS - PHP PAMATI</h1>
        <h2>Kursu pieteikumu kalkulators</h2>

        <table border="1" , center>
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
        <div class="formContainer" , center>
            <form action="data.php" method="post">
                <div class="formElmt">
                    <label for="vards">Vārds:</label>
                    <input type="text" name="vards" id="vards" required>
                </div>
                <div class="formElmt">
                    <label for="epasts">E-pasts:</label>
                    <input type="email" name="epasts" id="epasts" required>
                    <hr>
                    <select name="kursi" id="kursi">
                </div>
                <?php foreach ($kursi as $key => $value) : ?>
                    <option value="<?php echo $key; ?>"><?php echo $value[0]; ?></option>
                <?php endforeach; ?>
                </select>
                <input type="submit" value="Izvēlēties kursu">
            </form>

            <div class="formContainer" , center>
                <form action="data.php" method="post">
                    <div class="formElmt">
                        <label for="skaits">Plānotais dalībnieku skaits:</label>
                        <input type="number" name="skaits" id="skaits" required>

                    </div>
            </div>
            <hr>



            <?php if ($_SERVER['REQUEST_METHOD'] === 'POST') : ?>
                <?php
                $selectedCourse = $_POST['kursi'];
                $courseName = $kursi[$selectedCourse][0];
                $coursePrice = $kursi[$selectedCourse][1];
                ?>
                <h3>Jūs izvēlējāties kursu: <?php echo $courseName; ?></h3>
                <p>Kursa cena: <?php echo $coursePrice; ?> EUR</p>
            <?php endif; ?>
        </div>
</body>

</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gry Komputerowe</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
            <h1>Ranking gier komputerowych</h1>
    </header>
    <main class="main">
        <?php
                $servwer = "localhost";
                $user = "root";
                $passworld = "";
                $database = "gry";

                $conn = mysqli_connect($servwer, $user, $passworld, $database);
        ?>
    </main>
    <main class="main">
    
        <div id="Kontener">

            <section id="lewa">
            <h2>Top 5 gier w tym miesiącu</h2>
            <ul id="lista">
            
            <?php
        
                $sql = "SELECT nazwa, punkty FROM gry ORDER BY punkty DESC LIMIT 5";
                $wynik = mysqli_query($conn, $sql);

                while ($row = mysqli_fetch_array($wynik)) {
                echo "<li>{$row['nazwa']} <span class='punkty'>{$row['punkty']}</span></li>";
                }
            ?>
            </ul>
            
            <h2>Nasz sklep</h2>

            <a href="http://sklep.gry.pl">Tu kupisz gry</a>

            <h3>Stronę wykonał:</h3>
            <p>Dmytro Dell</p>

            </section>

        </div>

        <section id="srodkowa">
            
        <?php
        
            $sql = "SELECT id, nazwa, zdjecie FROM gry";
            $wynik = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_array($wynik)) {
                echo "<div class='gra'>";
                echo "<img src='{$row['zdjecie']}' alt='{$row['nazwa']}' title='ID: {$row['id']}'>";
                echo "<p>{$row['nazwa']}</p>";
                echo "</div>";
            }

        ?>

        </section>

        <section id="prawa">

            <h2>Dodaj nową grę</h2>

            <form method="POST">
                <label>Nazwa:</label><br>
                <input type="text" name="nazwa"><br>

                <label>Opis:</label><br>
                <input type="text" name="opis"><br>

                <label>Cena:</label><br>
                <input type="number" name="cena"><br>

                <label>Zdjęcie:</label><br>
                <input type="text" name="zdjecie"><br>

                <button type="submit">DODAJ</button>
            </form>



        </section>

    </main>

  <section id="stopka">

    <form method="POST">

            <input type="number" name="szukaj">
            <button type="submit">Pokaż opis</button>
    </form>

    <?php

        if (isset($_POST['szukaj']) && $_POST['szukaj'] != "") {

            $id = intval($_POST['szukaj']);

            $sql = "SELECT nazwa, punkty, cena, opis FROM gry WHERE id=$id";
            $wynik = mysqli_query($conn, $sql);

            if ($row = mysqli_fetch_array($wynik)) {
                echo "<h2>{$row['nazwa']}, {$row['punkty']} punktów, {$row['cena']} zł</h2>";
                echo "<p>{$row['opis']}</p>";
            }
        }
    ?>

</section>

    
</body>
</html>
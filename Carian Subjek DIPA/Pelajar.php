<?php

$url = "https://elite2b.com/kelasapi/endpointamali.php";

$results = [];
$error = "";
$keyword = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $keyword = trim($_POST["cari"] ?? "");

    if ($keyword == "") {

        $error = "Sila masukkan keyword carian!";

    } else {

        
        $ch = curl_init();

        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);

        curl_setopt($ch, CURLOPT_POSTFIELDS, [
            "cari" => "%" . $keyword . "%"
        ]);

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 20);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {

            $error = "Ralat API: " . curl_error($ch);

        } else {

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

            if ($httpCode != 200) {

                $error = "Gagal mendapatkan data daripada server. HTTP Code: " . $httpCode;

            } else {

                $data = json_decode($response, true);

                if (json_last_error() !== JSON_ERROR_NONE) {

                    $error = "Format data API tidak sah.";

                } else {

                    $results = $data["data"]
                        ?? $data["results"]
                        ?? $data["result"]
                        ?? $data;

                    if (isset($results["nama_modul"])) {
                        $results = [$results];
                    }

                    if (!is_array($results) || empty($results)) {

                        $error = "Data tidak dijumpai.";
                        $results = [];

                    }
                }
            }
        }

        curl_close($ch);
    }
}


function getField($row, $key) {

    return isset($row[$key]) && $row[$key] !== ""
        ? $row[$key]
        : "-";

}

?>

<!DOCTYPE html>
<html lang="ms">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="style.css">
<title>Carian Subjek DIPA</title>
</head>

<body>

<div class="container">

    <h2>Carian Subjek DIPA</h2>

    <form method="POST">

        <label>Masukkan carian kod Nama modul Semester:</label>

        <br>

        <input type="text" name="cari">

        <button type="submit">Carian</button>

    </form>

  
    
    <p>Contoh Carian : 4063 / Semester 3</p>
<hr>
<br><br>
    <div class="result">

        <?php if ($error != "") { ?>

            <h3>Total found: 0</h3>

            <p class="error">
                <?php echo ($error); ?>
            </p>

        <?php } ?>

        <?php if (!empty($results)) { ?>

            <h3>Total found: <?php echo count($results); ?></h3>

            <?php foreach ($results as $row) { ?>

                <div class="subject">
        <tr>
            <th>Kod Modul</th>
            <th>Nama Modul</th>
            <th>Semester</th>
        </tr>
                    <p>
                        Kod Modul : <?php echo ($row["kod"]); ?>
                    </p>

                    <p>
                        Nama Modul : <?php echo ($row["modul"]); ?>
                    </p>

                    <p>
                        Semester : <?php echo ($row["sem"]); ?>
                    </p>

                </div>

            <?php } ?>

        <?php } ?>

    </div>

</div>



       

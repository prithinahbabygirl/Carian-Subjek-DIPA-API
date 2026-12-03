<?php

$url = "https://api.bnm.gov.my/public/exchange-rate";

$options = [
    "http" => [
        "method" => "GET",
        "header" => "Accept: application/vnd.BNM.API.v1+json\r\n",
        "timeout" => 30
    ]
];

$context = stream_context_create($options);


$json = file_get_contents($url, false, $context);

if ($json === false) {
    die("Unable to connect to BNM API.");
}


$data = json_decode($json, true);

if (json_last_error() !== JSON_ERROR_NONE) {
    die("JSON Error: " . json_last_error_msg());
}


$currency = [
    'AUD' => 'Australia',
    'CAD' => 'Canada',
    'JPY' => 'Japan'
];


$currenCY = ['AUD', 'CAD', 'JPY']; 
 

 

 echo"<h2>Exchange Rate Deshboard</h2>";
if (isset($data['data']) && is_array($data['data'])) {

    foreach ($data['data'] as $item) {

        $code = $item['currency_code'];

        if (isset($currency[$code])) {
            echo "<div class='box'>";

            echo "<h3>" . $currency[$code] . " (" . $code . ")</h3>";

            echo "Date: " . $item['rate']['date'] . "<br>";

            echo "Buying Rate: " .
                $item['rate']['buying_rate'] . "<br>";

            echo "Selling Rate: " .
                $item['rate']['selling_rate'] . "<br>";

            echo "Middle Rate: " .
                $item['rate']['middle_rate'] . "<br><br>";
            
                echo "</div>";
        }
    }

} else {
    echo "No exchange rate data found.";
}


?> 

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>

   <style>
    body{
    background-color: antiquewhite;
    border-radius: 10px;
}
    h2{
    display:flex;
    padding: center;
    justify-content: center;
    align-items: center;
     border-radius: 20px;
    box-sizing: content-box
}
   .box {
        background-color: #fffaf0;
        border-radius: 15px;
        border: 2px solid #d7b899;
        box-sizing: border-box;
        box-shadow: 0 5px 12px rgba(0,0,0,0.15);
        padding: 20px;
        margin: 20px auto;
        max-width: 500px;
        line-height: 2;
        transition: 0.3s;
    }




   </style>

</html>



// <!-- matawang
// australia
// cananda
// jepun -->
<!-- $data = json_decode($json, true); 

$currency = ['australia', 'cananda', 'jepun']; 

    "data": [
{
      {
            "currency_code": "AUD",
            "unit": 1,
            "rate": {
                "date": "2026-11-27",
                "buying_rate": 2.7276,
                "selling_rate": 2.7327,
                "middle_rate": 2.7301
            }
        },

         {
            "currency_code": "CAD",
            "unit": 1,
            "rate": {
                "date": "2026-11-27",
                "buying_rate": 2.8862,
                "selling_rate": 2.8892,
                "middle_rate": 2.8877
            }
        },

         {
            "currency_code": "JPY",
            "unit": 100,
            "rate": {
                "date": "2026-11-27",
                "buying_rate": 2.5821,
                "selling_rate": 2.5852,
                "middle_rate": 2.5836
            }
        },

}] -->
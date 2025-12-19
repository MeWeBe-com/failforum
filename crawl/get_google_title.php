<?php

include('../connection/config.php');


// $curl = curl_init();

// curl_setopt_array($curl, array(
//     CURLOPT_URL => 'https://trends.google.com/trends/api/dailytrends?hl=en-GB&hl=en-GB&tz=-300&geo=US&ns=15',
//     CURLOPT_RETURNTRANSFER => true,
//     CURLOPT_ENCODING => '',
//     CURLOPT_MAXREDIRS => 10,
//     CURLOPT_TIMEOUT => 0,
//     CURLOPT_FOLLOWLOCATION => true,
//     CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
//     CURLOPT_CUSTOMREQUEST => 'GET',

// ));

// $response = curl_exec($curl);

// curl_close($curl);

//$response_arr =  json_decode(str_replace(")]}',", "", $response));

$ch = curl_init();

curl_setopt($ch, CURLOPT_URL, "https://trends.csspsd.com/test");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Curl error: ' . curl_error($ch);
} else {
    $data = json_decode($response, true);
}

curl_close($ch);


$stories = $data['results'];

foreach ($stories as $story) {
    $cat_arr = array(26, 28, 29, 30, 31, 32, 33,34,35,36,37,38,39);
    $randId = $cat_arr[rand(0, 12)];
    if($randId == 27){
        $randId = 26;
    }
    $replacer =  array("'", "‘", "’");
    $title =  $story['title'];//findTitle($story['title']);
    $sql = "INSERT INTO `trending_keywords`( `category_id`, `keywords`, `type`, `status`, `created_at`, `updated_at`) 
    VALUES ($randId,'" . $title . "','article','0',NOW(),NOW())";
    mysqlInsert($sql);
    echo "<br>";
}


function findTitle($story)
{
    $title =  str_replace($replacer, "", ($story->articles[0]->title));
    if (strstr($title, "...")) {
        $title =  str_replace($replacer, "", ($story->articles[1]->title));
    }
    if (strstr($title, "...")) {
        $title =  str_replace($replacer, "", ($story->articles[2]->title));
    }
    if (strstr($title, "...")) {
        $title =  str_replace($replacer, "", ($story->articles[3]->title));
    }
    if (strstr($title, "...")) {
        $title =  str_replace($replacer, "", ($story->articles[4]->title));
    }
    if (strstr($title, "...")) {
        $title =  str_replace($replacer, "", ($story->articles[5]->title));
    }
    return $title;
}




$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://trends.google.com/trends/api/dailytrends?hl=en-GB&hl=hk-GB&tz=-300&geo=HK&ns=15',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST => 'GET',

));

$response = curl_exec($curl);

curl_close($curl);

$response_arr =  json_decode(str_replace(")]}',", "", $response));
$stories = $response_arr->default->trendingSearchesDays[0]->trendingSearches;

foreach ($stories as $story) {
    $cat_arr = array(26, 28, 29, 30, 31, 32, 33,34,35,36,37,38,39);
    $randId = $cat_arr[rand(0, 12)];
    if($randId == 27){
        $randId = 26;
    }
    $title =  str_replace($replacer, "", ($story->articles[rand(0, count($story->articles) - 1)]->title));
    $title = str_replace($replacer, "", doTranslate($title));
    $sql = "INSERT INTO `trending_keywords`( `category_id`, `keywords`, `type`, `status`, `created_at`, `updated_at`) 
    VALUES ($randId,'" . $title . "','article','0',NOW(),NOW())";
    mysqlInsert($sql);
    echo "<br>";
}


function doTranslate($title)
{
    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=zh-hk&tl=en&dt=t&q=' . urlencode($title),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
    ));

    $response = curl_exec($curl);

    curl_close($curl);
    $phpArray = json_decode($response, true);

    return ($phpArray[0][0][0]);
}

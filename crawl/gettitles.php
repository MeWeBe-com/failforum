<?php  include('../connection/config.php');
$sql = "SELECT *  FROM `vendors` where status=0 limit 1";
$general = mysqlFetchRow($sql);

if(isset($_POST['id'])){
    $sql = "update vendors set status=1, link='".$_POST['link']."' where id=".$_POST['id'];
    mysqlUpdate($sql);
}
?>

<form action="gettitles.php" method="post">
    Title: 
    <input type="text" value="<?php echo $general['name']?>" name="name"><br>
     link: 
    <input type="text" value="" name="link"><br>
    <input type="hidden" value="<?php echo $general['id']?>" name="id">
    <br>
    <input type="submit">
</form>


<?php
exit;
$apiKey = 'API-MBUZG0L43B6KZWK8O2YJQCC0D3ZB3P5HIS0U';
$affiliate = 'flexafen';
$vendor = 'akubeg2';
$trackingId = 'mytrackid'; // optional


// API endpoint (based on your headers)
$url = 'https://accounts.clickbank.com/graphql';

// GraphQL query
$payload = [
    "query" => "query(\$affiliateNickname: String!, \$vendorNickname: String!) {
        encodeHopShieldLink(affiliate: \$affiliateNickname, vendor: \$vendorNickname) {
            encodedUrl
        }
    }",
    "variables" => [
        "affiliateNickname" => "akubeg2",
        "vendorNickname" => "flexafen"
    ]
];

// Convert to JSON
$jsonData = json_encode($payload);

// Initialize cURL
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonData);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/json',
    'Content-Length: ' . strlen($jsonData),
    'User-Agent: Mozilla/5.0',
    'Host	accounts.clickbank.com',
    'Accept	text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
    'Proxy-Authorization: Basic cHVyZXZwbjBzMTEzODM1Mzg6NDN6MnZod2E=',
    // If needed, include Proxy-Authorization (base64 encoded "user:pass")
    // 'Proxy-Authorization: Basic cHVyZXZwbjBzMTEzODM1Mzg6NDN6MnZod2E=',
]);

// Execute the request
echo $response = curl_exec($ch);

if (curl_errno($ch)) {
    echo "cURL Error: " . curl_error($ch);
} else {
    $result = json_decode($response, true);
    print_r($result);
    if (isset($result['data']['encodeHopShieldLink']['encodedUrl'])) {
        echo "✅ HopLink: " . $result['data']['encodeHopShieldLink']['encodedUrl'];
    } else {
        echo "❌ Failed to generate hoplink:\n";
        print_r($result);
    }
}

curl_close($ch);



exit;






include('../connection/config.php'); 



$sql = "SELECT *  FROM `vendors` where status=0 limit 1";
$general = mysqlFetchRow($sql);

	
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://accounts.clickbank.com/graphql',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"query":"query($affiliateNickname: String!, $vendorNickname: String!){\n\t\t\t\t  encodeHopShieldLink(affiliate: $affiliateNickname, vendor: $vendorNickname){\n\t\t\t\t\t  encodedUrl\n\t\t\t\t  }\n\t\t\t  }","variables":{"affiliateNickname":"akubeg2","vendorNickname":"flexafen"}}',
  CURLOPT_HTTPHEADER => array(
    'Host: new-api.clickbank.net',
    'Content-Type: application/json'
  ),
));

 $response = curl_exec($curl);

curl_close($curl);
echo $general['name']."<br>";

$res_arr =  json_decode($response);
echo $link = "https://".$res_arr->data->encodeHopShieldLink->encodedUrl.".hop.clickbank.net/";
print_r($res_arr);
exit;
 $sql = "update vendors set status=1, link='".$link."' where id=".$general['id'];
mysqlUpdate($sql);
  ?>
  <script>
setTimeout(myFunction, 1000);
function myFunction() {
  location.href = "https://www.failforum.net/crawl/getlink.php";
}
</script>
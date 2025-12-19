<?php include('../connection/config.php'); 



$sql = "SELECT *  FROM `vendors` where status=0 limit 1";
$general = mysqlFetchRow($sql);

	
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://new-api.clickbank.net/graphql',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'POST',
  CURLOPT_POSTFIELDS =>'{"query":"query($affiliateNickname: String!, $vendorNickname: String!){\\n\\t\\t\\t\\t  encodeHopShieldLink(affiliate: $affiliateNickname, vendor: $vendorNickname){\\n\\t\\t\\t\\t\\t  encodedUrl\\n\\t\\t\\t\\t  }\\n\\t\\t\\t  }","variables":{"affiliateNickname":"akubeg","vendorNickname":"'.$general['name'].'"}}',
  CURLOPT_HTTPHEADER => array(
    'Host: new-api.clickbank.net',
    'Content-Type: application/json'
  ),
));

 $response = curl_exec($curl);

curl_close($curl);
echo $general['id']."<br>";

$res_arr =  json_decode($response);
echo $link = "https://".$res_arr->data->encodeHopShieldLink->encodedUrl.".hop.clickbank.net/";
 $sql = "update vendors set status=1, link='".$link."' where id=".$general['id'];
mysqlUpdate($sql);
  ?>
  <script>
setTimeout(myFunction, 1000);
function myFunction() {
  location.href = "https://www.failforum.net/crawl/getlink.php";
}
</script>
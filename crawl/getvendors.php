<?php include('../connection/config.php'); 
exit;
/*
if($_['page'] > 50){
    exit;
}
$page = $_GET['page'] * 50;
$curl = curl_init();

curl_setopt_array($curl, array(
  CURLOPT_URL => 'https://new-api.clickbank.net/graphql',
  CURLOPT_RETURNTRANSFER => true,
  CURLOPT_ENCODING => '',
  CURLOPT_MAXREDIRS => 10,
  CURLOPT_TIMEOUT => 0,
  CURLOPT_FOLLOWLOCATION => true,
  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
  CURLOPT_CUSTOMREQUEST => 'GET',
  CURLOPT_POSTFIELDS =>'{"query":"query ($parameters: MarketplaceSearchParameters!) {\n\t\t\tmarketplaceSearch(parameters: $parameters) {\n\t\t\t\ttotalHits\n\t\t\t\toffset\n\t\t\t\thits {\n\t\t\t\t\tsite\n\t\t\t\t\ttitle\n\t\t\t\t\tdescription\n\t\t\t\t\tfavorite\n\t\t\t\t\turl\n\t\t\t\t\turlTitle\n\t\t\t\t\turlDescription\n\t\t\t\t\tmarketplaceStats {\n\t\t\t\t\t\tactivateDate\n\t\t\t\t\t\tcategory\n\t\t\t\t\t\tsubCategory\n\t\t\t\t\t\tinitialDollarsPerSale\n\t\t\t\t\t\taverageDollarsPerSale\n\t\t\t\t\t\tgravity\n\t\t\t\t\t\ttotalRebill\n\t\t\t\t\t\tde\n\t\t\t\t\t\ten\n\t\t\t\t\t\tes\n\t\t\t\t\t\tfr\n\t\t\t\t\t\tit\n\t\t\t\t\t\tpt\n\t\t\t\t\t\tstandard\n\t\t\t\t\t\tphysical\n\t\t\t\t\t\trebill\n\t\t\t\t\t\tupsell\n\t\t\t\t\t\tstandardUrlPresent\n\t\t\t\t\t\tmobileEnabled\n\t\t\t\t\t\twhitelistVendor\n\t\t\t\t\t\tcpaVisible\n\t\t\t\t\t\tdollarTrial\n\t\t\t\t\t\thasAdditionalSiteHoplinks\n\t\t\t\t\t\tdirectTracking\n\t\t\t\t\t\texpectedReturnRate\n\t\t\t\t\t\treturnRateSource\n\t\t\t\t\t\tinitialEPC\n\t\t\t\t\t\tfutureEPC\n\t\t\t\t\t\taverageEPC\n\t\t\t\t\t\tconversionRate\n\t\t\t\t\t\tnetEPC\n\t\t\t\t\t\tbiGravity\n\t\t\t\t\t\tscore\n\t\t\t\t\t\trank\n            sellerVolume\n\t\t\t\t\t}\n\t\t\t \t\taffiliateToolsUrl\n\t\t\t  \taffiliateSupportEmail\n          skypeName\n          telegramName\n          offerImageUrl\n\t\t\t\t}\n        facets {\n\t\t\t\t\tfield\n\t\t\t\t\tbuckets {\n\t\t\t\t\t\tvalue\n\t\t\t\t\t\tcount\n\t\t\t\t\t}\n\t\t\t\t}\n\t\t\t}\n    }","variables":{"parameters":{"resultsPerPage":30,"offset":0,"nicknameMasq":null}}}',
  CURLOPT_HTTPHEADER => array(
    'Authorization: Bearer eyJraWQiOiJZMjJKT05aSXhcLzBDNWRBd0JacXNLVTk4alwvRFBFV2dYQjlzbVMrWmF4dEU9IiwiYWxnIjoiUlMyNTYifQ.eyJzdWIiOiI0NTMwOTNmMy02NzEyLTRlOTYtYWNiNS0yNzMwZWRiZjAxYzYiLCJldmVudF9pZCI6IjhkMmIxNWJiLTZmZjUtNGQyZS04Y2YzLTk0Yjk5ZjgzNzU1OCIsInRva2VuX3VzZSI6ImFjY2VzcyIsInNjb3BlIjoiYXdzLmNvZ25pdG8uc2lnbmluLnVzZXIuYWRtaW4iLCJhdXRoX3RpbWUiOjE3NTE5NzgxODcsImlzcyI6Imh0dHBzOlwvXC9jb2duaXRvLWlkcC51cy13ZXN0LTIuYW1hem9uYXdzLmNvbVwvdXMtd2VzdC0yX1RtZFhGYUhSRSIsImV4cCI6MTc1MTk4MTc4NywiaWF0IjoxNzUxOTc4MTg3LCJqdGkiOiI2MjE3MDk0OC1iN2JiLTQ0MWUtOGJjOC0xNDk5ZDk3Njc2OTQiLCJjbGllbnRfaWQiOiIxdGg1azBhM3BubG5wbW9mM3ZmOGgxYnM2MyIsInVzZXJuYW1lIjoiOTI1MDFmMWQtMmQ4ZS00YzZmLWE5NTctMGEzY2ZhYThmMzkzIn0.fOghYAAKcILPwpaYKC3BjV0tScOTbXqAw9J-v1sHKAFKn05kIOtvFtkOIJBoL9emPiCW7pJYEPUK84U-VlUJOl7RTU3M8qViZiHIdMxMgxtHc-hrJLlt5-X1PntDZ1h2WWW3hSZsVzRkobYLFYrpRU2mIaHe7_IAIPJUEFT1azZhIQTWWwW2r_qOAcO2tEkOkFRp9gkGPvz3vmh4XjYvBSsIN8WixaSk0EhDa46jkMEzRnHXl2LCURH-Br2n-Bu_J4_pnVYzQ4K_2GjF1x8u4k70syFmzPFqFE1j-MrxgpCxYJG0xEiCnOmDEMOxz2DSCsuJSnQrEGgjh4lfhZKmHQ',
    'Host: new-api.clickbank.net',
    'Content-Type: application/json'
  ),
));

$response = curl_exec($curl);

curl_close($curl);
$res_arr =  json_decode($response);*/

$response = '';

$res_arr = json_decode($response);
foreach($res_arr->data->marketplaceSearch->hits as $items){
    echo $items->site."<br />";
      $sql = "INSERT INTO `vendors`( `name`, `log`, `category`) VALUES ('".$items->site."','".addslashes(json_encode($items))."','".$items->marketplaceStats->category."')";
    mysqlInsert($sql);
}
//print_r($res_arr);
exit;
?>
<script>
setTimeout(myFunction, 3000);
function myFunction() {
  location.href = "https://www.failforum.net/crawl/getvendors.php?page=<?php echo ($_GET['page'] + 1 )?>";
}
</script>

<?php

exit;
$sql = "SELECT *  FROM `general`";
	$general = mysqlFetchRow($sql);

  ?>
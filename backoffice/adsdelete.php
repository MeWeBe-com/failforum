<?php
namespace PHPMaker2020\wachatradefinal;

// Autoload
include_once "autoload.php";

// Session
if (session_status() !== PHP_SESSION_ACTIVE)
	\Delight\Cookie\Session::start(Config("COOKIE_SAMESITE")); // Init session data

// Output buffering
ob_start();
?>
<?php

// Write header
WriteHeader(FALSE);

// Create page object
$ads_delete = new ads_delete();

// Run the page
$ads_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$ads_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fadsdelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	fadsdelete = currentForm = new ew.Form("fadsdelete", "delete");
	loadjs.done("fadsdelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $ads_delete->showPageHeader(); ?>
<?php
$ads_delete->showMessage();
?>
<form name="fadsdelete" id="fadsdelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="ads">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($ads_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($ads_delete->id->Visible) { // id ?>
		<th class="<?php echo $ads_delete->id->headerCellClass() ?>"><span id="elh_ads_id" class="ads_id"><?php echo $ads_delete->id->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$ads_delete->RecordCount = 0;
$i = 0;
while (!$ads_delete->Recordset->EOF) {
	$ads_delete->RecordCount++;
	$ads_delete->RowCount++;

	// Set row properties
	$ads->resetAttributes();
	$ads->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$ads_delete->loadRowValues($ads_delete->Recordset);

	// Render row
	$ads_delete->renderRow();
?>
	<tr <?php echo $ads->rowAttributes() ?>>
<?php if ($ads_delete->id->Visible) { // id ?>
		<td <?php echo $ads_delete->id->cellAttributes() ?>>
<span id="el<?php echo $ads_delete->RowCount ?>_ads_id" class="ads_id">
<span<?php echo $ads_delete->id->viewAttributes() ?>><?php echo $ads_delete->id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$ads_delete->Recordset->moveNext();
}
$ads_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $ads_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$ads_delete->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php include_once "footer.php"; ?>
<?php
$ads_delete->terminate();
?>
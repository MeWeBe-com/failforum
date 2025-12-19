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
$general_delete = new general_delete();

// Run the page
$general_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$general_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fgeneraldelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	fgeneraldelete = currentForm = new ew.Form("fgeneraldelete", "delete");
	loadjs.done("fgeneraldelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $general_delete->showPageHeader(); ?>
<?php
$general_delete->showMessage();
?>
<form name="fgeneraldelete" id="fgeneraldelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="general">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($general_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($general_delete->id->Visible) { // id ?>
		<th class="<?php echo $general_delete->id->headerCellClass() ?>"><span id="elh_general_id" class="general_id"><?php echo $general_delete->id->caption() ?></span></th>
<?php } ?>
<?php if ($general_delete->home_summary->Visible) { // home_summary ?>
		<th class="<?php echo $general_delete->home_summary->headerCellClass() ?>"><span id="elh_general_home_summary" class="general_home_summary"><?php echo $general_delete->home_summary->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$general_delete->RecordCount = 0;
$i = 0;
while (!$general_delete->Recordset->EOF) {
	$general_delete->RecordCount++;
	$general_delete->RowCount++;

	// Set row properties
	$general->resetAttributes();
	$general->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$general_delete->loadRowValues($general_delete->Recordset);

	// Render row
	$general_delete->renderRow();
?>
	<tr <?php echo $general->rowAttributes() ?>>
<?php if ($general_delete->id->Visible) { // id ?>
		<td <?php echo $general_delete->id->cellAttributes() ?>>
<span id="el<?php echo $general_delete->RowCount ?>_general_id" class="general_id">
<span<?php echo $general_delete->id->viewAttributes() ?>><?php echo $general_delete->id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($general_delete->home_summary->Visible) { // home_summary ?>
		<td <?php echo $general_delete->home_summary->cellAttributes() ?>>
<span id="el<?php echo $general_delete->RowCount ?>_general_home_summary" class="general_home_summary">
<span<?php echo $general_delete->home_summary->viewAttributes() ?>><?php echo $general_delete->home_summary->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$general_delete->Recordset->moveNext();
}
$general_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $general_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$general_delete->showPageFooter();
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
$general_delete->terminate();
?>
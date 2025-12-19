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
$articles_delete = new articles_delete();

// Run the page
$articles_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$articles_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticlesdelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	farticlesdelete = currentForm = new ew.Form("farticlesdelete", "delete");
	loadjs.done("farticlesdelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $articles_delete->showPageHeader(); ?>
<?php
$articles_delete->showMessage();
?>
<form name="farticlesdelete" id="farticlesdelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="articles">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($articles_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($articles_delete->category_id->Visible) { // category_id ?>
		<th class="<?php echo $articles_delete->category_id->headerCellClass() ?>"><span id="elh_articles_category_id" class="articles_category_id"><?php echo $articles_delete->category_id->caption() ?></span></th>
<?php } ?>
<?php if ($articles_delete->sub_category_id->Visible) { // sub_category_id ?>
		<th class="<?php echo $articles_delete->sub_category_id->headerCellClass() ?>"><span id="elh_articles_sub_category_id" class="articles_sub_category_id"><?php echo $articles_delete->sub_category_id->caption() ?></span></th>
<?php } ?>
<?php if ($articles_delete->title->Visible) { // title ?>
		<th class="<?php echo $articles_delete->title->headerCellClass() ?>"><span id="elh_articles_title" class="articles_title"><?php echo $articles_delete->title->caption() ?></span></th>
<?php } ?>
<?php if ($articles_delete->created_at->Visible) { // created_at ?>
		<th class="<?php echo $articles_delete->created_at->headerCellClass() ?>"><span id="elh_articles_created_at" class="articles_created_at"><?php echo $articles_delete->created_at->caption() ?></span></th>
<?php } ?>
<?php if ($articles_delete->status->Visible) { // status ?>
		<th class="<?php echo $articles_delete->status->headerCellClass() ?>"><span id="elh_articles_status" class="articles_status"><?php echo $articles_delete->status->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$articles_delete->RecordCount = 0;
$i = 0;
while (!$articles_delete->Recordset->EOF) {
	$articles_delete->RecordCount++;
	$articles_delete->RowCount++;

	// Set row properties
	$articles->resetAttributes();
	$articles->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$articles_delete->loadRowValues($articles_delete->Recordset);

	// Render row
	$articles_delete->renderRow();
?>
	<tr <?php echo $articles->rowAttributes() ?>>
<?php if ($articles_delete->category_id->Visible) { // category_id ?>
		<td <?php echo $articles_delete->category_id->cellAttributes() ?>>
<span id="el<?php echo $articles_delete->RowCount ?>_articles_category_id" class="articles_category_id">
<span<?php echo $articles_delete->category_id->viewAttributes() ?>><?php echo $articles_delete->category_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($articles_delete->sub_category_id->Visible) { // sub_category_id ?>
		<td <?php echo $articles_delete->sub_category_id->cellAttributes() ?>>
<span id="el<?php echo $articles_delete->RowCount ?>_articles_sub_category_id" class="articles_sub_category_id">
<span<?php echo $articles_delete->sub_category_id->viewAttributes() ?>><?php echo $articles_delete->sub_category_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($articles_delete->title->Visible) { // title ?>
		<td <?php echo $articles_delete->title->cellAttributes() ?>>
<span id="el<?php echo $articles_delete->RowCount ?>_articles_title" class="articles_title">
<span<?php echo $articles_delete->title->viewAttributes() ?>><?php echo $articles_delete->title->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($articles_delete->created_at->Visible) { // created_at ?>
		<td <?php echo $articles_delete->created_at->cellAttributes() ?>>
<span id="el<?php echo $articles_delete->RowCount ?>_articles_created_at" class="articles_created_at">
<span<?php echo $articles_delete->created_at->viewAttributes() ?>><?php echo $articles_delete->created_at->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($articles_delete->status->Visible) { // status ?>
		<td <?php echo $articles_delete->status->cellAttributes() ?>>
<span id="el<?php echo $articles_delete->RowCount ?>_articles_status" class="articles_status">
<span<?php echo $articles_delete->status->viewAttributes() ?>><?php echo $articles_delete->status->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$articles_delete->Recordset->moveNext();
}
$articles_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $articles_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$articles_delete->showPageFooter();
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
$articles_delete->terminate();
?>
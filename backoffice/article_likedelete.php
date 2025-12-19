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
$article_like_delete = new article_like_delete();

// Run the page
$article_like_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_like_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticle_likedelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	farticle_likedelete = currentForm = new ew.Form("farticle_likedelete", "delete");
	loadjs.done("farticle_likedelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $article_like_delete->showPageHeader(); ?>
<?php
$article_like_delete->showMessage();
?>
<form name="farticle_likedelete" id="farticle_likedelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_like">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($article_like_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($article_like_delete->article_id->Visible) { // article_id ?>
		<th class="<?php echo $article_like_delete->article_id->headerCellClass() ?>"><span id="elh_article_like_article_id" class="article_like_article_id"><?php echo $article_like_delete->article_id->caption() ?></span></th>
<?php } ?>
<?php if ($article_like_delete->ip->Visible) { // ip ?>
		<th class="<?php echo $article_like_delete->ip->headerCellClass() ?>"><span id="elh_article_like_ip" class="article_like_ip"><?php echo $article_like_delete->ip->caption() ?></span></th>
<?php } ?>
<?php if ($article_like_delete->status->Visible) { // status ?>
		<th class="<?php echo $article_like_delete->status->headerCellClass() ?>"><span id="elh_article_like_status" class="article_like_status"><?php echo $article_like_delete->status->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$article_like_delete->RecordCount = 0;
$i = 0;
while (!$article_like_delete->Recordset->EOF) {
	$article_like_delete->RecordCount++;
	$article_like_delete->RowCount++;

	// Set row properties
	$article_like->resetAttributes();
	$article_like->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$article_like_delete->loadRowValues($article_like_delete->Recordset);

	// Render row
	$article_like_delete->renderRow();
?>
	<tr <?php echo $article_like->rowAttributes() ?>>
<?php if ($article_like_delete->article_id->Visible) { // article_id ?>
		<td <?php echo $article_like_delete->article_id->cellAttributes() ?>>
<span id="el<?php echo $article_like_delete->RowCount ?>_article_like_article_id" class="article_like_article_id">
<span<?php echo $article_like_delete->article_id->viewAttributes() ?>><?php echo $article_like_delete->article_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_like_delete->ip->Visible) { // ip ?>
		<td <?php echo $article_like_delete->ip->cellAttributes() ?>>
<span id="el<?php echo $article_like_delete->RowCount ?>_article_like_ip" class="article_like_ip">
<span<?php echo $article_like_delete->ip->viewAttributes() ?>><?php echo $article_like_delete->ip->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_like_delete->status->Visible) { // status ?>
		<td <?php echo $article_like_delete->status->cellAttributes() ?>>
<span id="el<?php echo $article_like_delete->RowCount ?>_article_like_status" class="article_like_status">
<span<?php echo $article_like_delete->status->viewAttributes() ?>><?php echo $article_like_delete->status->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$article_like_delete->Recordset->moveNext();
}
$article_like_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $article_like_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$article_like_delete->showPageFooter();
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
$article_like_delete->terminate();
?>
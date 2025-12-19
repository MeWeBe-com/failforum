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
$article_comments_delete = new article_comments_delete();

// Run the page
$article_comments_delete->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_comments_delete->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticle_commentsdelete, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "delete";
	farticle_commentsdelete = currentForm = new ew.Form("farticle_commentsdelete", "delete");
	loadjs.done("farticle_commentsdelete");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $article_comments_delete->showPageHeader(); ?>
<?php
$article_comments_delete->showMessage();
?>
<form name="farticle_commentsdelete" id="farticle_commentsdelete" class="form-inline ew-form ew-delete-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_comments">
<input type="hidden" name="action" id="action" value="delete">
<?php foreach ($article_comments_delete->RecKeys as $key) { ?>
<?php $keyvalue = is_array($key) ? implode(Config("COMPOSITE_KEY_SEPARATOR"), $key) : $key; ?>
<input type="hidden" name="key_m[]" value="<?php echo HtmlEncode($keyvalue) ?>">
<?php } ?>
<div class="card ew-card ew-grid">
<div class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<table class="table ew-table">
	<thead>
	<tr class="ew-table-header">
<?php if ($article_comments_delete->category_id->Visible) { // category_id ?>
		<th class="<?php echo $article_comments_delete->category_id->headerCellClass() ?>"><span id="elh_article_comments_category_id" class="article_comments_category_id"><?php echo $article_comments_delete->category_id->caption() ?></span></th>
<?php } ?>
<?php if ($article_comments_delete->name->Visible) { // name ?>
		<th class="<?php echo $article_comments_delete->name->headerCellClass() ?>"><span id="elh_article_comments_name" class="article_comments_name"><?php echo $article_comments_delete->name->caption() ?></span></th>
<?php } ?>
<?php if ($article_comments_delete->title->Visible) { // title ?>
		<th class="<?php echo $article_comments_delete->title->headerCellClass() ?>"><span id="elh_article_comments_title" class="article_comments_title"><?php echo $article_comments_delete->title->caption() ?></span></th>
<?php } ?>
<?php if ($article_comments_delete->comment_status->Visible) { // comment_status ?>
		<th class="<?php echo $article_comments_delete->comment_status->headerCellClass() ?>"><span id="elh_article_comments_comment_status" class="article_comments_comment_status"><?php echo $article_comments_delete->comment_status->caption() ?></span></th>
<?php } ?>
<?php if ($article_comments_delete->comment_created->Visible) { // comment_created ?>
		<th class="<?php echo $article_comments_delete->comment_created->headerCellClass() ?>"><span id="elh_article_comments_comment_created" class="article_comments_comment_created"><?php echo $article_comments_delete->comment_created->caption() ?></span></th>
<?php } ?>
	</tr>
	</thead>
	<tbody>
<?php
$article_comments_delete->RecordCount = 0;
$i = 0;
while (!$article_comments_delete->Recordset->EOF) {
	$article_comments_delete->RecordCount++;
	$article_comments_delete->RowCount++;

	// Set row properties
	$article_comments->resetAttributes();
	$article_comments->RowType = ROWTYPE_VIEW; // View

	// Get the field contents
	$article_comments_delete->loadRowValues($article_comments_delete->Recordset);

	// Render row
	$article_comments_delete->renderRow();
?>
	<tr <?php echo $article_comments->rowAttributes() ?>>
<?php if ($article_comments_delete->category_id->Visible) { // category_id ?>
		<td <?php echo $article_comments_delete->category_id->cellAttributes() ?>>
<span id="el<?php echo $article_comments_delete->RowCount ?>_article_comments_category_id" class="article_comments_category_id">
<span<?php echo $article_comments_delete->category_id->viewAttributes() ?>><?php echo $article_comments_delete->category_id->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_comments_delete->name->Visible) { // name ?>
		<td <?php echo $article_comments_delete->name->cellAttributes() ?>>
<span id="el<?php echo $article_comments_delete->RowCount ?>_article_comments_name" class="article_comments_name">
<span<?php echo $article_comments_delete->name->viewAttributes() ?>><?php echo $article_comments_delete->name->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_comments_delete->title->Visible) { // title ?>
		<td <?php echo $article_comments_delete->title->cellAttributes() ?>>
<span id="el<?php echo $article_comments_delete->RowCount ?>_article_comments_title" class="article_comments_title">
<span<?php echo $article_comments_delete->title->viewAttributes() ?>><?php echo $article_comments_delete->title->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_comments_delete->comment_status->Visible) { // comment_status ?>
		<td <?php echo $article_comments_delete->comment_status->cellAttributes() ?>>
<span id="el<?php echo $article_comments_delete->RowCount ?>_article_comments_comment_status" class="article_comments_comment_status">
<span<?php echo $article_comments_delete->comment_status->viewAttributes() ?>><?php echo $article_comments_delete->comment_status->getViewValue() ?></span>
</span>
</td>
<?php } ?>
<?php if ($article_comments_delete->comment_created->Visible) { // comment_created ?>
		<td <?php echo $article_comments_delete->comment_created->cellAttributes() ?>>
<span id="el<?php echo $article_comments_delete->RowCount ?>_article_comments_comment_created" class="article_comments_comment_created">
<span<?php echo $article_comments_delete->comment_created->viewAttributes() ?>><?php echo $article_comments_delete->comment_created->getViewValue() ?></span>
</span>
</td>
<?php } ?>
	</tr>
<?php
	$article_comments_delete->Recordset->moveNext();
}
$article_comments_delete->Recordset->close();
?>
</tbody>
</table>
</div>
</div>
<div>
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("DeleteBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $article_comments_delete->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
</div>
</form>
<?php
$article_comments_delete->showPageFooter();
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
$article_comments_delete->terminate();
?>
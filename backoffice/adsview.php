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
$ads_view = new ads_view();

// Run the page
$ads_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$ads_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$ads_view->isExport()) { ?>
<script>
var fadsview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	fadsview = currentForm = new ew.Form("fadsview", "view");
	loadjs.done("fadsview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$ads_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $ads_view->ExportOptions->render("body") ?>
<?php $ads_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $ads_view->showPageHeader(); ?>
<?php
$ads_view->showMessage();
?>
<form name="fadsview" id="fadsview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="ads">
<input type="hidden" name="modal" value="<?php echo (int)$ads_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($ads_view->id->Visible) { // id ?>
	<tr id="r_id">
		<td class="<?php echo $ads_view->TableLeftColumnClass ?>"><span id="elh_ads_id"><?php echo $ads_view->id->caption() ?></span></td>
		<td data-name="id" <?php echo $ads_view->id->cellAttributes() ?>>
<span id="el_ads_id">
<span<?php echo $ads_view->id->viewAttributes() ?>><?php echo $ads_view->id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($ads_view->column_text->Visible) { // column_text ?>
	<tr id="r_column_text">
		<td class="<?php echo $ads_view->TableLeftColumnClass ?>"><span id="elh_ads_column_text"><?php echo $ads_view->column_text->caption() ?></span></td>
		<td data-name="column_text" <?php echo $ads_view->column_text->cellAttributes() ?>>
<span id="el_ads_column_text">
<span<?php echo $ads_view->column_text->viewAttributes() ?>><?php echo $ads_view->column_text->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$ads_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$ads_view->isExport()) { ?>
<script>
loadjs.ready("load", function() {

	// Startup script
	// Write your table-specific startup script here
	// console.log("page loaded");

});
</script>
<?php } ?>
<?php include_once "footer.php"; ?>
<?php
$ads_view->terminate();
?>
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
$general_view = new general_view();

// Run the page
$general_view->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$general_view->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$general_view->isExport()) { ?>
<script>
var fgeneralview, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "view";
	fgeneralview = currentForm = new ew.Form("fgeneralview", "view");
	loadjs.done("fgeneralview");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$general_view->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php $general_view->ExportOptions->render("body") ?>
<?php $general_view->OtherOptions->render("body") ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php $general_view->showPageHeader(); ?>
<?php
$general_view->showMessage();
?>
<form name="fgeneralview" id="fgeneralview" class="form-inline ew-form ew-view-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="general">
<input type="hidden" name="modal" value="<?php echo (int)$general_view->IsModal ?>">
<table class="table table-striped table-sm ew-view-table">
<?php if ($general_view->id->Visible) { // id ?>
	<tr id="r_id">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_id"><?php echo $general_view->id->caption() ?></span></td>
		<td data-name="id" <?php echo $general_view->id->cellAttributes() ?>>
<span id="el_general_id">
<span<?php echo $general_view->id->viewAttributes() ?>><?php echo $general_view->id->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->home_summary->Visible) { // home_summary ?>
	<tr id="r_home_summary">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_home_summary"><?php echo $general_view->home_summary->caption() ?></span></td>
		<td data-name="home_summary" <?php echo $general_view->home_summary->cellAttributes() ?>>
<span id="el_general_home_summary">
<span<?php echo $general_view->home_summary->viewAttributes() ?>><?php echo $general_view->home_summary->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->logo->Visible) { // logo ?>
	<tr id="r_logo">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_logo"><?php echo $general_view->logo->caption() ?></span></td>
		<td data-name="logo" <?php echo $general_view->logo->cellAttributes() ?>>
<span id="el_general_logo">
<span<?php echo $general_view->logo->viewAttributes() ?>><?php echo GetFileViewTag($general_view->logo, $general_view->logo->getViewValue(), FALSE) ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->meta_title->Visible) { // meta_title ?>
	<tr id="r_meta_title">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_meta_title"><?php echo $general_view->meta_title->caption() ?></span></td>
		<td data-name="meta_title" <?php echo $general_view->meta_title->cellAttributes() ?>>
<span id="el_general_meta_title">
<span<?php echo $general_view->meta_title->viewAttributes() ?>><?php echo $general_view->meta_title->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->meta_keyword->Visible) { // meta_keyword ?>
	<tr id="r_meta_keyword">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_meta_keyword"><?php echo $general_view->meta_keyword->caption() ?></span></td>
		<td data-name="meta_keyword" <?php echo $general_view->meta_keyword->cellAttributes() ?>>
<span id="el_general_meta_keyword">
<span<?php echo $general_view->meta_keyword->viewAttributes() ?>><?php echo $general_view->meta_keyword->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->meta_description->Visible) { // meta_description ?>
	<tr id="r_meta_description">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_meta_description"><?php echo $general_view->meta_description->caption() ?></span></td>
		<td data-name="meta_description" <?php echo $general_view->meta_description->cellAttributes() ?>>
<span id="el_general_meta_description">
<span<?php echo $general_view->meta_description->viewAttributes() ?>><?php echo $general_view->meta_description->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->footer_address->Visible) { // footer_address ?>
	<tr id="r_footer_address">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_footer_address"><?php echo $general_view->footer_address->caption() ?></span></td>
		<td data-name="footer_address" <?php echo $general_view->footer_address->cellAttributes() ?>>
<span id="el_general_footer_address">
<span<?php echo $general_view->footer_address->viewAttributes() ?>><?php echo $general_view->footer_address->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->footer_text->Visible) { // footer_text ?>
	<tr id="r_footer_text">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_footer_text"><?php echo $general_view->footer_text->caption() ?></span></td>
		<td data-name="footer_text" <?php echo $general_view->footer_text->cellAttributes() ?>>
<span id="el_general_footer_text">
<span<?php echo $general_view->footer_text->viewAttributes() ?>><?php echo $general_view->footer_text->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
<?php if ($general_view->footer_copyright->Visible) { // footer_copyright ?>
	<tr id="r_footer_copyright">
		<td class="<?php echo $general_view->TableLeftColumnClass ?>"><span id="elh_general_footer_copyright"><?php echo $general_view->footer_copyright->caption() ?></span></td>
		<td data-name="footer_copyright" <?php echo $general_view->footer_copyright->cellAttributes() ?>>
<span id="el_general_footer_copyright">
<span<?php echo $general_view->footer_copyright->viewAttributes() ?>><?php echo $general_view->footer_copyright->getViewValue() ?></span>
</span>
</td>
	</tr>
<?php } ?>
</table>
</form>
<?php
$general_view->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$general_view->isExport()) { ?>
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
$general_view->terminate();
?>
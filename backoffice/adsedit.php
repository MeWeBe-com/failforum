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
$ads_edit = new ads_edit();

// Run the page
$ads_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$ads_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fadsedit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	fadsedit = currentForm = new ew.Form("fadsedit", "edit");

	// Validate form
	fadsedit.validate = function() {
		if (!this.validateRequired)
			return true; // Ignore validation
		var $ = jQuery, fobj = this.getForm(), $fobj = $(fobj);
		if ($fobj.find("#confirm").val() == "confirm")
			return true;
		var elm, felm, uelm, addcnt = 0;
		var $k = $fobj.find("#" + this.formKeyCountName); // Get key_count
		var rowcnt = ($k[0]) ? parseInt($k.val(), 10) : 1;
		var startcnt = (rowcnt == 0) ? 0 : 1; // Check rowcnt == 0 => Inline-Add
		var gridinsert = ["insert", "gridinsert"].includes($fobj.find("#action").val()) && $k[0];
		for (var i = startcnt; i <= rowcnt; i++) {
			var infix = ($k[0]) ? String(i) : "";
			$fobj.data("rowindex", infix);
			<?php if ($ads_edit->column_text->Required) { ?>
				elm = this.getElements("x" + infix + "_column_text");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $ads_edit->column_text->caption(), $ads_edit->column_text->RequiredErrorMessage)) ?>");
			<?php } ?>

				// Call Form_CustomValidate event
				if (!this.Form_CustomValidate(fobj))
					return false;
		}

		// Process detail forms
		var dfs = $fobj.find("input[name='detailpage']").get();
		for (var i = 0; i < dfs.length; i++) {
			var df = dfs[i], val = df.value;
			if (val && ew.forms[val])
				if (!ew.forms[val].validate())
					return false;
		}
		return true;
	}

	// Form_CustomValidate
	fadsedit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	fadsedit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	loadjs.done("fadsedit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $ads_edit->showPageHeader(); ?>
<?php
$ads_edit->showMessage();
?>
<form name="fadsedit" id="fadsedit" class="<?php echo $ads_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="ads">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$ads_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($ads_edit->column_text->Visible) { // column_text ?>
	<div id="r_column_text" class="form-group row">
		<label id="elh_ads_column_text" class="<?php echo $ads_edit->LeftColumnClass ?>"><?php echo $ads_edit->column_text->caption() ?><?php echo $ads_edit->column_text->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $ads_edit->RightColumnClass ?>"><div <?php echo $ads_edit->column_text->cellAttributes() ?>>
<span id="el_ads_column_text">
<?php $ads_edit->column_text->EditAttrs->appendClass("editor"); ?>
<textarea data-table="ads" data-field="x_column_text" name="x_column_text" id="x_column_text" cols="35" rows="4" placeholder="<?php echo HtmlEncode($ads_edit->column_text->getPlaceHolder()) ?>"<?php echo $ads_edit->column_text->editAttributes() ?>><?php echo $ads_edit->column_text->EditValue ?></textarea>
<script>
loadjs.ready(["fadsedit", "editor"], function() {
	ew.createEditor("fadsedit", "x_column_text", 35, 4, <?php echo $ads_edit->column_text->ReadOnly || FALSE ? "true" : "false" ?>);
});
</script>
</span>
<?php echo $ads_edit->column_text->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
	<input type="hidden" data-table="ads" data-field="x_id" name="x_id" id="x_id" value="<?php echo HtmlEncode($ads_edit->id->CurrentValue) ?>">
<?php if (!$ads_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $ads_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $ads_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$ads_edit->showPageFooter();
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
$ads_edit->terminate();
?>
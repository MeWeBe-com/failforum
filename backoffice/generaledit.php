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
$general_edit = new general_edit();

// Run the page
$general_edit->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$general_edit->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var fgeneraledit, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "edit";
	fgeneraledit = currentForm = new ew.Form("fgeneraledit", "edit");

	// Validate form
	fgeneraledit.validate = function() {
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
			<?php if ($general_edit->home_summary->Required) { ?>
				elm = this.getElements("x" + infix + "_home_summary");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->home_summary->caption(), $general_edit->home_summary->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->logo->Required) { ?>
				felm = this.getElements("x" + infix + "_logo");
				elm = this.getElements("fn_x" + infix + "_logo");
				if (felm && elm && !ew.hasValue(elm))
					return this.onError(felm, "<?php echo JsEncode(str_replace("%s", $general_edit->logo->caption(), $general_edit->logo->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->meta_title->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_title");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->meta_title->caption(), $general_edit->meta_title->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->meta_keyword->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_keyword");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->meta_keyword->caption(), $general_edit->meta_keyword->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->meta_description->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_description");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->meta_description->caption(), $general_edit->meta_description->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->footer_address->Required) { ?>
				elm = this.getElements("x" + infix + "_footer_address");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->footer_address->caption(), $general_edit->footer_address->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->footer_text->Required) { ?>
				elm = this.getElements("x" + infix + "_footer_text");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->footer_text->caption(), $general_edit->footer_text->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($general_edit->footer_copyright->Required) { ?>
				elm = this.getElements("x" + infix + "_footer_copyright");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $general_edit->footer_copyright->caption(), $general_edit->footer_copyright->RequiredErrorMessage)) ?>");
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
	fgeneraledit.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	fgeneraledit.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	loadjs.done("fgeneraledit");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $general_edit->showPageHeader(); ?>
<?php
$general_edit->showMessage();
?>
<form name="fgeneraledit" id="fgeneraledit" class="<?php echo $general_edit->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="general">
<input type="hidden" name="action" id="action" value="update">
<input type="hidden" name="modal" value="<?php echo (int)$general_edit->IsModal ?>">
<div class="ew-edit-div"><!-- page* -->
<?php if ($general_edit->home_summary->Visible) { // home_summary ?>
	<div id="r_home_summary" class="form-group row">
		<label id="elh_general_home_summary" for="x_home_summary" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->home_summary->caption() ?><?php echo $general_edit->home_summary->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->home_summary->cellAttributes() ?>>
<span id="el_general_home_summary">
<textarea data-table="general" data-field="x_home_summary" name="x_home_summary" id="x_home_summary" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->home_summary->getPlaceHolder()) ?>"<?php echo $general_edit->home_summary->editAttributes() ?>><?php echo $general_edit->home_summary->EditValue ?></textarea>
</span>
<?php echo $general_edit->home_summary->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->logo->Visible) { // logo ?>
	<div id="r_logo" class="form-group row">
		<label id="elh_general_logo" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->logo->caption() ?><?php echo $general_edit->logo->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->logo->cellAttributes() ?>>
<span id="el_general_logo">
<div id="fd_x_logo">
<div class="input-group">
	<div class="custom-file">
		<input type="file" class="custom-file-input" title="<?php echo $general_edit->logo->title() ?>" data-table="general" data-field="x_logo" name="x_logo" id="x_logo" lang="<?php echo CurrentLanguageID() ?>"<?php echo $general_edit->logo->editAttributes() ?><?php if ($general_edit->logo->ReadOnly || $general_edit->logo->Disabled) echo " disabled"; ?>>
		<label class="custom-file-label ew-file-label" for="x_logo"><?php echo $Language->phrase("ChooseFile") ?></label>
	</div>
</div>
<input type="hidden" name="fn_x_logo" id= "fn_x_logo" value="<?php echo $general_edit->logo->Upload->FileName ?>">
<input type="hidden" name="fa_x_logo" id= "fa_x_logo" value="<?php echo (Post("fa_x_logo") == "0") ? "0" : "1" ?>">
<input type="hidden" name="fs_x_logo" id= "fs_x_logo" value="65535">
<input type="hidden" name="fx_x_logo" id= "fx_x_logo" value="<?php echo $general_edit->logo->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x_logo" id= "fm_x_logo" value="<?php echo $general_edit->logo->UploadMaxFileSize ?>">
</div>
<table id="ft_x_logo" class="table table-sm float-left ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php echo $general_edit->logo->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->meta_title->Visible) { // meta_title ?>
	<div id="r_meta_title" class="form-group row">
		<label id="elh_general_meta_title" for="x_meta_title" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->meta_title->caption() ?><?php echo $general_edit->meta_title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->meta_title->cellAttributes() ?>>
<span id="el_general_meta_title">
<textarea data-table="general" data-field="x_meta_title" name="x_meta_title" id="x_meta_title" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->meta_title->getPlaceHolder()) ?>"<?php echo $general_edit->meta_title->editAttributes() ?>><?php echo $general_edit->meta_title->EditValue ?></textarea>
</span>
<?php echo $general_edit->meta_title->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->meta_keyword->Visible) { // meta_keyword ?>
	<div id="r_meta_keyword" class="form-group row">
		<label id="elh_general_meta_keyword" for="x_meta_keyword" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->meta_keyword->caption() ?><?php echo $general_edit->meta_keyword->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->meta_keyword->cellAttributes() ?>>
<span id="el_general_meta_keyword">
<textarea data-table="general" data-field="x_meta_keyword" name="x_meta_keyword" id="x_meta_keyword" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->meta_keyword->getPlaceHolder()) ?>"<?php echo $general_edit->meta_keyword->editAttributes() ?>><?php echo $general_edit->meta_keyword->EditValue ?></textarea>
</span>
<?php echo $general_edit->meta_keyword->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->meta_description->Visible) { // meta_description ?>
	<div id="r_meta_description" class="form-group row">
		<label id="elh_general_meta_description" for="x_meta_description" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->meta_description->caption() ?><?php echo $general_edit->meta_description->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->meta_description->cellAttributes() ?>>
<span id="el_general_meta_description">
<textarea data-table="general" data-field="x_meta_description" name="x_meta_description" id="x_meta_description" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->meta_description->getPlaceHolder()) ?>"<?php echo $general_edit->meta_description->editAttributes() ?>><?php echo $general_edit->meta_description->EditValue ?></textarea>
</span>
<?php echo $general_edit->meta_description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->footer_address->Visible) { // footer_address ?>
	<div id="r_footer_address" class="form-group row">
		<label id="elh_general_footer_address" for="x_footer_address" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->footer_address->caption() ?><?php echo $general_edit->footer_address->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->footer_address->cellAttributes() ?>>
<span id="el_general_footer_address">
<textarea data-table="general" data-field="x_footer_address" name="x_footer_address" id="x_footer_address" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->footer_address->getPlaceHolder()) ?>"<?php echo $general_edit->footer_address->editAttributes() ?>><?php echo $general_edit->footer_address->EditValue ?></textarea>
</span>
<?php echo $general_edit->footer_address->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->footer_text->Visible) { // footer_text ?>
	<div id="r_footer_text" class="form-group row">
		<label id="elh_general_footer_text" for="x_footer_text" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->footer_text->caption() ?><?php echo $general_edit->footer_text->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->footer_text->cellAttributes() ?>>
<span id="el_general_footer_text">
<textarea data-table="general" data-field="x_footer_text" name="x_footer_text" id="x_footer_text" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->footer_text->getPlaceHolder()) ?>"<?php echo $general_edit->footer_text->editAttributes() ?>><?php echo $general_edit->footer_text->EditValue ?></textarea>
</span>
<?php echo $general_edit->footer_text->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($general_edit->footer_copyright->Visible) { // footer_copyright ?>
	<div id="r_footer_copyright" class="form-group row">
		<label id="elh_general_footer_copyright" for="x_footer_copyright" class="<?php echo $general_edit->LeftColumnClass ?>"><?php echo $general_edit->footer_copyright->caption() ?><?php echo $general_edit->footer_copyright->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $general_edit->RightColumnClass ?>"><div <?php echo $general_edit->footer_copyright->cellAttributes() ?>>
<span id="el_general_footer_copyright">
<textarea data-table="general" data-field="x_footer_copyright" name="x_footer_copyright" id="x_footer_copyright" cols="35" rows="4" placeholder="<?php echo HtmlEncode($general_edit->footer_copyright->getPlaceHolder()) ?>"<?php echo $general_edit->footer_copyright->editAttributes() ?>><?php echo $general_edit->footer_copyright->EditValue ?></textarea>
</span>
<?php echo $general_edit->footer_copyright->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
	<input type="hidden" data-table="general" data-field="x_id" name="x_id" id="x_id" value="<?php echo HtmlEncode($general_edit->id->CurrentValue) ?>">
<?php if (!$general_edit->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $general_edit->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("SaveBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $general_edit->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$general_edit->showPageFooter();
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
$general_edit->terminate();
?>
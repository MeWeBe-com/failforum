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
$articles_add = new articles_add();

// Run the page
$articles_add->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$articles_add->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticlesadd, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "add";
	farticlesadd = currentForm = new ew.Form("farticlesadd", "add");

	// Validate form
	farticlesadd.validate = function() {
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
			<?php if ($articles_add->meta_title->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_title");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->meta_title->caption(), $articles_add->meta_title->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->meta_keyword->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_keyword");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->meta_keyword->caption(), $articles_add->meta_keyword->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->meta_description->Required) { ?>
				elm = this.getElements("x" + infix + "_meta_description");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->meta_description->caption(), $articles_add->meta_description->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->source->Required) { ?>
				elm = this.getElements("x" + infix + "_source");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->source->caption(), $articles_add->source->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->category_id->Required) { ?>
				elm = this.getElements("x" + infix + "_category_id");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->category_id->caption(), $articles_add->category_id->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->sub_category_id->Required) { ?>
				elm = this.getElements("x" + infix + "_sub_category_id");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->sub_category_id->caption(), $articles_add->sub_category_id->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->title->Required) { ?>
				elm = this.getElements("x" + infix + "_title");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->title->caption(), $articles_add->title->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->short_description->Required) { ?>
				elm = this.getElements("x" + infix + "_short_description");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->short_description->caption(), $articles_add->short_description->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->description->Required) { ?>
				elm = this.getElements("x" + infix + "_description");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->description->caption(), $articles_add->description->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->feature_img->Required) { ?>
				felm = this.getElements("x" + infix + "_feature_img");
				elm = this.getElements("fn_x" + infix + "_feature_img");
				if (felm && elm && !ew.hasValue(elm))
					return this.onError(felm, "<?php echo JsEncode(str_replace("%s", $articles_add->feature_img->caption(), $articles_add->feature_img->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($articles_add->created_at->Required) { ?>
				elm = this.getElements("x" + infix + "_created_at");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->created_at->caption(), $articles_add->created_at->RequiredErrorMessage)) ?>");
			<?php } ?>
				elm = this.getElements("x" + infix + "_created_at");
				if (elm && !ew.checkDate(elm.value))
					return this.onError(elm, "<?php echo JsEncode($articles_add->created_at->errorMessage()) ?>");
			<?php if ($articles_add->status->Required) { ?>
				elm = this.getElements("x" + infix + "_status");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $articles_add->status->caption(), $articles_add->status->RequiredErrorMessage)) ?>");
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
	farticlesadd.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	farticlesadd.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	farticlesadd.lists["x_category_id"] = <?php echo $articles_add->category_id->Lookup->toClientList($articles_add) ?>;
	farticlesadd.lists["x_category_id"].options = <?php echo JsonEncode($articles_add->category_id->lookupOptions()) ?>;
	farticlesadd.lists["x_sub_category_id"] = <?php echo $articles_add->sub_category_id->Lookup->toClientList($articles_add) ?>;
	farticlesadd.lists["x_sub_category_id"].options = <?php echo JsonEncode($articles_add->sub_category_id->lookupOptions()) ?>;
	farticlesadd.lists["x_status"] = <?php echo $articles_add->status->Lookup->toClientList($articles_add) ?>;
	farticlesadd.lists["x_status"].options = <?php echo JsonEncode($articles_add->status->options(FALSE, TRUE)) ?>;
	loadjs.done("farticlesadd");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $articles_add->showPageHeader(); ?>
<?php
$articles_add->showMessage();
?>
<form name="farticlesadd" id="farticlesadd" class="<?php echo $articles_add->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="articles">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?php echo (int)$articles_add->IsModal ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($articles_add->meta_title->Visible) { // meta_title ?>
	<div id="r_meta_title" class="form-group row">
		<label id="elh_articles_meta_title" for="x_meta_title" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->meta_title->caption() ?><?php echo $articles_add->meta_title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->meta_title->cellAttributes() ?>>
<span id="el_articles_meta_title">
<textarea data-table="articles" data-field="x_meta_title" name="x_meta_title" id="x_meta_title" cols="35" rows="4" placeholder="<?php echo HtmlEncode($articles_add->meta_title->getPlaceHolder()) ?>"<?php echo $articles_add->meta_title->editAttributes() ?>><?php echo $articles_add->meta_title->EditValue ?></textarea>
</span>
<?php echo $articles_add->meta_title->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->meta_keyword->Visible) { // meta_keyword ?>
	<div id="r_meta_keyword" class="form-group row">
		<label id="elh_articles_meta_keyword" for="x_meta_keyword" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->meta_keyword->caption() ?><?php echo $articles_add->meta_keyword->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->meta_keyword->cellAttributes() ?>>
<span id="el_articles_meta_keyword">
<textarea data-table="articles" data-field="x_meta_keyword" name="x_meta_keyword" id="x_meta_keyword" cols="35" rows="4" placeholder="<?php echo HtmlEncode($articles_add->meta_keyword->getPlaceHolder()) ?>"<?php echo $articles_add->meta_keyword->editAttributes() ?>><?php echo $articles_add->meta_keyword->EditValue ?></textarea>
</span>
<?php echo $articles_add->meta_keyword->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->meta_description->Visible) { // meta_description ?>
	<div id="r_meta_description" class="form-group row">
		<label id="elh_articles_meta_description" for="x_meta_description" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->meta_description->caption() ?><?php echo $articles_add->meta_description->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->meta_description->cellAttributes() ?>>
<span id="el_articles_meta_description">
<textarea data-table="articles" data-field="x_meta_description" name="x_meta_description" id="x_meta_description" cols="35" rows="4" placeholder="<?php echo HtmlEncode($articles_add->meta_description->getPlaceHolder()) ?>"<?php echo $articles_add->meta_description->editAttributes() ?>><?php echo $articles_add->meta_description->EditValue ?></textarea>
</span>
<?php echo $articles_add->meta_description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->source->Visible) { // source ?>
	<div id="r_source" class="form-group row">
		<label id="elh_articles_source" for="x_source" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->source->caption() ?><?php echo $articles_add->source->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->source->cellAttributes() ?>>
<span id="el_articles_source">
<input type="text" data-table="articles" data-field="x_source" name="x_source" id="x_source" maxlength="65535" placeholder="<?php echo HtmlEncode($articles_add->source->getPlaceHolder()) ?>" value="<?php echo $articles_add->source->EditValue ?>"<?php echo $articles_add->source->editAttributes() ?>>
</span>
<?php echo $articles_add->source->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->category_id->Visible) { // category_id ?>
	<div id="r_category_id" class="form-group row">
		<label id="elh_articles_category_id" for="x_category_id" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->category_id->caption() ?><?php echo $articles_add->category_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->category_id->cellAttributes() ?>>
<span id="el_articles_category_id">
<?php $articles_add->category_id->EditAttrs->prepend("onchange", "ew.updateOptions.call(this);"); ?>
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="articles" data-field="x_category_id" data-value-separator="<?php echo $articles_add->category_id->displayValueSeparatorAttribute() ?>" id="x_category_id" name="x_category_id"<?php echo $articles_add->category_id->editAttributes() ?>>
			<?php echo $articles_add->category_id->selectOptionListHtml("x_category_id") ?>
		</select>
</div>
<?php echo $articles_add->category_id->Lookup->getParamTag($articles_add, "p_x_category_id") ?>
</span>
<?php echo $articles_add->category_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->sub_category_id->Visible) { // sub_category_id ?>
	<div id="r_sub_category_id" class="form-group row">
		<label id="elh_articles_sub_category_id" for="x_sub_category_id" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->sub_category_id->caption() ?><?php echo $articles_add->sub_category_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->sub_category_id->cellAttributes() ?>>
<span id="el_articles_sub_category_id">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="articles" data-field="x_sub_category_id" data-value-separator="<?php echo $articles_add->sub_category_id->displayValueSeparatorAttribute() ?>" id="x_sub_category_id" name="x_sub_category_id"<?php echo $articles_add->sub_category_id->editAttributes() ?>>
			<?php echo $articles_add->sub_category_id->selectOptionListHtml("x_sub_category_id") ?>
		</select>
</div>
<?php echo $articles_add->sub_category_id->Lookup->getParamTag($articles_add, "p_x_sub_category_id") ?>
</span>
<?php echo $articles_add->sub_category_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->title->Visible) { // title ?>
	<div id="r_title" class="form-group row">
		<label id="elh_articles_title" for="x_title" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->title->caption() ?><?php echo $articles_add->title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->title->cellAttributes() ?>>
<span id="el_articles_title">
<input type="text" data-table="articles" data-field="x_title" name="x_title" id="x_title" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($articles_add->title->getPlaceHolder()) ?>" value="<?php echo $articles_add->title->EditValue ?>"<?php echo $articles_add->title->editAttributes() ?>>
</span>
<?php echo $articles_add->title->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->short_description->Visible) { // short_description ?>
	<div id="r_short_description" class="form-group row">
		<label id="elh_articles_short_description" for="x_short_description" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->short_description->caption() ?><?php echo $articles_add->short_description->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->short_description->cellAttributes() ?>>
<span id="el_articles_short_description">
<textarea data-table="articles" data-field="x_short_description" name="x_short_description" id="x_short_description" cols="35" rows="4" placeholder="<?php echo HtmlEncode($articles_add->short_description->getPlaceHolder()) ?>"<?php echo $articles_add->short_description->editAttributes() ?>><?php echo $articles_add->short_description->EditValue ?></textarea>
</span>
<?php echo $articles_add->short_description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->description->Visible) { // description ?>
	<div id="r_description" class="form-group row">
		<label id="elh_articles_description" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->description->caption() ?><?php echo $articles_add->description->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->description->cellAttributes() ?>>
<span id="el_articles_description">
<?php $articles_add->description->EditAttrs->appendClass("editor"); ?>
<textarea data-table="articles" data-field="x_description" name="x_description" id="x_description" cols="35" rows="4" placeholder="<?php echo HtmlEncode($articles_add->description->getPlaceHolder()) ?>"<?php echo $articles_add->description->editAttributes() ?>><?php echo $articles_add->description->EditValue ?></textarea>
<script>
loadjs.ready(["farticlesadd", "editor"], function() {
	ew.createEditor("farticlesadd", "x_description", 35, 4, <?php echo $articles_add->description->ReadOnly || FALSE ? "true" : "false" ?>);
});
</script>
</span>
<?php echo $articles_add->description->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->feature_img->Visible) { // feature_img ?>
	<div id="r_feature_img" class="form-group row">
		<label id="elh_articles_feature_img" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->feature_img->caption() ?><?php echo $articles_add->feature_img->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->feature_img->cellAttributes() ?>>
<span id="el_articles_feature_img">
<div id="fd_x_feature_img">
<div class="input-group">
	<div class="custom-file">
		<input type="file" class="custom-file-input" title="<?php echo $articles_add->feature_img->title() ?>" data-table="articles" data-field="x_feature_img" name="x_feature_img" id="x_feature_img" lang="<?php echo CurrentLanguageID() ?>"<?php echo $articles_add->feature_img->editAttributes() ?><?php if ($articles_add->feature_img->ReadOnly || $articles_add->feature_img->Disabled) echo " disabled"; ?>>
		<label class="custom-file-label ew-file-label" for="x_feature_img"><?php echo $Language->phrase("ChooseFile") ?></label>
	</div>
</div>
<input type="hidden" name="fn_x_feature_img" id= "fn_x_feature_img" value="<?php echo $articles_add->feature_img->Upload->FileName ?>">
<input type="hidden" name="fa_x_feature_img" id= "fa_x_feature_img" value="0">
<input type="hidden" name="fs_x_feature_img" id= "fs_x_feature_img" value="65535">
<input type="hidden" name="fx_x_feature_img" id= "fx_x_feature_img" value="<?php echo $articles_add->feature_img->UploadAllowedFileExt ?>">
<input type="hidden" name="fm_x_feature_img" id= "fm_x_feature_img" value="<?php echo $articles_add->feature_img->UploadMaxFileSize ?>">
</div>
<table id="ft_x_feature_img" class="table table-sm float-left ew-upload-table"><tbody class="files"></tbody></table>
</span>
<?php echo $articles_add->feature_img->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->created_at->Visible) { // created_at ?>
	<div id="r_created_at" class="form-group row">
		<label id="elh_articles_created_at" for="x_created_at" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->created_at->caption() ?><?php echo $articles_add->created_at->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->created_at->cellAttributes() ?>>
<span id="el_articles_created_at">
<input type="text" data-table="articles" data-field="x_created_at" data-format="5" name="x_created_at" id="x_created_at" maxlength="19" placeholder="<?php echo HtmlEncode($articles_add->created_at->getPlaceHolder()) ?>" value="<?php echo $articles_add->created_at->EditValue ?>"<?php echo $articles_add->created_at->editAttributes() ?>>
<?php if (!$articles_add->created_at->ReadOnly && !$articles_add->created_at->Disabled && !isset($articles_add->created_at->EditAttrs["readonly"]) && !isset($articles_add->created_at->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["farticlesadd", "datetimepicker"], function() {
	ew.createDateTimePicker("farticlesadd", "x_created_at", {"ignoreReadonly":true,"useCurrent":false,"format":5});
});
</script>
<?php } ?>
</span>
<?php echo $articles_add->created_at->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($articles_add->status->Visible) { // status ?>
	<div id="r_status" class="form-group row">
		<label id="elh_articles_status" for="x_status" class="<?php echo $articles_add->LeftColumnClass ?>"><?php echo $articles_add->status->caption() ?><?php echo $articles_add->status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $articles_add->RightColumnClass ?>"><div <?php echo $articles_add->status->cellAttributes() ?>>
<span id="el_articles_status">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="articles" data-field="x_status" data-value-separator="<?php echo $articles_add->status->displayValueSeparatorAttribute() ?>" id="x_status" name="x_status"<?php echo $articles_add->status->editAttributes() ?>>
			<?php echo $articles_add->status->selectOptionListHtml("x_status") ?>
		</select>
</div>
</span>
<?php echo $articles_add->status->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$articles_add->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $articles_add->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("AddBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $articles_add->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$articles_add->showPageFooter();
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
$articles_add->terminate();
?>
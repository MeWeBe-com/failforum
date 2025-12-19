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
$article_comments_add = new article_comments_add();

// Run the page
$article_comments_add->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_comments_add->Page_Render();
?>
<?php include_once "header.php"; ?>
<script>
var farticle_commentsadd, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "add";
	farticle_commentsadd = currentForm = new ew.Form("farticle_commentsadd", "add");

	// Validate form
	farticle_commentsadd.validate = function() {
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
			<?php if ($article_comments_add->category_id->Required) { ?>
				elm = this.getElements("x" + infix + "_category_id");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->category_id->caption(), $article_comments_add->category_id->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->name->Required) { ?>
				elm = this.getElements("x" + infix + "_name");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->name->caption(), $article_comments_add->name->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->_email->Required) { ?>
				elm = this.getElements("x" + infix + "__email");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->_email->caption(), $article_comments_add->_email->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->title->Required) { ?>
				elm = this.getElements("x" + infix + "_title");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->title->caption(), $article_comments_add->title->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->comment_status->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_status");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->comment_status->caption(), $article_comments_add->comment_status->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->comment_text->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_text");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->comment_text->caption(), $article_comments_add->comment_text->RequiredErrorMessage)) ?>");
			<?php } ?>
			<?php if ($article_comments_add->comment_created->Required) { ?>
				elm = this.getElements("x" + infix + "_comment_created");
				if (elm && !ew.isHidden(elm) && !ew.hasValue(elm))
					return this.onError(elm, "<?php echo JsEncode(str_replace("%s", $article_comments_add->comment_created->caption(), $article_comments_add->comment_created->RequiredErrorMessage)) ?>");
			<?php } ?>
				elm = this.getElements("x" + infix + "_comment_created");
				if (elm && !ew.checkDateDef(elm.value))
					return this.onError(elm, "<?php echo JsEncode($article_comments_add->comment_created->errorMessage()) ?>");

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
	farticle_commentsadd.Form_CustomValidate = function(fobj) { // DO NOT CHANGE THIS LINE!

		// Your custom validation code here, return false if invalid.
		return true;
	}

	// Use JavaScript validation or not
	farticle_commentsadd.validateRequired = <?php echo Config("CLIENT_VALIDATE") ? "true" : "false" ?>;

	// Dynamic selection lists
	farticle_commentsadd.lists["x_category_id"] = <?php echo $article_comments_add->category_id->Lookup->toClientList($article_comments_add) ?>;
	farticle_commentsadd.lists["x_category_id"].options = <?php echo JsonEncode($article_comments_add->category_id->lookupOptions()) ?>;
	farticle_commentsadd.lists["x_comment_status"] = <?php echo $article_comments_add->comment_status->Lookup->toClientList($article_comments_add) ?>;
	farticle_commentsadd.lists["x_comment_status"].options = <?php echo JsonEncode($article_comments_add->comment_status->options(FALSE, TRUE)) ?>;
	loadjs.done("farticle_commentsadd");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php $article_comments_add->showPageHeader(); ?>
<?php
$article_comments_add->showMessage();
?>
<form name="farticle_commentsadd" id="farticle_commentsadd" class="<?php echo $article_comments_add->FormClassName ?>" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_comments">
<input type="hidden" name="action" id="action" value="insert">
<input type="hidden" name="modal" value="<?php echo (int)$article_comments_add->IsModal ?>">
<div class="ew-add-div"><!-- page* -->
<?php if ($article_comments_add->category_id->Visible) { // category_id ?>
	<div id="r_category_id" class="form-group row">
		<label id="elh_article_comments_category_id" for="x_category_id" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->category_id->caption() ?><?php echo $article_comments_add->category_id->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->category_id->cellAttributes() ?>>
<span id="el_article_comments_category_id">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_comments" data-field="x_category_id" data-value-separator="<?php echo $article_comments_add->category_id->displayValueSeparatorAttribute() ?>" id="x_category_id" name="x_category_id"<?php echo $article_comments_add->category_id->editAttributes() ?>>
			<?php echo $article_comments_add->category_id->selectOptionListHtml("x_category_id") ?>
		</select>
</div>
<?php echo $article_comments_add->category_id->Lookup->getParamTag($article_comments_add, "p_x_category_id") ?>
</span>
<?php echo $article_comments_add->category_id->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->name->Visible) { // name ?>
	<div id="r_name" class="form-group row">
		<label id="elh_article_comments_name" for="x_name" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->name->caption() ?><?php echo $article_comments_add->name->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->name->cellAttributes() ?>>
<span id="el_article_comments_name">
<input type="text" data-table="article_comments" data-field="x_name" name="x_name" id="x_name" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_add->name->getPlaceHolder()) ?>" value="<?php echo $article_comments_add->name->EditValue ?>"<?php echo $article_comments_add->name->editAttributes() ?>>
</span>
<?php echo $article_comments_add->name->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->_email->Visible) { // email ?>
	<div id="r__email" class="form-group row">
		<label id="elh_article_comments__email" for="x__email" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->_email->caption() ?><?php echo $article_comments_add->_email->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->_email->cellAttributes() ?>>
<span id="el_article_comments__email">
<input type="text" data-table="article_comments" data-field="x__email" name="x__email" id="x__email" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_add->_email->getPlaceHolder()) ?>" value="<?php echo $article_comments_add->_email->EditValue ?>"<?php echo $article_comments_add->_email->editAttributes() ?>>
</span>
<?php echo $article_comments_add->_email->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->title->Visible) { // title ?>
	<div id="r_title" class="form-group row">
		<label id="elh_article_comments_title" for="x_title" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->title->caption() ?><?php echo $article_comments_add->title->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->title->cellAttributes() ?>>
<span id="el_article_comments_title">
<input type="text" data-table="article_comments" data-field="x_title" name="x_title" id="x_title" size="30" maxlength="255" placeholder="<?php echo HtmlEncode($article_comments_add->title->getPlaceHolder()) ?>" value="<?php echo $article_comments_add->title->EditValue ?>"<?php echo $article_comments_add->title->editAttributes() ?>>
</span>
<?php echo $article_comments_add->title->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->comment_status->Visible) { // comment_status ?>
	<div id="r_comment_status" class="form-group row">
		<label id="elh_article_comments_comment_status" for="x_comment_status" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->comment_status->caption() ?><?php echo $article_comments_add->comment_status->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->comment_status->cellAttributes() ?>>
<span id="el_article_comments_comment_status">
<div class="input-group">
	<select class="custom-select ew-custom-select" data-table="article_comments" data-field="x_comment_status" data-value-separator="<?php echo $article_comments_add->comment_status->displayValueSeparatorAttribute() ?>" id="x_comment_status" name="x_comment_status"<?php echo $article_comments_add->comment_status->editAttributes() ?>>
			<?php echo $article_comments_add->comment_status->selectOptionListHtml("x_comment_status") ?>
		</select>
</div>
</span>
<?php echo $article_comments_add->comment_status->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->comment_text->Visible) { // comment_text ?>
	<div id="r_comment_text" class="form-group row">
		<label id="elh_article_comments_comment_text" for="x_comment_text" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->comment_text->caption() ?><?php echo $article_comments_add->comment_text->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->comment_text->cellAttributes() ?>>
<span id="el_article_comments_comment_text">
<textarea data-table="article_comments" data-field="x_comment_text" name="x_comment_text" id="x_comment_text" cols="35" rows="4" placeholder="<?php echo HtmlEncode($article_comments_add->comment_text->getPlaceHolder()) ?>"<?php echo $article_comments_add->comment_text->editAttributes() ?>><?php echo $article_comments_add->comment_text->EditValue ?></textarea>
</span>
<?php echo $article_comments_add->comment_text->CustomMsg ?></div></div>
	</div>
<?php } ?>
<?php if ($article_comments_add->comment_created->Visible) { // comment_created ?>
	<div id="r_comment_created" class="form-group row">
		<label id="elh_article_comments_comment_created" for="x_comment_created" class="<?php echo $article_comments_add->LeftColumnClass ?>"><?php echo $article_comments_add->comment_created->caption() ?><?php echo $article_comments_add->comment_created->Required ? $Language->phrase("FieldRequiredIndicator") : "" ?></label>
		<div class="<?php echo $article_comments_add->RightColumnClass ?>"><div <?php echo $article_comments_add->comment_created->cellAttributes() ?>>
<span id="el_article_comments_comment_created">
<input type="text" data-table="article_comments" data-field="x_comment_created" name="x_comment_created" id="x_comment_created" maxlength="19" placeholder="<?php echo HtmlEncode($article_comments_add->comment_created->getPlaceHolder()) ?>" value="<?php echo $article_comments_add->comment_created->EditValue ?>"<?php echo $article_comments_add->comment_created->editAttributes() ?>>
<?php if (!$article_comments_add->comment_created->ReadOnly && !$article_comments_add->comment_created->Disabled && !isset($article_comments_add->comment_created->EditAttrs["readonly"]) && !isset($article_comments_add->comment_created->EditAttrs["disabled"])) { ?>
<script>
loadjs.ready(["farticle_commentsadd", "datetimepicker"], function() {
	ew.createDateTimePicker("farticle_commentsadd", "x_comment_created", {"ignoreReadonly":true,"useCurrent":false,"format":0});
});
</script>
<?php } ?>
</span>
<?php echo $article_comments_add->comment_created->CustomMsg ?></div></div>
	</div>
<?php } ?>
</div><!-- /page* -->
<?php if (!$article_comments_add->IsModal) { ?>
<div class="form-group row"><!-- buttons .form-group -->
	<div class="<?php echo $article_comments_add->OffsetColumnClass ?>"><!-- buttons offset -->
<button class="btn btn-primary ew-btn" name="btn-action" id="btn-action" type="submit"><?php echo $Language->phrase("AddBtn") ?></button>
<button class="btn btn-default ew-btn" name="btn-cancel" id="btn-cancel" type="button" data-href="<?php echo $article_comments_add->getReturnUrl() ?>"><?php echo $Language->phrase("CancelBtn") ?></button>
	</div><!-- /buttons offset -->
</div><!-- /buttons .form-group -->
<?php } ?>
</form>
<?php
$article_comments_add->showPageFooter();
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
$article_comments_add->terminate();
?>
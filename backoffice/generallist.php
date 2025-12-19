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
$general_list = new general_list();

// Run the page
$general_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$general_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$general_list->isExport()) { ?>
<script>
var fgenerallist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	fgenerallist = currentForm = new ew.Form("fgenerallist", "list");
	fgenerallist.formKeyCountName = '<?php echo $general_list->FormKeyCountName ?>';
	loadjs.done("fgenerallist");
});
var fgenerallistsrch;
loadjs.ready("head", function() {

	// Form object for search
	fgenerallistsrch = currentSearchForm = new ew.Form("fgenerallistsrch");

	// Dynamic selection lists
	// Filters

	fgenerallistsrch.filterList = <?php echo $general_list->getFilterList() ?>;
	loadjs.done("fgenerallistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$general_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($general_list->TotalRecords > 0 && $general_list->ExportOptions->visible()) { ?>
<?php $general_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($general_list->ImportOptions->visible()) { ?>
<?php $general_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($general_list->SearchOptions->visible()) { ?>
<?php $general_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($general_list->FilterOptions->visible()) { ?>
<?php $general_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$general_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$general_list->isExport() && !$general->CurrentAction) { ?>
<form name="fgenerallistsrch" id="fgenerallistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="fgenerallistsrch-search-panel" class="<?php echo $general_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="general">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $general_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($general_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($general_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $general_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($general_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($general_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($general_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($general_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $general_list->showPageHeader(); ?>
<?php
$general_list->showMessage();
?>
<?php if ($general_list->TotalRecords > 0 || $general->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($general_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> general">
<?php if (!$general_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$general_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $general_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $general_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="fgenerallist" id="fgenerallist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="general">
<div id="gmp_general" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($general_list->TotalRecords > 0 || $general_list->isGridEdit()) { ?>
<table id="tbl_generallist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$general->RowType = ROWTYPE_HEADER;

// Render list options
$general_list->renderListOptions();

// Render list options (header, left)
$general_list->ListOptions->render("header", "left");
?>
<?php if ($general_list->id->Visible) { // id ?>
	<?php if ($general_list->SortUrl($general_list->id) == "") { ?>
		<th data-name="id" class="<?php echo $general_list->id->headerCellClass() ?>"><div id="elh_general_id" class="general_id"><div class="ew-table-header-caption"><?php echo $general_list->id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="id" class="<?php echo $general_list->id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $general_list->SortUrl($general_list->id) ?>', 1);"><div id="elh_general_id" class="general_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $general_list->id->caption() ?></span><span class="ew-table-header-sort"><?php if ($general_list->id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($general_list->id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($general_list->home_summary->Visible) { // home_summary ?>
	<?php if ($general_list->SortUrl($general_list->home_summary) == "") { ?>
		<th data-name="home_summary" class="<?php echo $general_list->home_summary->headerCellClass() ?>"><div id="elh_general_home_summary" class="general_home_summary"><div class="ew-table-header-caption"><?php echo $general_list->home_summary->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="home_summary" class="<?php echo $general_list->home_summary->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $general_list->SortUrl($general_list->home_summary) ?>', 1);"><div id="elh_general_home_summary" class="general_home_summary">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $general_list->home_summary->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($general_list->home_summary->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($general_list->home_summary->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$general_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($general_list->ExportAll && $general_list->isExport()) {
	$general_list->StopRecord = $general_list->TotalRecords;
} else {

	// Set the last record to display
	if ($general_list->TotalRecords > $general_list->StartRecord + $general_list->DisplayRecords - 1)
		$general_list->StopRecord = $general_list->StartRecord + $general_list->DisplayRecords - 1;
	else
		$general_list->StopRecord = $general_list->TotalRecords;
}
$general_list->RecordCount = $general_list->StartRecord - 1;
if ($general_list->Recordset && !$general_list->Recordset->EOF) {
	$general_list->Recordset->moveFirst();
	$selectLimit = $general_list->UseSelectLimit;
	if (!$selectLimit && $general_list->StartRecord > 1)
		$general_list->Recordset->move($general_list->StartRecord - 1);
} elseif (!$general->AllowAddDeleteRow && $general_list->StopRecord == 0) {
	$general_list->StopRecord = $general->GridAddRowCount;
}

// Initialize aggregate
$general->RowType = ROWTYPE_AGGREGATEINIT;
$general->resetAttributes();
$general_list->renderRow();
while ($general_list->RecordCount < $general_list->StopRecord) {
	$general_list->RecordCount++;
	if ($general_list->RecordCount >= $general_list->StartRecord) {
		$general_list->RowCount++;

		// Set up key count
		$general_list->KeyCount = $general_list->RowIndex;

		// Init row class and style
		$general->resetAttributes();
		$general->CssClass = "";
		if ($general_list->isGridAdd()) {
		} else {
			$general_list->loadRowValues($general_list->Recordset); // Load row values
		}
		$general->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$general->RowAttrs->merge(["data-rowindex" => $general_list->RowCount, "id" => "r" . $general_list->RowCount . "_general", "data-rowtype" => $general->RowType]);

		// Render row
		$general_list->renderRow();

		// Render list options
		$general_list->renderListOptions();
?>
	<tr <?php echo $general->rowAttributes() ?>>
<?php

// Render list options (body, left)
$general_list->ListOptions->render("body", "left", $general_list->RowCount);
?>
	<?php if ($general_list->id->Visible) { // id ?>
		<td data-name="id" <?php echo $general_list->id->cellAttributes() ?>>
<span id="el<?php echo $general_list->RowCount ?>_general_id">
<span<?php echo $general_list->id->viewAttributes() ?>><?php echo $general_list->id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($general_list->home_summary->Visible) { // home_summary ?>
		<td data-name="home_summary" <?php echo $general_list->home_summary->cellAttributes() ?>>
<span id="el<?php echo $general_list->RowCount ?>_general_home_summary">
<span<?php echo $general_list->home_summary->viewAttributes() ?>><?php echo $general_list->home_summary->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$general_list->ListOptions->render("body", "right", $general_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$general_list->isGridAdd())
		$general_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$general->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($general_list->Recordset)
	$general_list->Recordset->Close();
?>
<?php if (!$general_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$general_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $general_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $general_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($general_list->TotalRecords == 0 && !$general->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $general_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$general_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$general_list->isExport()) { ?>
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
$general_list->terminate();
?>
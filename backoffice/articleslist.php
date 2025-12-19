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
$articles_list = new articles_list();

// Run the page
$articles_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$articles_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$articles_list->isExport()) { ?>
<script>
var farticleslist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	farticleslist = currentForm = new ew.Form("farticleslist", "list");
	farticleslist.formKeyCountName = '<?php echo $articles_list->FormKeyCountName ?>';
	loadjs.done("farticleslist");
});
var farticleslistsrch;
loadjs.ready("head", function() {

	// Form object for search
	farticleslistsrch = currentSearchForm = new ew.Form("farticleslistsrch");

	// Dynamic selection lists
	// Filters

	farticleslistsrch.filterList = <?php echo $articles_list->getFilterList() ?>;
	loadjs.done("farticleslistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$articles_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($articles_list->TotalRecords > 0 && $articles_list->ExportOptions->visible()) { ?>
<?php $articles_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($articles_list->ImportOptions->visible()) { ?>
<?php $articles_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($articles_list->SearchOptions->visible()) { ?>
<?php $articles_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($articles_list->FilterOptions->visible()) { ?>
<?php $articles_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$articles_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$articles_list->isExport() && !$articles->CurrentAction) { ?>
<form name="farticleslistsrch" id="farticleslistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="farticleslistsrch-search-panel" class="<?php echo $articles_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="articles">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $articles_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($articles_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($articles_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $articles_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($articles_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($articles_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($articles_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($articles_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $articles_list->showPageHeader(); ?>
<?php
$articles_list->showMessage();
?>
<?php if ($articles_list->TotalRecords > 0 || $articles->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($articles_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> articles">
<?php if (!$articles_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$articles_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $articles_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $articles_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="farticleslist" id="farticleslist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="articles">
<div id="gmp_articles" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($articles_list->TotalRecords > 0 || $articles_list->isGridEdit()) { ?>
<table id="tbl_articleslist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$articles->RowType = ROWTYPE_HEADER;

// Render list options
$articles_list->renderListOptions();

// Render list options (header, left)
$articles_list->ListOptions->render("header", "left");
?>
<?php if ($articles_list->category_id->Visible) { // category_id ?>
	<?php if ($articles_list->SortUrl($articles_list->category_id) == "") { ?>
		<th data-name="category_id" class="<?php echo $articles_list->category_id->headerCellClass() ?>"><div id="elh_articles_category_id" class="articles_category_id"><div class="ew-table-header-caption"><?php echo $articles_list->category_id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="category_id" class="<?php echo $articles_list->category_id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $articles_list->SortUrl($articles_list->category_id) ?>', 1);"><div id="elh_articles_category_id" class="articles_category_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $articles_list->category_id->caption() ?></span><span class="ew-table-header-sort"><?php if ($articles_list->category_id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($articles_list->category_id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($articles_list->sub_category_id->Visible) { // sub_category_id ?>
	<?php if ($articles_list->SortUrl($articles_list->sub_category_id) == "") { ?>
		<th data-name="sub_category_id" class="<?php echo $articles_list->sub_category_id->headerCellClass() ?>"><div id="elh_articles_sub_category_id" class="articles_sub_category_id"><div class="ew-table-header-caption"><?php echo $articles_list->sub_category_id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="sub_category_id" class="<?php echo $articles_list->sub_category_id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $articles_list->SortUrl($articles_list->sub_category_id) ?>', 1);"><div id="elh_articles_sub_category_id" class="articles_sub_category_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $articles_list->sub_category_id->caption() ?></span><span class="ew-table-header-sort"><?php if ($articles_list->sub_category_id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($articles_list->sub_category_id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($articles_list->title->Visible) { // title ?>
	<?php if ($articles_list->SortUrl($articles_list->title) == "") { ?>
		<th data-name="title" class="<?php echo $articles_list->title->headerCellClass() ?>"><div id="elh_articles_title" class="articles_title"><div class="ew-table-header-caption"><?php echo $articles_list->title->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="title" class="<?php echo $articles_list->title->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $articles_list->SortUrl($articles_list->title) ?>', 1);"><div id="elh_articles_title" class="articles_title">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $articles_list->title->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($articles_list->title->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($articles_list->title->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($articles_list->created_at->Visible) { // created_at ?>
	<?php if ($articles_list->SortUrl($articles_list->created_at) == "") { ?>
		<th data-name="created_at" class="<?php echo $articles_list->created_at->headerCellClass() ?>"><div id="elh_articles_created_at" class="articles_created_at"><div class="ew-table-header-caption"><?php echo $articles_list->created_at->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="created_at" class="<?php echo $articles_list->created_at->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $articles_list->SortUrl($articles_list->created_at) ?>', 1);"><div id="elh_articles_created_at" class="articles_created_at">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $articles_list->created_at->caption() ?></span><span class="ew-table-header-sort"><?php if ($articles_list->created_at->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($articles_list->created_at->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($articles_list->status->Visible) { // status ?>
	<?php if ($articles_list->SortUrl($articles_list->status) == "") { ?>
		<th data-name="status" class="<?php echo $articles_list->status->headerCellClass() ?>"><div id="elh_articles_status" class="articles_status"><div class="ew-table-header-caption"><?php echo $articles_list->status->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="status" class="<?php echo $articles_list->status->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $articles_list->SortUrl($articles_list->status) ?>', 1);"><div id="elh_articles_status" class="articles_status">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $articles_list->status->caption() ?></span><span class="ew-table-header-sort"><?php if ($articles_list->status->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($articles_list->status->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$articles_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($articles_list->ExportAll && $articles_list->isExport()) {
	$articles_list->StopRecord = $articles_list->TotalRecords;
} else {

	// Set the last record to display
	if ($articles_list->TotalRecords > $articles_list->StartRecord + $articles_list->DisplayRecords - 1)
		$articles_list->StopRecord = $articles_list->StartRecord + $articles_list->DisplayRecords - 1;
	else
		$articles_list->StopRecord = $articles_list->TotalRecords;
}
$articles_list->RecordCount = $articles_list->StartRecord - 1;
if ($articles_list->Recordset && !$articles_list->Recordset->EOF) {
	$articles_list->Recordset->moveFirst();
	$selectLimit = $articles_list->UseSelectLimit;
	if (!$selectLimit && $articles_list->StartRecord > 1)
		$articles_list->Recordset->move($articles_list->StartRecord - 1);
} elseif (!$articles->AllowAddDeleteRow && $articles_list->StopRecord == 0) {
	$articles_list->StopRecord = $articles->GridAddRowCount;
}

// Initialize aggregate
$articles->RowType = ROWTYPE_AGGREGATEINIT;
$articles->resetAttributes();
$articles_list->renderRow();
while ($articles_list->RecordCount < $articles_list->StopRecord) {
	$articles_list->RecordCount++;
	if ($articles_list->RecordCount >= $articles_list->StartRecord) {
		$articles_list->RowCount++;

		// Set up key count
		$articles_list->KeyCount = $articles_list->RowIndex;

		// Init row class and style
		$articles->resetAttributes();
		$articles->CssClass = "";
		if ($articles_list->isGridAdd()) {
		} else {
			$articles_list->loadRowValues($articles_list->Recordset); // Load row values
		}
		$articles->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$articles->RowAttrs->merge(["data-rowindex" => $articles_list->RowCount, "id" => "r" . $articles_list->RowCount . "_articles", "data-rowtype" => $articles->RowType]);

		// Render row
		$articles_list->renderRow();

		// Render list options
		$articles_list->renderListOptions();
?>
	<tr <?php echo $articles->rowAttributes() ?>>
<?php

// Render list options (body, left)
$articles_list->ListOptions->render("body", "left", $articles_list->RowCount);
?>
	<?php if ($articles_list->category_id->Visible) { // category_id ?>
		<td data-name="category_id" <?php echo $articles_list->category_id->cellAttributes() ?>>
<span id="el<?php echo $articles_list->RowCount ?>_articles_category_id">
<span<?php echo $articles_list->category_id->viewAttributes() ?>><?php echo $articles_list->category_id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($articles_list->sub_category_id->Visible) { // sub_category_id ?>
		<td data-name="sub_category_id" <?php echo $articles_list->sub_category_id->cellAttributes() ?>>
<span id="el<?php echo $articles_list->RowCount ?>_articles_sub_category_id">
<span<?php echo $articles_list->sub_category_id->viewAttributes() ?>><?php echo $articles_list->sub_category_id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($articles_list->title->Visible) { // title ?>
		<td data-name="title" <?php echo $articles_list->title->cellAttributes() ?>>
<span id="el<?php echo $articles_list->RowCount ?>_articles_title">
<span<?php echo $articles_list->title->viewAttributes() ?>><?php echo $articles_list->title->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($articles_list->created_at->Visible) { // created_at ?>
		<td data-name="created_at" <?php echo $articles_list->created_at->cellAttributes() ?>>
<span id="el<?php echo $articles_list->RowCount ?>_articles_created_at">
<span<?php echo $articles_list->created_at->viewAttributes() ?>><?php echo $articles_list->created_at->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($articles_list->status->Visible) { // status ?>
		<td data-name="status" <?php echo $articles_list->status->cellAttributes() ?>>
<span id="el<?php echo $articles_list->RowCount ?>_articles_status">
<span<?php echo $articles_list->status->viewAttributes() ?>><?php echo $articles_list->status->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$articles_list->ListOptions->render("body", "right", $articles_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$articles_list->isGridAdd())
		$articles_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$articles->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($articles_list->Recordset)
	$articles_list->Recordset->Close();
?>
<?php if (!$articles_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$articles_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $articles_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $articles_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($articles_list->TotalRecords == 0 && !$articles->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $articles_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$articles_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$articles_list->isExport()) { ?>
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
$articles_list->terminate();
?>
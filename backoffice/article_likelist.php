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
$article_like_list = new article_like_list();

// Run the page
$article_like_list->run();

// Setup login status
SetupLoginStatus();
SetClientVar("login", LoginStatus());

// Global Page Rendering event (in userfn*.php)
Page_Rendering();

// Page Rendering event
$article_like_list->Page_Render();
?>
<?php include_once "header.php"; ?>
<?php if (!$article_like_list->isExport()) { ?>
<script>
var farticle_likelist, currentPageID;
loadjs.ready("head", function() {

	// Form object
	currentPageID = ew.PAGE_ID = "list";
	farticle_likelist = currentForm = new ew.Form("farticle_likelist", "list");
	farticle_likelist.formKeyCountName = '<?php echo $article_like_list->FormKeyCountName ?>';
	loadjs.done("farticle_likelist");
});
var farticle_likelistsrch;
loadjs.ready("head", function() {

	// Form object for search
	farticle_likelistsrch = currentSearchForm = new ew.Form("farticle_likelistsrch");

	// Dynamic selection lists
	// Filters

	farticle_likelistsrch.filterList = <?php echo $article_like_list->getFilterList() ?>;
	loadjs.done("farticle_likelistsrch");
});
</script>
<script>
loadjs.ready("head", function() {

	// Client script
	// Write your client script here, no need to add script tags.

});
</script>
<?php } ?>
<?php if (!$article_like_list->isExport()) { ?>
<div class="btn-toolbar ew-toolbar">
<?php if ($article_like_list->TotalRecords > 0 && $article_like_list->ExportOptions->visible()) { ?>
<?php $article_like_list->ExportOptions->render("body") ?>
<?php } ?>
<?php if ($article_like_list->ImportOptions->visible()) { ?>
<?php $article_like_list->ImportOptions->render("body") ?>
<?php } ?>
<?php if ($article_like_list->SearchOptions->visible()) { ?>
<?php $article_like_list->SearchOptions->render("body") ?>
<?php } ?>
<?php if ($article_like_list->FilterOptions->visible()) { ?>
<?php $article_like_list->FilterOptions->render("body") ?>
<?php } ?>
<div class="clearfix"></div>
</div>
<?php } ?>
<?php
$article_like_list->renderOtherOptions();
?>
<?php if ($Security->CanSearch()) { ?>
<?php if (!$article_like_list->isExport() && !$article_like->CurrentAction) { ?>
<form name="farticle_likelistsrch" id="farticle_likelistsrch" class="form-inline ew-form ew-ext-search-form" action="<?php echo CurrentPageName() ?>">
<div id="farticle_likelistsrch-search-panel" class="<?php echo $article_like_list->SearchPanelClass ?>">
<input type="hidden" name="cmd" value="search">
<input type="hidden" name="t" value="article_like">
	<div class="ew-extended-search">
<div id="xsr_<?php echo $article_like_list->SearchRowCount + 1 ?>" class="ew-row d-sm-flex">
	<div class="ew-quick-search input-group">
		<input type="text" name="<?php echo Config("TABLE_BASIC_SEARCH") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH") ?>" class="form-control" value="<?php echo HtmlEncode($article_like_list->BasicSearch->getKeyword()) ?>" placeholder="<?php echo HtmlEncode($Language->phrase("Search")) ?>">
		<input type="hidden" name="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" id="<?php echo Config("TABLE_BASIC_SEARCH_TYPE") ?>" value="<?php echo HtmlEncode($article_like_list->BasicSearch->getType()) ?>">
		<div class="input-group-append">
			<button class="btn btn-primary" name="btn-submit" id="btn-submit" type="submit"><?php echo $Language->phrase("SearchBtn") ?></button>
			<button type="button" data-toggle="dropdown" class="btn btn-primary dropdown-toggle dropdown-toggle-split" aria-haspopup="true" aria-expanded="false"><span id="searchtype"><?php echo $article_like_list->BasicSearch->getTypeNameShort() ?></span></button>
			<div class="dropdown-menu dropdown-menu-right">
				<a class="dropdown-item<?php if ($article_like_list->BasicSearch->getType() == "") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this);"><?php echo $Language->phrase("QuickSearchAuto") ?></a>
				<a class="dropdown-item<?php if ($article_like_list->BasicSearch->getType() == "=") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, '=');"><?php echo $Language->phrase("QuickSearchExact") ?></a>
				<a class="dropdown-item<?php if ($article_like_list->BasicSearch->getType() == "AND") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'AND');"><?php echo $Language->phrase("QuickSearchAll") ?></a>
				<a class="dropdown-item<?php if ($article_like_list->BasicSearch->getType() == "OR") { ?> active<?php } ?>" href="#" onclick="return ew.setSearchType(this, 'OR');"><?php echo $Language->phrase("QuickSearchAny") ?></a>
			</div>
		</div>
	</div>
</div>
	</div><!-- /.ew-extended-search -->
</div><!-- /.ew-search-panel -->
</form>
<?php } ?>
<?php } ?>
<?php $article_like_list->showPageHeader(); ?>
<?php
$article_like_list->showMessage();
?>
<?php if ($article_like_list->TotalRecords > 0 || $article_like->CurrentAction) { ?>
<div class="card ew-card ew-grid<?php if ($article_like_list->isAddOrEdit()) { ?> ew-grid-add-edit<?php } ?> article_like">
<?php if (!$article_like_list->isExport()) { ?>
<div class="card-header ew-grid-upper-panel">
<?php if (!$article_like_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $article_like_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $article_like_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
<form name="farticle_likelist" id="farticle_likelist" class="form-inline ew-form ew-list-form" action="<?php echo CurrentPageName() ?>" method="post">
<?php if ($Page->CheckToken) { ?>
<input type="hidden" name="<?php echo Config("TOKEN_NAME") ?>" value="<?php echo $Page->Token ?>">
<?php } ?>
<input type="hidden" name="t" value="article_like">
<div id="gmp_article_like" class="<?php echo ResponsiveTableClass() ?>card-body ew-grid-middle-panel">
<?php if ($article_like_list->TotalRecords > 0 || $article_like_list->isGridEdit()) { ?>
<table id="tbl_article_likelist" class="table ew-table"><!-- .ew-table -->
<thead>
	<tr class="ew-table-header">
<?php

// Header row
$article_like->RowType = ROWTYPE_HEADER;

// Render list options
$article_like_list->renderListOptions();

// Render list options (header, left)
$article_like_list->ListOptions->render("header", "left");
?>
<?php if ($article_like_list->article_id->Visible) { // article_id ?>
	<?php if ($article_like_list->SortUrl($article_like_list->article_id) == "") { ?>
		<th data-name="article_id" class="<?php echo $article_like_list->article_id->headerCellClass() ?>"><div id="elh_article_like_article_id" class="article_like_article_id"><div class="ew-table-header-caption"><?php echo $article_like_list->article_id->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="article_id" class="<?php echo $article_like_list->article_id->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_like_list->SortUrl($article_like_list->article_id) ?>', 1);"><div id="elh_article_like_article_id" class="article_like_article_id">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_like_list->article_id->caption() ?></span><span class="ew-table-header-sort"><?php if ($article_like_list->article_id->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_like_list->article_id->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_like_list->ip->Visible) { // ip ?>
	<?php if ($article_like_list->SortUrl($article_like_list->ip) == "") { ?>
		<th data-name="ip" class="<?php echo $article_like_list->ip->headerCellClass() ?>"><div id="elh_article_like_ip" class="article_like_ip"><div class="ew-table-header-caption"><?php echo $article_like_list->ip->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="ip" class="<?php echo $article_like_list->ip->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_like_list->SortUrl($article_like_list->ip) ?>', 1);"><div id="elh_article_like_ip" class="article_like_ip">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_like_list->ip->caption() ?><?php echo $Language->phrase("SrchLegend") ?></span><span class="ew-table-header-sort"><?php if ($article_like_list->ip->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_like_list->ip->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php if ($article_like_list->status->Visible) { // status ?>
	<?php if ($article_like_list->SortUrl($article_like_list->status) == "") { ?>
		<th data-name="status" class="<?php echo $article_like_list->status->headerCellClass() ?>"><div id="elh_article_like_status" class="article_like_status"><div class="ew-table-header-caption"><?php echo $article_like_list->status->caption() ?></div></div></th>
	<?php } else { ?>
		<th data-name="status" class="<?php echo $article_like_list->status->headerCellClass() ?>"><div class="ew-pointer" onclick="ew.sort(event, '<?php echo $article_like_list->SortUrl($article_like_list->status) ?>', 1);"><div id="elh_article_like_status" class="article_like_status">
			<div class="ew-table-header-btn"><span class="ew-table-header-caption"><?php echo $article_like_list->status->caption() ?></span><span class="ew-table-header-sort"><?php if ($article_like_list->status->getSort() == "ASC") { ?><i class="fas fa-sort-up"></i><?php } elseif ($article_like_list->status->getSort() == "DESC") { ?><i class="fas fa-sort-down"></i><?php } ?></span></div>
		</div></div></th>
	<?php } ?>
<?php } ?>
<?php

// Render list options (header, right)
$article_like_list->ListOptions->render("header", "right");
?>
	</tr>
</thead>
<tbody>
<?php
if ($article_like_list->ExportAll && $article_like_list->isExport()) {
	$article_like_list->StopRecord = $article_like_list->TotalRecords;
} else {

	// Set the last record to display
	if ($article_like_list->TotalRecords > $article_like_list->StartRecord + $article_like_list->DisplayRecords - 1)
		$article_like_list->StopRecord = $article_like_list->StartRecord + $article_like_list->DisplayRecords - 1;
	else
		$article_like_list->StopRecord = $article_like_list->TotalRecords;
}
$article_like_list->RecordCount = $article_like_list->StartRecord - 1;
if ($article_like_list->Recordset && !$article_like_list->Recordset->EOF) {
	$article_like_list->Recordset->moveFirst();
	$selectLimit = $article_like_list->UseSelectLimit;
	if (!$selectLimit && $article_like_list->StartRecord > 1)
		$article_like_list->Recordset->move($article_like_list->StartRecord - 1);
} elseif (!$article_like->AllowAddDeleteRow && $article_like_list->StopRecord == 0) {
	$article_like_list->StopRecord = $article_like->GridAddRowCount;
}

// Initialize aggregate
$article_like->RowType = ROWTYPE_AGGREGATEINIT;
$article_like->resetAttributes();
$article_like_list->renderRow();
while ($article_like_list->RecordCount < $article_like_list->StopRecord) {
	$article_like_list->RecordCount++;
	if ($article_like_list->RecordCount >= $article_like_list->StartRecord) {
		$article_like_list->RowCount++;

		// Set up key count
		$article_like_list->KeyCount = $article_like_list->RowIndex;

		// Init row class and style
		$article_like->resetAttributes();
		$article_like->CssClass = "";
		if ($article_like_list->isGridAdd()) {
		} else {
			$article_like_list->loadRowValues($article_like_list->Recordset); // Load row values
		}
		$article_like->RowType = ROWTYPE_VIEW; // Render view

		// Set up row id / data-rowindex
		$article_like->RowAttrs->merge(["data-rowindex" => $article_like_list->RowCount, "id" => "r" . $article_like_list->RowCount . "_article_like", "data-rowtype" => $article_like->RowType]);

		// Render row
		$article_like_list->renderRow();

		// Render list options
		$article_like_list->renderListOptions();
?>
	<tr <?php echo $article_like->rowAttributes() ?>>
<?php

// Render list options (body, left)
$article_like_list->ListOptions->render("body", "left", $article_like_list->RowCount);
?>
	<?php if ($article_like_list->article_id->Visible) { // article_id ?>
		<td data-name="article_id" <?php echo $article_like_list->article_id->cellAttributes() ?>>
<span id="el<?php echo $article_like_list->RowCount ?>_article_like_article_id">
<span<?php echo $article_like_list->article_id->viewAttributes() ?>><?php echo $article_like_list->article_id->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_like_list->ip->Visible) { // ip ?>
		<td data-name="ip" <?php echo $article_like_list->ip->cellAttributes() ?>>
<span id="el<?php echo $article_like_list->RowCount ?>_article_like_ip">
<span<?php echo $article_like_list->ip->viewAttributes() ?>><?php echo $article_like_list->ip->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
	<?php if ($article_like_list->status->Visible) { // status ?>
		<td data-name="status" <?php echo $article_like_list->status->cellAttributes() ?>>
<span id="el<?php echo $article_like_list->RowCount ?>_article_like_status">
<span<?php echo $article_like_list->status->viewAttributes() ?>><?php echo $article_like_list->status->getViewValue() ?></span>
</span>
</td>
	<?php } ?>
<?php

// Render list options (body, right)
$article_like_list->ListOptions->render("body", "right", $article_like_list->RowCount);
?>
	</tr>
<?php
	}
	if (!$article_like_list->isGridAdd())
		$article_like_list->Recordset->moveNext();
}
?>
</tbody>
</table><!-- /.ew-table -->
<?php } ?>
</div><!-- /.ew-grid-middle-panel -->
<?php if (!$article_like->CurrentAction) { ?>
<input type="hidden" name="action" id="action" value="">
<?php } ?>
</form><!-- /.ew-list-form -->
<?php

// Close recordset
if ($article_like_list->Recordset)
	$article_like_list->Recordset->Close();
?>
<?php if (!$article_like_list->isExport()) { ?>
<div class="card-footer ew-grid-lower-panel">
<?php if (!$article_like_list->isGridAdd()) { ?>
<form name="ew-pager-form" class="form-inline ew-form ew-pager-form" action="<?php echo CurrentPageName() ?>">
<?php echo $article_like_list->Pager->render() ?>
</form>
<?php } ?>
<div class="ew-list-other-options">
<?php $article_like_list->OtherOptions->render("body", "bottom") ?>
</div>
<div class="clearfix"></div>
</div>
<?php } ?>
</div><!-- /.ew-grid -->
<?php } ?>
<?php if ($article_like_list->TotalRecords == 0 && !$article_like->CurrentAction) { // Show other options ?>
<div class="ew-list-other-options">
<?php $article_like_list->OtherOptions->render("body") ?>
</div>
<div class="clearfix"></div>
<?php } ?>
<?php
$article_like_list->showPageFooter();
if (Config("DEBUG"))
	echo GetDebugMessage();
?>
<?php if (!$article_like_list->isExport()) { ?>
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
$article_like_list->terminate();
?>
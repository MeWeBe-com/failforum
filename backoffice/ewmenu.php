<?php
namespace PHPMaker2020\wachatradefinal;

// Menu Language
if ($Language && function_exists(PROJECT_NAMESPACE . "Config") && $Language->LanguageFolder == Config("LANGUAGE_FOLDER")) {
	$MenuRelativePath = "";
	$MenuLanguage = &$Language;
} else { // Compat reports
	$LANGUAGE_FOLDER = "../lang/";
	$MenuRelativePath = "../";
	$MenuLanguage = new Language();
}

// Navbar menu
$topMenu = new Menu("navbar", TRUE, TRUE);
echo $topMenu->toScript();

// Sidebar menu
$sideMenu = new Menu("menu", TRUE, FALSE);
$sideMenu->addMenuItem(1, "mi_admin", $MenuLanguage->MenuPhrase("1", "MenuText"), $MenuRelativePath . "adminlist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}admin'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(2, "mi_ads", $MenuLanguage->MenuPhrase("2", "MenuText"), $MenuRelativePath . "adslist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}ads'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(3, "mi_article_comments", $MenuLanguage->MenuPhrase("3", "MenuText"), $MenuRelativePath . "article_commentslist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}article_comments'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(4, "mi_article_like", $MenuLanguage->MenuPhrase("4", "MenuText"), $MenuRelativePath . "article_likelist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}article_like'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(5, "mi_articles", $MenuLanguage->MenuPhrase("5", "MenuText"), $MenuRelativePath . "articleslist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}articles'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(6, "mi_category", $MenuLanguage->MenuPhrase("6", "MenuText"), $MenuRelativePath . "categorylist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}category'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(7, "mi_general", $MenuLanguage->MenuPhrase("7", "MenuText"), $MenuRelativePath . "generallist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}general'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(8, "mi_sub_category", $MenuLanguage->MenuPhrase("8", "MenuText"), $MenuRelativePath . "sub_categorylist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}sub_category'), FALSE, FALSE, "", "", FALSE);
$sideMenu->addMenuItem(9, "mi_users", $MenuLanguage->MenuPhrase("9", "MenuText"), $MenuRelativePath . "userslist.php", -1, "", IsLoggedIn() || AllowListMenu('{24E0EE99-258E-4307-826E-F24F130B1D4A}users'), FALSE, FALSE, "", "", FALSE);
echo $sideMenu->toScript();
?>
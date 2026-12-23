<?php
/*
 * phpMyAdmin configuration for XAMPP (Windows)
 * Save as: C:\xampp\phpMyAdmin\config.inc.php
 * (Back up your old file first, e.g. rename it to config.inc.php.bak)
 */

declare(strict_types=1);

/* Used for cookie encryption; any random 32-character string works */
$cfg['blowfish_secret'] = 'k3Jf9sL2mQ8xZ1vB7nT4wY6pA0dRcE5h';

$i = 0;
$i++;

/* Authentication type.
 * 'config' = phpMyAdmin logs in automatically using the user/password below.
 * Change to 'cookie' if you want a login page instead (then leave user/password empty).
 */
$cfg['Servers'][$i]['auth_type'] = 'config';
$cfg['Servers'][$i]['user'] = 'root';

/* IMPORTANT: put your actual MySQL root password between the quotes.
 * If you never set a root password, leave it as '' (empty).
 */
$cfg['Servers'][$i]['password'] = '';

$cfg['Servers'][$i]['host'] = '127.0.0.1';
$cfg['Servers'][$i]['port'] = '3307'; // matches your attendance_system/config.php
$cfg['Servers'][$i]['compress'] = false;
$cfg['Servers'][$i]['AllowNoPassword'] = true;

/* Control user ('pma') disabled to fix:
 * "Access denied for user 'pma'@'localhost' (using password: NO)"
 * These only enable advanced features (bookmarks, relations, etc.).
 */
// $cfg['Servers'][$i]['controluser'] = 'pma';
// $cfg['Servers'][$i]['controlpass'] = '';

/* Advanced features storage is disabled, so these stay commented out */
// $cfg['Servers'][$i]['pmadb'] = 'phpmyadmin';
// $cfg['Servers'][$i]['bookmarktable'] = 'pma__bookmark';
// $cfg['Servers'][$i]['relation'] = 'pma__relation';
// $cfg['Servers'][$i]['table_info'] = 'pma__table_info';
// $cfg['Servers'][$i]['table_coords'] = 'pma__table_coords';
// $cfg['Servers'][$i]['pdf_pages'] = 'pma__pdf_pages';
// $cfg['Servers'][$i]['column_info'] = 'pma__column_info';
// $cfg['Servers'][$i]['history'] = 'pma__history';
// $cfg['Servers'][$i]['designer_coords'] = 'pma__designer_coords';
// $cfg['Servers'][$i]['tracking'] = 'pma__tracking';
// $cfg['Servers'][$i]['userconfig'] = 'pma__userconfig';
// $cfg['Servers'][$i]['recent'] = 'pma__recent';
// $cfg['Servers'][$i]['favorite'] = 'pma__favorite';
// $cfg['Servers'][$i]['users'] = 'pma__users';
// $cfg['Servers'][$i]['usergroups'] = 'pma__usergroups';
// $cfg['Servers'][$i]['navigationhiding'] = 'pma__navigationhiding';
// $cfg['Servers'][$i]['savedsearches'] = 'pma__savedsearches';
// $cfg['Servers'][$i]['central_columns'] = 'pma__central_columns';
// $cfg['Servers'][$i]['designer_settings'] = 'pma__designer_settings';
// $cfg['Servers'][$i]['export_templates'] = 'pma__export_templates';

/* Directories for import/export */
$cfg['UploadDir'] = '';
$cfg['SaveDir'] = '';

/* Hide the "advanced features not configured" warning */
$cfg['PmaNoRelation_DisableWarning'] = true;

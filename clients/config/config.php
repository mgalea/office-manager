<?php
/*This name will represent title in auto generated mail*/
define('NAME', 'Random Group Office Manager');
/*Domain name like www.yourdomain.com*/
define('URL', 'https://portal.rnggaming.com/');
define('URL_CLIENTS', 'https://portal.rnggaming.com/clients/');
/*Support Email*/
define('SITEEMAIL', 'info@rnggaming.com');
/*Organization Address*/
define('ADDRESS', 'Random Group F26, MOSTA TECHNOPARK MOSTA, MST3000, MALTA');

/*Application Address*/
define('DIR_ROUTE', 'index.php?route=');
define('DIR', 'C:/www/office-manager/');
define('DIR_CLIENTS', 'C:/www/office-manager/clients/');
define('DIR_APP', 'C:/www/office-manager/clients/app/');
define('DIR_BUILDER', 'C:/www/office-manager/clients/builder/');
define('DIR_UPLOADS', 'C:/www/office-manager/public/uploads');
/*SMTP Credentials*/

/** SMTP Credentials **/
define('SMTP_HOST', 'mail.rnggaming.com');
define('SMTP_PORT', '587');

/** MySQL settings - You can get this info from your web host **/
/*Database hostname*/
define('DB_HOSTNAME', 'localhost');
/*Database Username*/
define('DB_USERNAME', 'cube_app');
/*Database Password*/
define('DB_PASSWORD', (require dirname(__DIR__, 2) . '/config/db.local.php'));
/*Database Name*/
define('DB_DATABASE', 'office_manager');
/*Table Prefix*/
define('DB_PREFIX', 'kk_');

define('AUTH_KEY', '&}oQ(oV#g|{f0<yTX%bSZsbUNB%0M4GTfGOIg3H8PHbE{S5wQm8OqJP-P9V782TB');
define('LOGGED_IN_SALT', 'IL{v;sT6Z0S1H#0SuHujwcuz35VSvl|R7HWR2MsWus#e)E7E5(JggF(e8hwmaELz');
define('TOKEN', 'yyjB|-}?|#5X>4}4*36comO*ax76ZRF{pCx|VsvUQycBYIyv6fzzQ8s%vPfJ)1j>');
define('TOKEN_SALT', 'ld8v<hU52>wIteyP7vDPiVu}szZo0(hrq%{yF)AN>zO#GdiSK%dklcuYy((lwIIr');

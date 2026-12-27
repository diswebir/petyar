<?php
declare(strict_types=1);
/** Installer-mode routes (only registered while installed.lock is absent). */
return [
    ['GET', '/', 'Installer\InstallerController@root'],
    ['GET', '/install', 'Installer\InstallerController@welcome'],
    ['POST', '/install/token', 'Installer\InstallerController@submitToken'],
    ['GET', '/install/environment', 'Installer\InstallerController@environment'],
    ['POST', '/install/environment', 'Installer\InstallerController@environmentContinue'],
    ['GET', '/install/database', 'Installer\InstallerController@databaseForm'],
    ['POST', '/install/database', 'Installer\InstallerController@databaseSubmit'],
    ['GET', '/install/migrate', 'Installer\InstallerController@migrateForm'],
    ['POST', '/install/migrate', 'Installer\InstallerController@migrateSubmit'],
    ['GET', '/install/admin', 'Installer\InstallerController@adminForm'],
    ['POST', '/install/admin', 'Installer\InstallerController@adminSubmit'],
    ['GET', '/install/settings', 'Installer\InstallerController@settingsForm'],
    ['POST', '/install/settings', 'Installer\InstallerController@settingsSubmit'],
    ['GET', '/install/verify', 'Installer\InstallerController@verifyForm'],
    ['POST', '/install/finish', 'Installer\InstallerController@finish'],
];

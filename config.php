<?php
/* =========================================================
   BEST PRESCHOOL AND DAYCARE - configuration (PHP + MySQL)

   1. phpMyAdmin > your empty database > Import > bestpreschool.sql
   2. Fill in the four database lines below.
   Everything else is managed in the Admin Panel.
   ========================================================= */

define('DB_HOST', 'localhost');
define('DB_NAME', 'u585870322_bestpre');      // e.g. u123456789_bestpreschool
define('DB_USER', 'u585870322_bestpre');      // e.g. u123456789_bestpreschool
define('DB_PASS', 'O>6mlr^Wm');
/* ---------- Email - Resend (https://resend.com) ----------
   Paste the API key in Admin > Resend API Key.
   You may also put it here; a key saved in the admin is used instead. */
define('RESEND_API_KEY', '');                                   // re_xxxxxxxx (optional)
define('RESEND_API_URL', 'https://api.resend.com/emails');
// Sender for Resend: the domain already verified for the Motherhood website.
define('RESEND_FROM', 'info@littledreamersatcambridge.com');

/* Forgot the Super Admin password? Write a temporary one here (10+ characters),
   open /admin/ once, log in with it, then empty this line again. */
define('SUPERADMIN_RESET_PASS', '');

date_default_timezone_set('Asia/Kolkata');
error_reporting(E_ALL);
ini_set('display_errors', '0');
ini_set('log_errors', '1');

<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-03-12 04:29:37 --> 404 Page Not Found: Portal0000htm/index
ERROR - 2025-03-12 04:29:37 --> 404 Page Not Found: Portal/Portal.mwsl
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-03-12 04:29:37 --> 404 Page Not Found: Webui/index
ERROR - 2025-03-12 04:29:37 --> 404 Page Not Found: Re1t/index
ERROR - 2025-03-12 04:29:37 --> 404 Page Not Found: Mainpl/index
ERROR - 2025-03-12 04:29:38 --> 404 Page Not Found: Indexshtml/index
ERROR - 2025-03-12 04:29:38 --> 404 Page Not Found: __Additional/index
ERROR - 2025-03-12 04:29:38 --> 404 Page Not Found: Docs/cplugError.html
ERROR - 2025-03-12 04:29:38 --> 404 Page Not Found: Indexcfm/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Owa/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Homehtml/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Pools/default
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: HNAP1/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Startasp/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Owa/index
ERROR - 2025-03-12 04:29:39 --> 404 Page Not Found: Pools/index
ERROR - 2025-03-12 04:29:40 --> 404 Page Not Found: api/V2/about
ERROR - 2025-03-12 04:29:40 --> 404 Page Not Found: Rest/applinks
ERROR - 2025-03-12 04:29:40 --> 404 Page Not Found: Webui/index
ERROR - 2025-03-12 04:29:40 --> 404 Page Not Found: Confluence/rest
ERROR - 2025-03-12 04:29:46 --> 404 Page Not Found: Git/HEAD
ERROR - 2025-03-12 04:29:47 --> 404 Page Not Found: Localstartjhtml/index
ERROR - 2025-03-12 07:35:48 --> Notifications - Could not email confirmation details of appointment (2) : Could not instantiate mail function.
ERROR - 2025-03-12 07:35:48 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 /var/www/easyappointments/application/libraries/Notifications.php(110): Email_messages->send_appointment_saved()
#4 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#5 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#6 /var/www/easyappointments/index.php(331): require_once('...')
#7 {main}
ERROR - 2025-03-12 11:35:43 --> Notifications - Could not email confirmation details of appointment (3) : Could not instantiate mail function.
ERROR - 2025-03-12 11:35:43 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1689): PHPMailer\PHPMailer\PHPMailer->mailSend()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#2 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#3 /var/www/easyappointments/application/libraries/Notifications.php(110): Email_messages->send_appointment_saved()
#4 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#5 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#6 /var/www/easyappointments/index.php(331): require_once('...')
#7 {main}
ERROR - 2025-03-12 11:43:16 --> JSON exception: {"success":false,"message":"Identifiants fournis invalides, veuillez r\u00e9essayer.","trace":"InvalidArgumentException 'Identifiants fournis invalides, veuillez r\u00e9essayer.' in \/var\/www\/easyappointments\/application\/controllers\/Login.php(84)\n#0 \/var\/www\/easyappointments\/system\/core\/CodeIgniter.php(481): Login->validate()\n#1 \/var\/www\/easyappointments\/index.php(331): require_once('...')\n#2 {main}"}

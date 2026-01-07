<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-04 12:57:38 --> Severity: Warning --> Packets out of order. Expected 1 received 0. Packet size=145 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-06-04 12:57:38 --> Severity: Warning --> Packets out of order. Expected 1 received 35. Packet size=1032191 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-06-04 20:46:54 --> Could not find the language line "please_select"
ERROR - 2025-06-04 20:46:54 --> Could not find the language line "please_select"
ERROR - 2025-06-04 20:47:13 --> 404 Page Not Found: Sitemapxml/index
ERROR - 2025-06-04 20:47:15 --> 404 Page Not Found: Configjson/index
ERROR - 2025-06-04 22:08:46 --> JSON exception: {"success":false,"message":"Identifiants fournis invalides, veuillez r\u00e9essayer.","trace":"InvalidArgumentException 'Identifiants fournis invalides, veuillez r\u00e9essayer.' in \/var\/www\/easyappointments\/application\/controllers\/Login.php(84)\n#0 \/var\/www\/easyappointments\/system\/core\/CodeIgniter.php(481): Login->validate()\n#1 \/var\/www\/easyappointments\/index.php(331): require_once('...')\n#2 {main}"}
ERROR - 2025-06-04 22:09:53 --> Notifications - Could not email confirmation details of appointment (11) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:09:53 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:11:20 --> Notifications - Could not email confirmation details of appointment (12) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:11:20 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:27:23 --> JSON exception: {"success":false,"message":"Ce client a d\u00e9j\u00e0 un rendez-vous pendant la p\u00e9riode de r\u00e9servation demand\u00e9e.","trace":"RuntimeException 'Ce client a d\u00e9j\u00e0 un rendez-vous pendant la p\u00e9riode de r\u00e9servation demand\u00e9e.' in \/var\/www\/easyappointments\/application\/controllers\/Booking.php(395)\n#0 \/var\/www\/easyappointments\/system\/core\/CodeIgniter.php(481): Booking->register()\n#1 \/var\/www\/easyappointments\/index.php(331): require_once('...')\n#2 {main}"}
ERROR - 2025-06-04 22:27:40 --> Notifications - Could not email confirmation details of appointment (13) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:27:40 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:35:40 --> Notifications - Could not email confirmation details of appointment (14) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:35:40 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:40:29 --> Notifications - Could not email confirmation details of appointment (15) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:40:29 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:42:06 --> Notifications - Could not email confirmation details of appointment (16) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:42:06 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:49:31 --> Notifications - Could not email confirmation details of appointment (17) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:49:31 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:50:12 --> JSON exception: {"success":false,"message":"Cette heure de rendez n\u2019est malheureusement pas disponible. Merci de s\u00e9lectionner une autre heure pour votre rendez-vous.","trace":"RuntimeException 'Cette heure de rendez n\u2019est malheureusement pas disponible. Merci de s\u00e9lectionner une autre heure pour votre rendez-vous.' in \/var\/www\/easyappointments\/application\/controllers\/Booking.php(363)\n#0 \/var\/www\/easyappointments\/system\/core\/CodeIgniter.php(481): Booking->register()\n#1 \/var\/www\/easyappointments\/index.php(331): require_once('...')\n#2 {main}"}
ERROR - 2025-06-04 22:50:49 --> Notifications - Could not email confirmation details of appointment (18) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:50:49 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 22:55:22 --> Notifications - Could not email confirmation details of appointment (19) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 22:55:22 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-04 23:13:23 --> Notifications - Could not email confirmation details of appointment (20) : SMTP Error: Could not authenticate.
ERROR - 2025-06-04 23:13:23 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}

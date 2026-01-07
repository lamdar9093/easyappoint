<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-06-08 04:53:05 --> 404 Page Not Found: Sitemapxml/index
ERROR - 2025-06-08 05:55:56 --> Severity: Warning --> Packets out of order. Expected 1 received 0. Packet size=145 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-06-08 05:55:56 --> Severity: Warning --> Packets out of order. Expected 1 received 35. Packet size=1032191 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-06-08 05:56:22 --> Notifications - Could not email confirmation details of appointment (21) : SMTP Error: Could not authenticate.
ERROR - 2025-06-08 05:56:22 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-08 05:58:08 --> Notifications - Could not email confirmation details of appointment (22) : SMTP Error: Could not authenticate.
ERROR - 2025-06-08 05:58:08 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}
ERROR - 2025-06-08 16:57:51 --> 404 Page Not Found: DqgqoeCXckuwPtxov/index
ERROR - 2025-06-08 16:57:52 --> 404 Page Not Found: DqgqoeCXckuwPtxov/index

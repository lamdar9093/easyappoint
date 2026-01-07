<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-03-15 08:04:07 --> Severity: Warning --> Packets out of order. Expected 1 received 0. Packet size=145 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-03-15 08:04:07 --> Severity: Warning --> Packets out of order. Expected 1 received 35. Packet size=1032191 /var/www/easyappointments/system/database/drivers/mysqli/mysqli_driver.php 203
ERROR - 2025-03-15 08:13:39 --> JSON exception: {"success":false,"message":"Identifiants fournis invalides, veuillez r\u00e9essayer.","trace":"InvalidArgumentException 'Identifiants fournis invalides, veuillez r\u00e9essayer.' in \/var\/www\/easyappointments\/application\/controllers\/Login.php(84)\n#0 \/var\/www\/easyappointments\/system\/core\/CodeIgniter.php(481): Login->validate()\n#1 \/var\/www\/easyappointments\/index.php(331): require_once('...')\n#2 {main}"}
ERROR - 2025-03-15 15:14:29 --> Notifications - Could not email confirmation details of appointment (8) : SMTP Error: Could not authenticate.
ERROR - 2025-03-15 15:14:29 --> #0 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(2058): PHPMailer\PHPMailer\PHPMailer->smtpConnect()
#1 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1687): PHPMailer\PHPMailer\PHPMailer->smtpSend()
#2 /var/www/easyappointments/vendor/phpmailer/phpmailer/src/PHPMailer.php(1521): PHPMailer\PHPMailer\PHPMailer->postSend()
#3 /var/www/easyappointments/application/libraries/Email_messages.php(119): PHPMailer\PHPMailer\PHPMailer->send()
#4 /var/www/easyappointments/application/libraries/Notifications.php(83): Email_messages->send_appointment_saved()
#5 /var/www/easyappointments/application/controllers/Booking.php(463): Notifications->notify_appointment_saved()
#6 /var/www/easyappointments/system/core/CodeIgniter.php(481): Booking->register()
#7 /var/www/easyappointments/index.php(331): require_once('...')
#8 {main}

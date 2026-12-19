PAYADMIN COLLEGE PROJECT
========================

1. Install XAMPP and start Apache + MySQL.
2. Copy this folder to C:\xampp\htdocs\payment-gateway
3. Open http://localhost/phpmyadmin
4. Import database/payment_gateway.sql
5. Open http://localhost/payment-gateway/

ADMIN LOGIN
Email: admin@example.com
Password: admin123

CUSTOMER
Open:
http://localhost/payment-gateway/customer/register.php

IMPORTANT
This is a DEMO/SANDBOX college project. It does not process real money.
Do not collect or store CVV, UPI PIN, full card details, OTPs, or passwords.
For real payments, integrate a certified provider's official sandbox/checkout
and verify payment signatures/webhooks server-side.

If the seeded admin password does not work, create the hash using:
<?php echo password_hash('admin123', PASSWORD_DEFAULT); ?>
Then update:
UPDATE users SET password='PASTE_HASH_HERE' WHERE email='admin@example.com';

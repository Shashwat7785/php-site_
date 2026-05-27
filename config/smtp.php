<?php
declare(strict_types=1);

return [
  'host' => getenv('SMTP_HOST') ?: 'smtp.mail.yahoo.com',
  'port' => (int)(getenv('SMTP_PORT') ?: 587),
  'secure' => getenv('SMTP_SECURE') ?: 'tls',
  'username' => getenv('SMTP_USERNAME') ?: 'sachinsinha27nov@yahoo.com',
  'password' => getenv('SMTP_PASSWORD') ?: 'srraeqatyohnwrku',
  'from_email' => getenv('SMTP_FROM_EMAIL') ?: 'sachinsinha27nov@yahoo.com',
  'from_name' => getenv('SMTP_FROM_NAME') ?: 'Sukrida Website',
  'to_email' => getenv('SMTP_TO_EMAIL') ?: 'sachinsinha27nov@yahoo.com',
  'to_name' => getenv('SMTP_TO_NAME') ?: 'Sukrida Admin',
];

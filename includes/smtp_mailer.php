<?php
declare(strict_types=1);

function smtp_read_line($socket): string
{
  $line = '';
  while (($part = fgets($socket, 515)) !== false) {
    $line .= $part;
    if (isset($part[3]) && $part[3] === ' ') {
      break;
    }
  }
  return trim($line);
}

function smtp_expect($socket, array $expectedCodes): array
{
  $line = smtp_read_line($socket);
  $code = (int)substr($line, 0, 3);
  if (!in_array($code, $expectedCodes, true)) {
    return [false, $line];
  }
  return [true, $line];
}

function smtp_send_command($socket, string $command, array $expectedCodes): array
{
  fwrite($socket, $command . "\r\n");
  return smtp_expect($socket, $expectedCodes);
}

function smtp_send_mail(array $smtp, array $mail): array
{
  $host = (string)($smtp['host'] ?? '');
  $port = (int)($smtp['port'] ?? 587);
  $secure = strtolower((string)($smtp['secure'] ?? 'tls'));

  $socket = @stream_socket_client(
    "tcp://{$host}:{$port}",
    $errno,
    $errstr,
    20,
    STREAM_CLIENT_CONNECT
  );

  if (!$socket) {
    return [false, "SMTP connect failed: {$errstr} ({$errno})"];
  }

  stream_set_timeout($socket, 20);

  [$ok, $resp] = smtp_expect($socket, [220]);
  if (!$ok) {
    fclose($socket);
    return [false, "SMTP greeting error: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, 'EHLO localhost', [250]);
  if (!$ok) {
    fclose($socket);
    return [false, "EHLO failed: {$resp}"];
  }

  if ($secure === 'tls') {
    [$ok, $resp] = smtp_send_command($socket, 'STARTTLS', [220]);
    if (!$ok) {
      fclose($socket);
      return [false, "STARTTLS failed: {$resp}"];
    }

    $cryptoOk = stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT);
    if ($cryptoOk !== true) {
      fclose($socket);
      return [false, 'TLS negotiation failed'];
    }

    [$ok, $resp] = smtp_send_command($socket, 'EHLO localhost', [250]);
    if (!$ok) {
      fclose($socket);
      return [false, "EHLO after TLS failed: {$resp}"];
    }
  }

  [$ok, $resp] = smtp_send_command($socket, 'AUTH LOGIN', [334]);
  if (!$ok) {
    fclose($socket);
    return [false, "AUTH LOGIN failed: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, base64_encode((string)$smtp['username']), [334]);
  if (!$ok) {
    fclose($socket);
    return [false, "SMTP username rejected: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, base64_encode((string)$smtp['password']), [235]);
  if (!$ok) {
    fclose($socket);
    return [false, "SMTP password rejected: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, 'MAIL FROM:<' . $mail['from_email'] . '>', [250]);
  if (!$ok) {
    fclose($socket);
    return [false, "MAIL FROM failed: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, 'RCPT TO:<' . $mail['to_email'] . '>', [250, 251]);
  if (!$ok) {
    fclose($socket);
    return [false, "RCPT TO failed: {$resp}"];
  }

  [$ok, $resp] = smtp_send_command($socket, 'DATA', [354]);
  if (!$ok) {
    fclose($socket);
    return [false, "DATA failed: {$resp}"];
  }

  $subject = str_replace(["\r", "\n"], '', (string)$mail['subject']);
  $headers = [
    'Date: ' . date(DATE_RFC2822),
    'From: ' . $mail['from_name'] . ' <' . $mail['from_email'] . '>',
    'To: ' . $mail['to_name'] . ' <' . $mail['to_email'] . '>',
    'Subject: ' . $subject,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
  ];

  $body = str_replace(["\r\n", "\r"], "\n", (string)$mail['body']);
  $body = str_replace("\n.", "\n..", $body);
  $messageData = implode("\r\n", $headers) . "\r\n\r\n" . str_replace("\n", "\r\n", $body) . "\r\n.\r\n";

  fwrite($socket, $messageData);
  [$ok, $resp] = smtp_expect($socket, [250]);

  smtp_send_command($socket, 'QUIT', [221]);
  fclose($socket);

  if (!$ok) {
    return [false, "Message send failed: {$resp}"];
  }

  return [true, 'sent'];
}

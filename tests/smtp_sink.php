<?php

declare(strict_types=1);

// Minimal SMTP server for tests: saves each message as <dir>/<n>.json with recipients and raw data.
[, $port, $dir] = $argv;
$server = stream_socket_server("tcp://127.0.0.1:$port");
$count = 0;
while (true) {
    $connection = @stream_socket_accept($server, 3600);
    if ($connection === false) {
        continue;
    }
    fwrite($connection, "220 sink\r\n");
    $to = [];
    while (($line = fgets($connection)) !== false) {
        $command = strtoupper(substr($line, 0, 4));
        if ($command === 'EHLO') {
            fwrite($connection, "250-sink\r\n250 8BITMIME\r\n");
        } elseif ($command === 'RCPT') {
            preg_match('/<([^>]*)>/', $line, $match);
            $to[] = $match[1];
            fwrite($connection, "250 ok\r\n");
        } elseif ($command === 'DATA') {
            fwrite($connection, "354 go\r\n");
            $data = '';
            while (($line = fgets($connection)) !== false && $line !== ".\r\n") {
                $data .= str_starts_with($line, '.') ? substr($line, 1) : $line;
            }
            file_put_contents(sprintf('%s/%d.json', $dir, ++$count), json_encode(['to' => $to, 'data' => $data]));
            $to = [];
            fwrite($connection, "250 ok\r\n");
        } elseif ($command === 'QUIT') {
            fwrite($connection, "221 bye\r\n");
            break;
        } else {
            fwrite($connection, "250 ok\r\n");
        }
    }
    fclose($connection);
}

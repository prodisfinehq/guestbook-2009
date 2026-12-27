<?php

declare(strict_types=1);

namespace Guestbook;

use PHPMailer;

/** Tells the owner about a new entry. The demo only prepares the letter and never sends it. */
final class Letter
{
    public static function about(string $name): string
    {
        $mail = new PHPMailer();
        $mail->setFrom('guestbook@example.com', 'Guestbook');
        $mail->addAddress('owner@example.com');
        $mail->Subject = 'New entry from ' . $name;
        $mail->Body = 'Somebody still visits. Come and see.';
        // TODO: $mail->send(), when the owner remembers the password
        return $mail->Subject;
    }
}

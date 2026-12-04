<?php
declare(strict_types=1);
echo htmlspecialchars(password_hash('PasswordDemo2026!', PASSWORD_BCRYPT), ENT_QUOTES, 'UTF-8');

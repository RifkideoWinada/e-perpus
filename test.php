<?php

$hash = '$2y$10$yOTjpu5RBciR7vlZtIWgruo9.Qig8tC9ybwxR8Mugi/InZqvvnCDS';

var_dump(password_verify('admin123', $hash));
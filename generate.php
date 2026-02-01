<?php
$plain = 'Password123';        // the password you want to use
$hash = password_hash($plain, PASSWORD_DEFAULT);

echo "Plain: $plain<br>";
echo "Hash: $hash<br>";

if (password_verify($plain, $hash)) {
    echo "OK: password_verify works!";
} else {
    echo "ERROR: password_verify failed!";
}
 
// admin
$plain = 'admin123';        // the password you want to use
$hash = password_hash($plain, PASSWORD_DEFAULT);

echo "Plain: $plain<br>";
echo "Hash: $hash<br>";

if (password_verify($plain, $hash)) {
    echo "OK: password_verify works!";
} else {
    echo "ERROR: password_verify failed!";
}

// dpc
$plain = 'dpc123';        // the password you want to use
$hash = password_hash($plain, PASSWORD_DEFAULT);
echo "Plain: $plain<br>";
echo "Hash: $hash<br>";

if (password_verify($plain, $hash)) {
    echo "OK: password_verify works!";
} else {
    echo "ERROR: password_verify failed!";
}

// seargent
$plain = 'seargent123';        // the password you want to use
$hash = password_hash($plain, PASSWORD_DEFAULT);

echo "Plain: $plain<br>";
echo "Hash: $hash<br>";

if (password_verify($plain, $hash)) {
    echo "OK: password_verify works!";
} else {
    echo "ERROR: password_verify failed!";
}

// officer
$plain = 'officer123';        // the password you want to use
$hash = password_hash($plain, PASSWORD_DEFAULT);

echo "Plain: $plain<br>";
echo "Hash: $hash<br>";

if (password_verify($plain, $hash)) {
    echo "OK: password_verify works!>>>>>>>>";
} else {
    echo "ERROR: password_verify failed!";
}

// to get wat is hashed 

// $hash = '$2y$10$MZpXK5yY6GwlVjcBfOHJ.eT8TLz1T5mJqULPefxPra2eTzODJnsnS';
// var_dump(password_verify("your_guess_here", $hash));

echo password_hash("admin123", PASSWORD_BCRYPT);

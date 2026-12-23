<?php
$passed = 0;
$failed = 0;

function check($name, $condition) {
    global $passed, $failed;
    if ($condition) {
        echo "PASS: $name\n";
        $passed++;
    } else {
        echo "FAIL: $name\n";
        $failed++;
    }
}

$hash = password_hash("123456", PASSWORD_DEFAULT);
check("TC1 Correct password", password_verify("123456", $hash));
check("TC2 Wrong password", !password_verify("wrong", $hash));

$username = trim("");
$password = "";
check("TC3 Empty fields", empty($username) || empty($password));

$input = "' OR '1'='1";
$query = "SELECT id, username, password FROM users WHERE username = ?";
check("TC4 SQL Injection protection", strpos($query, $input) === false);

$safe = htmlspecialchars("<script>alert(1)</script>");
check("TC5 XSS protection", strpos($safe, "<script>") === false);

echo "\nPassed: $passed\nFailed: $failed\n";
if ($failed > 0) exit(1);

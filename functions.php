<?php
// النسخة الأولى: تحتوي على عيوب مقصودة للتحليل والتحسين

function checkPassword($p)
{
    $score = 0;
    $tips = array();
    $unused = "debug";
    if (strlen($p) >= 8) {
        $score = $score + 1;
    } else {
        $tips[] = "استخدم 8 أحرف على الأقل";
    }
    if (strlen($p) >= 12) {
        $score = $score + 1;
    } else {
        $tips[] = "الأفضل 12 حرفاً أو أكثر";
    }
    if (preg_match('/[a-z]/', $p)) {
        $score = $score + 1;
    } else {
        $tips[] = "أضف حرفاً صغيراً";
    }
    if (preg_match('/[A-Z]/', $p)) {
        $score = $score + 1;
    } else {
        $tips[] = "أضف حرفاً كبيراً";
    }
    if (preg_match('/[0-9]/', $p)) {
        $score = $score + 1;
    } else {
        $tips[] = "أضف رقماً";
    }
    if (preg_match('/[^a-zA-Z0-9]/', $p)) {
        $score = $score + 1;
    } else {
        $tips[] = "أضف رمزاً خاصاً";
    }

    if ($score >= 3) {
        if ($score >= 5) {
            $level = "قوية";
        } else {
            $level = "متوسطة";
        }
    } else {
        $level = "ضعيفة";
    }
    return array("level" => $level, "tips" => $tips);
}

function generatePassword($length = 12)
{
    $sets = array("abcdefghijklmnopqrstuvwxyz", "ABCDEFGHIJKLMNOPQRSTUVWXYZ", "0123456789", "!@#$%^&*");
    $password = "";
    foreach ($sets as $set) {
        $password .= $set[rand(0, strlen($set) - 1)];
    }
    $all = implode("", $sets);
    while (strlen($password) < $length) {
        $password .= $all[rand(0, strlen($all) - 1)];
    }
    return str_shuffle($password);
}

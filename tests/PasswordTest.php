<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../functions.php';

class PasswordTest extends TestCase
{
    public function testDigitsOnlyIsWeak()
    {
        $this->assertSame("ضعيفة", checkPassword("123456")['level']);
    }

    public function testLowercaseOnlyIsWeak()
    {
        $this->assertSame("ضعيفة", checkPassword("abcdefgh")['level']);
    }

    public function testMixedIsMedium()
    {
        $this->assertSame("متوسطة", checkPassword("Abcd1234")['level']);
    }

    public function testComplexIsStrong()
    {
        $this->assertSame("قوية", checkPassword('T7#mQ9!vLp2$')['level']);
    }

    public function testGeneratedPasswordIsStrong()
    {
        $password = generatePassword();
        $this->assertSame(12, strlen($password));
        $this->assertSame("قوية", checkPassword($password)['level']);
    }

    // يفشل في النسخة الأولى: كلمة شائعة تُصنف قوية
    public function testCommonPasswordIsWeak()
    {
        $this->assertSame("ضعيفة", checkPassword('P@ssw0rd')['level']);
    }
}

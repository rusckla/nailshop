<?php
use PHPUnit\Framework\TestCase;

class SimpleTest extends TestCase
{
    public function testBasicAssertions()
    {
        $this->assertEquals(4, 2 + 2);
        $this->assertTrue(1 < 2);
        $this->assertFalse(1 > 2);
        $this->assertCount(3, [1, 2, 3]);
    }
    
    public function testStringOperations()
    {
        $string = "NailShop";
        $this->assertStringContainsString("Shop", $string);
        $this->assertEquals(8, strlen($string));
    }
    
    public function testArrayOperations()
    {
        $products = ['Лак для ногтей', 'Крем для рук', 'Пилка'];
        $this->assertCount(3, $products);
        $this->assertContains('Лак для ногтей', $products);
        $this->assertIsArray($products);
    }
    
    public function testEmailFormat()
    {
        $email = "test@example.com";
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
    }
}
?>
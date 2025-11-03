<?php
use PHPUnit\Framework\TestCase;

// Подключаем ваши классы
require_once __DIR__ . '/../models/User.php';

class UserServiceTest extends TestCase
{
    private $userService;
    
    protected function setUp(): void
    {
        $this->userService = new UserService();
    }
    
    public function testEmailValidation()
    {
        // Тест валидных email
        $validEmails = [
            'test@example.com',
            'user.name@domain.co.uk',
            'user+tag@example.org'
        ];
        
        foreach ($validEmails as $email) {
            $this->assertTrue(
                $this->userService->validateEmail($email),
                "Email $email должен быть валидным"
            );
        }
        
        // Тест невалидных email
        $invalidEmails = [
            'invalid-email',
            'user@',
            '@domain.com',
            'user@.com'
        ];
        
        foreach ($invalidEmails as $email) {
            $this->assertFalse(
                $this->userService->validateEmail($email),
                "Email $email должен быть невалидным"
            );
        }
    }
    
    public function testPasswordStrength()
    {
        $strongPasswords = [
            'SecurePass123!',
            'MyP@ssw0rd',
            'Abc123Def!@#'
        ];
        
        $weakPasswords = [
            '123',           // слишком короткий
            'password',      // нет цифр и спецсимволов
            '12345678',      // только цифры
            'abcdefgh'       // только буквы
        ];
        
        foreach ($strongPasswords as $password) {
            $this->assertTrue(
                $this->userService->isPasswordStrong($password),
                "Пароль $password должен быть надежным"
            );
        }
        
        foreach ($weakPasswords as $password) {
            $this->assertFalse(
                $this->userService->isPasswordStrong($password),
                "Пароль $password должен быть ненадежным"
            );
        }
    }
    
    public function testUserDataValidation()
    {
        $validUserData = [
            'name' => 'Иван Иванов',
            'email' => 'ivan@example.com',
            'phone' => '+79161234567'
        ];
        
        $invalidUserData = [
            'name' => '',  // пустое имя
            'email' => 'invalid-email',
            'phone' => '123'  // неполный номер
        ];
        
        $this->assertTrue(
            $this->userService->validateUserData($validUserData),
            "Валидные данные пользователя должны проходить проверку"
        );
        
        $this->assertFalse(
            $this->userService->validateUserData($invalidUserData),
            "Невалидные данные пользователя не должны проходить проверку"
        );
    }
}
?>
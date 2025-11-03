// js/validation.js - на основе вашей PHP валидации
class FormValidator {
    static validateEmail(email) {
        if (!email) return { isValid: false, message: 'Email обязателен для заполнения' };
        
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        const isValid = emailRegex.test(email);
        
        return {
            isValid: isValid,
            message: isValid ? '' : 'Введите корректный email адрес'
        };
    }

    static validatePassword(password) {
        if (!password) return { isValid: false, message: 'Пароль обязателен для заполнения' };
        
        const isValid = password.length >= 6;
        
        return {
            isValid: isValid,
            message: isValid ? '' : 'Пароль должен содержать минимум 6 символов'
        };
    }

    static validateName(name) {
        if (!name) return { isValid: false, message: 'Имя обязательно для заполнения' };
        
        const isValid = name.length >= 2 && name.length <= 50;
        
        return {
            isValid: isValid,
            message: isValid ? '' : 'Имя должно содержать от 2 до 50 символов'
        };
    }

    static validatePhone(phone) {
        if (!phone) return { isValid: true, message: '' };
        
        const phoneRegex = /^(\+7|8)?[\s\-]?\(?[489][0-9]{2}\)?[\s\-]?[0-9]{3}[\s\-]?[0-9]{2}[\s\-]?[0-9]{2}$/;
        const isValid = phoneRegex.test(phone.replace(/\s/g, ''));
        
        return {
            isValid: isValid,
            message: isValid ? '' : 'Введите корректный номер телефона'
        };
    }

    static validateTermsAgreement(agreed) {
        const isValid = agreed;
        
        return {
            isValid: isValid,
            message: isValid ? '' : 'Необходимо согласиться с правилами и политикой конфиденциальности'
        };
    }

    // Комплексная валидация формы регистрации
    static validateRegistrationForm(formData) {
        const errors = {};
        
        const emailValidation = this.validateEmail(formData.email);
        if (!emailValidation.isValid) errors.email = emailValidation.message;
        
        const passwordValidation = this.validatePassword(formData.password);
        if (!passwordValidation.isValid) errors.password = passwordValidation.message;
        
        const firstNameValidation = this.validateName(formData.first_name);
        if (!firstNameValidation.isValid) errors.first_name = firstNameValidation.message;
        
        const lastNameValidation = this.validateName(formData.last_name);
        if (!lastNameValidation.isValid) errors.last_name = lastNameValidation.message;
        
        const phoneValidation = this.validatePhone(formData.phone);
        if (!phoneValidation.isValid) errors.phone = phoneValidation.message;
        
        const termsValidation = this.validateTermsAgreement(formData.agree_terms);
        if (!termsValidation.isValid) errors.agree_terms = termsValidation.message;
        
        return {
            isValid: Object.keys(errors).length === 0,
            errors: errors
        };
    }

    // Валидация формы входа
    static validateLoginForm(formData) {
        const errors = {};
        
        const emailValidation = this.validateEmail(formData.email);
        if (!emailValidation.isValid) errors.email = emailValidation.message;
        
        const passwordValidation = this.validatePassword(formData.password);
        if (!passwordValidation.isValid) errors.password = passwordValidation.message;
        
        return {
            isValid: Object.keys(errors).length === 0,
            errors: errors
        };
    }
}

// Экспорт для тестирования
if (typeof module !== 'undefined' && module.exports) {
    module.exports = FormValidator;
}
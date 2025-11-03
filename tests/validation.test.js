// tests/validation.test.js
const FormValidator = require('../js/validation');

describe('Валидация email', () => {
    test('Корректный email проходит валидацию', () => {
        const result = FormValidator.validateEmail('test@example.com');
        expect(result.isValid).toBe(true);
        expect(result.message).toBe('');
    });

    test('Email без домена не проходит валидацию', () => {
        const result = FormValidator.validateEmail('test@');
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Введите корректный email адрес');
    });

    test('Email без @ не проходит валидацию', () => {
        const result = FormValidator.validateEmail('test.example.com');
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Введите корректный email адрес');
    });

    test('Пустой email не проходит валидацию', () => {
        const result = FormValidator.validateEmail('');
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Email обязателен для заполнения');
    });
});

describe('Валидация пароля', () => {
    test('Пароль из 6 символов проходит валидацию', () => {
        const result = FormValidator.validatePassword('123456');
        expect(result.isValid).toBe(true);
    });

    test('Пароль менее 6 символов не проходит валидацию', () => {
        const result = FormValidator.validatePassword('12345');
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Пароль должен содержать минимум 6 символов');
    });

    test('Пустой пароль не проходит валидацию', () => {
        const result = FormValidator.validatePassword('');
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Пароль обязателен для заполнения');
    });
});

describe('Валидация имени', () => {
    test('Имя из 2 символов проходит валидацию', () => {
        const result = FormValidator.validateName('Ан');
        expect(result.isValid).toBe(true);
    });

    test('Имя из 1 символа не проходит валидацию', () => {
        const result = FormValidator.validateName('А');
        expect(result.isValid).toBe(false);
    });

    test('Пустое имя не проходит валидацию', () => {
        const result = FormValidator.validateName('');
        expect(result.isValid).toBe(false);
    });
});

describe('Валидация телефона', () => {
    test('Корректный российский номер проходит валидацию', () => {
        const result = FormValidator.validatePhone('+7 (999) 123-45-67');
        expect(result.isValid).toBe(true);
    });

    test('Номер без кода страны проходит валидацию', () => {
        const result = FormValidator.validatePhone('89991234567');
        expect(result.isValid).toBe(true);
    });

    test('Некорректный номер не проходит валидацию', () => {
        const result = FormValidator.validatePhone('12345');
        expect(result.isValid).toBe(false);
    });

    test('Пустой телефон проходит валидацию (опциональное поле)', () => {
        const result = FormValidator.validatePhone('');
        expect(result.isValid).toBe(true);
    });
});

describe('Валидация согласия с правилами', () => {
    test('Согласие проходит валидацию', () => {
        const result = FormValidator.validateTermsAgreement(true);
        expect(result.isValid).toBe(true);
    });

    test('Отсутствие согласия не проходит валидацию', () => {
        const result = FormValidator.validateTermsAgreement(false);
        expect(result.isValid).toBe(false);
        expect(result.message).toBe('Необходимо согласиться с правилами и политикой конфиденциальности');
    });
});

describe('Комплексная валидация формы регистрации', () => {
    test('Корректные данные проходят валидацию', () => {
        const formData = {
            first_name: 'Анна',
            last_name: 'Иванова',
            email: 'test@example.com',
            phone: '+7 (999) 123-45-67',
            password: '123456',
            agree_terms: true
        };

        const result = FormValidator.validateRegistrationForm(formData);
        expect(result.isValid).toBe(true);
        expect(Object.keys(result.errors).length).toBe(0);
    });

    test('Некорректные данные не проходят валидацию', () => {
        const formData = {
            first_name: 'А', // слишком короткое имя
            last_name: '', // пустая фамилия
            email: 'invalid-email', // некорректный email
            phone: '123', // некорректный телефон
            password: '123', // короткий пароль
            agree_terms: false // нет согласия
        };

        const result = FormValidator.validateRegistrationForm(formData);
        expect(result.isValid).toBe(false);
        expect(Object.keys(result.errors).length).toBeGreaterThan(0);
    });
});
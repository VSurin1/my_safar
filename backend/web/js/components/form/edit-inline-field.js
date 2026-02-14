window.editableFields = function(fieldsInit, saveUrl, csrfToken, selectOptions = {}) {
    const parsedFields = typeof fieldsInit === 'string' ? JSON.parse(fieldsInit) : fieldsInit;
    return {
        editing: {},
        fields: { ...parsedFields },
        tempFields: { ...parsedFields },
        errorMessage: null,
        fieldErrors: {},
        selectOptions: selectOptions,

        // Функция форматирования даты для отображения
        formatDateForDisplay(fieldName, format = 'd.m.Y') {
            const dateValue = this.fields[fieldName];
            if (!dateValue) return '';

            const date = new Date(dateValue);
            if (isNaN(date.getTime())) return dateValue;

            // Поддержка разных форматов
            switch (format) {
                case 'd.m.Y':
                    return date.toLocaleDateString('ru-RU', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });
                case 'd.m.y':
                    return date.toLocaleDateString('ru-RU', {
                        day: '2-digit',
                        month: '2-digit',
                        year: '2-digit'
                    });
                case 'd/m/Y':
                    return date.toLocaleDateString('en-GB');
                case 'm/d/Y':
                    return date.toLocaleDateString('en-US');
                case 'Y-m-d':
                    return date.toISOString().split('T')[0];
                case 'd M Y':
                    return date.toLocaleDateString('ru-RU', {
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    });
                case 'd.m.Y H:i':
                    return date.toLocaleString('ru-RU', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric',
                        hour: '2-digit',
                        minute: '2-digit'
                    });
                default:
                    return date.toLocaleDateString('ru-RU', {
                        day: '2-digit',
                        month: '2-digit',
                        year: 'numeric'
                    });
            }
        },

        // Функция форматирования даты для input[type="date"]
        formatDateForInput(fieldName) {
            // Сначала пробуем взять из tempFields, потом из fields
            const dateValue = this.tempFields[fieldName] || this.fields[fieldName];
            if (!dateValue) return '';

            const date = new Date(dateValue);
            if (isNaN(date.getTime())) return '';

            return date.toISOString().split('T')[0]; // YYYY-MM-DD
        },

        // Получение текста для выбранного значения select
        getSelectOptionText(fieldName) {
            const value = this.fields[fieldName];
            if (!value) return '';

            // Сначала проверяем локальные опции
            let options = this.selectOptions[fieldName];

            // Если локальных опций нет, проверяем глобальный реестр
            if (!options && typeof window.selectOptionsRegistry !== 'undefined') {
                options = window.selectOptionsRegistry[fieldName];
            }

            if (!options) return value;

            // Если options - это объект вида {value: text}
            if (typeof options === 'object' && !Array.isArray(options)) {
                return options[value] || value;
            }

            // Если options - это массив объектов [{value, text}]
            if (Array.isArray(options)) {
                const option = options.find(opt => opt.value == value);
                return option ? option.text : value;
            }

            return value;
        },

        // Получение опций для select (для динамических списков)
        getSelectOptions(fieldName) {
            // Сначала проверяем локальные опции
            let options = this.selectOptions[fieldName];

            // Если локальных опций нет, проверяем глобальный реестр
            if (!options && typeof window.selectOptionsRegistry !== 'undefined') {
                options = window.selectOptionsRegistry[fieldName];
            }

            if (!options) return [];

            // Если options - это объект вида {value: text}
            if (typeof options === 'object' && !Array.isArray(options)) {
                return Object.entries(options).map(([value, text]) => ({value, text}));
            }

            // Если options - это массив объектов [{value, text}]
            if (Array.isArray(options)) {
                return options;
            }

            return [];
        },

        isEditing(fieldName) {
            return this.editing[fieldName] || false;
        },

        startEditing(fieldName) {
            this.editing = {};
            this.editing[fieldName] = true;
            // Копируем текущее значение в tempFields для редактирования
            this.tempFields[fieldName] = this.fields[fieldName];
            this.errorMessage = null;
            this.fieldErrors = {};
        },

        save(fieldName) {
            this.errorMessage = null;
            this.fieldErrors = {};

            const dataToSend = {
                [fieldName]: this.tempFields[fieldName]
            };

            fetch(saveUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfToken
                },
                body: JSON.stringify(dataToSend)
            })
                .then(res => res.json())
                .then(data => {
                    if (data && !data.error) {
                        // Обновляем значение поля
                        this.fields[fieldName] = data[fieldName] || this.tempFields[fieldName];
                        this.tempFields[fieldName] = this.fields[fieldName];
                        this.editing[fieldName] = false;
                        this.errorMessage = null;
                        this.fieldErrors = {};

                        // Принудительно обновляем DOM для Alpine.js
                        this.$nextTick(() => {
                            // Обновление произойдет автоматически через реактивность
                        });
                    } else {
                        this.errorMessage = data.error || 'Ошибка при сохранении';
                        if (data.errors && typeof data.errors === 'object') {
                            this.fieldErrors = {};
                            for (const [field, messages] of Object.entries(data.errors)) {
                                this.fieldErrors[field] = Array.isArray(messages) ? messages[0] : messages;
                            }
                        }
                    }
                })
                .catch(error => {
                    this.errorMessage = 'Ошибка при отправке запроса';
                    this.fieldErrors = {};
                });
        },

        cancel(fieldName) {
            this.tempFields[fieldName] = this.fields[fieldName];
            this.editing[fieldName] = false;
            this.errorMessage = null;
            this.fieldErrors = {};
        },

        getFieldError(fieldName) {
            return this.fieldErrors[fieldName] || null;
        },

        hasFieldError(fieldName) {
            return !!this.fieldErrors[fieldName];
        }
    };
};
<?php
use yii\helpers\Url;
?>

<div x-data="pdfModal()" x-init="init()">
    <div x-show="isOpen"
         class="modal"
         x-cloak
         @click.self="closeModal()"
    >
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <span class="modal-title"><b>Просмотр PDF</b></span>
                    <button type="button" class="close" @click="closeModal()" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <div x-show="loading" class="text-center">
                        <div class="spinner-border" role="status">
                            <span class="sr-only">Загрузка...</span>
                        </div>
                        <p class="mt-2">Загрузка содержимого...</p>
                    </div>

                    <div x-show="!loading" x-html="content" style="min-height: 400px;"></div>
                </div>

                <div class="modal-footer">
                    <div style="display: flex; justify-content: space-between">
                        <button type="button" class="btn btn-primary" @click="closeModal()">Закрыть</button>
                        <button type="button" class="btn btn btn-success" @click="accept()">Подтвердить</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function pdfModal() {
        return {
            isOpen: false,
            loading: false,
            content: '',
            order_id: null,

            init() {
                window.modalInstance = this;
            },

            openModal(order_id) {
                this.order_id = order_id;

                if (!this.validateInputs()) return;

                this._load_content_modal(order_id);
            },

            async _load_content_modal(order_id) {
                this.isOpen = true;
                this.loading = true;
                this.content = '';

                requestAnimationFrame(() => {
                    const modalEl = document.querySelector('.modal');

                    if (modalEl) {
                        modalEl.classList.add('show');
                    }
                });

                try {
                    const orderAgentReport =this._getFieldOderAgentReport(order_id);

                    const response = await fetch('<?= Url::to(['view-pdf']) ?>?order_id=' + order_id, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': yii.getCsrfToken()
                        },
                        body: JSON.stringify({
                            OrderAgentReport: orderAgentReport
                        })
                    });

                    if (response.ok) {
                        this.content = await response.text();
                    } else {
                        this.content = '<div class="alert alert-danger">Ошибка загрузки содержимого</div>';
                    }
                } catch (error) {
                    console.error('Ошибка:', error);
                    this.content = '<div class="alert alert-danger">Произошла ошибка при загрузке</div>';
                } finally {
                    this.loading = false;
                }
            },

            _getFieldOderAgentReport(order_id) {
                const inputs = document.querySelectorAll(`input[name^='OrderAgentReport[${order_id}]']`);
                const orderAgentReport = {};
                inputs.forEach(input => {
                    const match = input.name.match(/\[(\w+)\]$/);
                    if (match) {
                        orderAgentReport[match[1]] = parseFloat(input.value || 0);
                    }
                });

                return orderAgentReport;
            },

            closeModal() {
                this.id = null;
                this.isOpen = false;
                this.content = '';

                const modalEl = document.querySelector('.modal');
                if (modalEl) {
                    modalEl.classList.remove('show');
                }
            },

            validateInputs() {
                const inputs = document.querySelectorAll(`input[name^='OrderAgentReport[${this.order_id}]']`);
                const row = document.querySelector(`tr[data-order-id='${this.order_id}']`);
                const priceCell = row?.querySelector('td:nth-child(2)');
                const expected = parseFloat(priceCell?.textContent.trim() || 0);

                let total = 0;
                inputs.forEach(input => {
                    total += parseFloat(input.value || 0);
                });

                if (Math.abs(total - expected) > 0.01) {
                    alert(`Сумма не совпадает: ожидалось ${expected}, введено ${total.toFixed(2)}`);
                    return false;
                }

                return true;
            },

            accept() {
                if (!this.validateInputs()) return;

                if (confirm("Вы уверены, что хотите подтвердить?")) {
                    this._accept();
                }
            },

            async _accept() {
                try {
                    const orderAgentReport = this._getFieldOderAgentReport(this.order_id);

                    const response = await fetch('<?= Url::to(['accept']) ?>?order_id=' + this.order_id, {
                        method: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/json',
                            'X-CSRF-Token': yii.getCsrfToken()
                        },
                        body: JSON.stringify({
                            OrderAgentReport: orderAgentReport
                        })
                    });

                    const result = await response.json();
                    console.log('Ответ сервера:', result);

                    location.reload();
                } catch (error) {
                    console.error('Ошибка:', error);
                } finally {
                    this.loading = false;
                }
            }
        }
    }
</script>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

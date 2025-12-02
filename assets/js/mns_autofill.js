/**
 * MNS AutoFill - JavaScript Module
 * Auto-fills customer/lead data from CNPJ and CEP
 *
 * @author MNS -> Lucas Vasconcelos
 * @version 1.0.0
 */

(function() {
    'use strict';

    if (typeof MNS_AUTOFILL_CONFIG === 'undefined') {
        console.warn('MNS AutoFill: Configuration not found');
        return;
    }

    const config = MNS_AUTOFILL_CONFIG;

    /**
     * Field mappings for different contexts
     */
    const fieldMappings = {
        // Customer profile fields
        customer: {
            cnpj: {
                company: ['#company', 'input[name="company"]'],
                address: ['#address', 'textarea[name="address"]'],
                city: ['#city', 'input[name="city"]'],
                state: ['#state', 'input[name="state"]'],
                zip: ['#zip', 'input[name="zip"]'],
                phonenumber: ['#phonenumber', 'input[name="phonenumber"]'],
            },
            cep: {
                address: ['#address', 'textarea[name="address"]'],
                city: ['#city', 'input[name="city"]'],
                state: ['#state', 'input[name="state"]'],
            }
        },
        // Lead profile fields
        lead: {
            cnpj: {
                company: ['input[name="company"]', '#company'],
                name: ['input[name="name"]', '#name'],
                address: ['textarea[name="address"]', '#address'],
                city: ['input[name="city"]', '#city'],
                state: ['input[name="state"]', '#state'],
                zip: ['input[name="zip"]', '#zip'],
                phonenumber: ['input[name="phonenumber"]', '#phonenumber'],
                email: ['input[name="email"]', '#email'],
            },
            cep: {
                address: ['textarea[name="address"]', '#address'],
                city: ['input[name="city"]', '#city'],
                state: ['input[name="state"]', '#state'],
            }
        }
    };

    /**
     * Utility functions
     */
    const utils = {
        /**
         * Remove non-numeric characters
         */
        onlyNumbers: function(str) {
            return str ? str.replace(/\D/g, '') : '';
        },

        /**
         * Format CNPJ
         */
        formatCnpj: function(cnpj) {
            cnpj = this.onlyNumbers(cnpj);
            if (cnpj.length !== 14) return cnpj;
            return cnpj.replace(/^(\d{2})(\d{3})(\d{3})(\d{4})(\d{2})$/, '$1.$2.$3/$4-$5');
        },

        /**
         * Format CEP
         */
        formatCep: function(cep) {
            cep = this.onlyNumbers(cep);
            if (cep.length !== 8) return cep;
            return cep.replace(/^(\d{5})(\d{3})$/, '$1-$2');
        },

        /**
         * Validate CNPJ
         */
        isValidCnpj: function(cnpj) {
            cnpj = this.onlyNumbers(cnpj);
            if (cnpj.length !== 14) return false;
            if (/^(\d)\1+$/.test(cnpj)) return false;
            return true;
        },

        /**
         * Validate CEP
         */
        isValidCep: function(cep) {
            cep = this.onlyNumbers(cep);
            return cep.length === 8;
        },

        /**
         * Find element by multiple selectors
         */
        findElement: function(selectors) {
            for (let i = 0; i < selectors.length; i++) {
                const el = document.querySelector(selectors[i]);
                if (el) return el;
            }
            return null;
        },

        /**
         * Set element value
         */
        setValue: function(element, value) {
            if (!element || !value) return;

            if (element.tagName === 'SELECT') {
                const options = element.options;
                for (let i = 0; i < options.length; i++) {
                    if (options[i].value.toLowerCase() === value.toLowerCase() ||
                        options[i].text.toLowerCase() === value.toLowerCase()) {
                        element.value = options[i].value;
                        break;
                    }
                }
                // Trigger change for select2/selectpicker
                $(element).trigger('change');
                if ($(element).hasClass('selectpicker')) {
                    $(element).selectpicker('refresh');
                }
            } else {
                element.value = value;
                // Trigger input event
                element.dispatchEvent(new Event('input', { bubbles: true }));
                element.dispatchEvent(new Event('change', { bubbles: true }));
            }
        },

        /**
         * Show loading indicator
         */
        showLoading: function(element) {
            if (!config.show_loading) return;

            const wrapper = element.closest('.form-group') || element.parentElement;
            if (!wrapper) return;

            const spinner = document.createElement('div');
            spinner.className = 'mns-autofill-loading';
            spinner.innerHTML = '<i class="fa fa-spinner fa-spin"></i> ' + config.lang.loading;
            wrapper.appendChild(spinner);
        },

        /**
         * Hide loading indicator
         */
        hideLoading: function(element) {
            const wrapper = element.closest('.form-group') || element.parentElement;
            if (!wrapper) return;

            const spinner = wrapper.querySelector('.mns-autofill-loading');
            if (spinner) {
                spinner.remove();
            }
        },

        /**
         * Show success message
         */
        showSuccess: function(message) {
            if (typeof alert_float !== 'undefined') {
                alert_float('success', message);
            }
        },

        /**
         * Show error message
         */
        showError: function(message) {
            if (typeof alert_float !== 'undefined') {
                alert_float('danger', message);
            }
        }
    };

    /**
     * API calls
     */
    const api = {
        /**
         * Consult CNPJ
         */
        consultarCnpj: function(cnpj) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: config.base_url + 'consultar_cnpj',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        cnpj: cnpj,
                        [config.csrf_token_name]: config.csrf_hash
                    },
                    success: function(response) {
                        if (response.success) {
                            resolve(response.data);
                        } else {
                            reject(response.message || config.lang.error_occurred);
                        }
                    },
                    error: function() {
                        reject(config.lang.error_occurred);
                    }
                });
            });
        },

        /**
         * Consult CEP
         */
        consultarCep: function(cep) {
            return new Promise((resolve, reject) => {
                $.ajax({
                    url: config.base_url + 'consultar_cep',
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        cep: cep,
                        [config.csrf_token_name]: config.csrf_hash
                    },
                    success: function(response) {
                        if (response.success) {
                            resolve(response.data);
                        } else {
                            reject(response.message || config.lang.error_occurred);
                        }
                    },
                    error: function() {
                        reject(config.lang.error_occurred);
                    }
                });
            });
        }
    };

    /**
     * Auto-fill handlers
     */
    const autoFill = {
        /**
         * Detect current context (customer or lead)
         */
        getContext: function() {
            if (document.querySelector('.client-form') || window.location.href.indexOf('clients/client') !== -1) {
                return 'customer';
            }
            if (document.querySelector('#lead_form') || window.location.href.indexOf('leads') !== -1) {
                return 'lead';
            }
            return 'customer'; // default
        },

        /**
         * Fill CNPJ data
         */
        fillCnpjData: function(data) {
            const context = this.getContext();
            const mapping = fieldMappings[context].cnpj;

            // Fill company/name
            if (data.company) {
                const companyEl = utils.findElement(mapping.company);
                if (companyEl) utils.setValue(companyEl, data.company);

                // For leads, also fill name if empty
                if (context === 'lead') {
                    const nameEl = utils.findElement(mapping.name);
                    if (nameEl && !nameEl.value) {
                        utils.setValue(nameEl, data.fantasia || data.company);
                    }
                }
            }

            // Fill address
            if (data.address) {
                const addressEl = utils.findElement(mapping.address);
                if (addressEl) utils.setValue(addressEl, data.address);
            }

            // Fill city
            if (data.city) {
                const cityEl = utils.findElement(mapping.city);
                if (cityEl) utils.setValue(cityEl, data.city);
            }

            // Fill state
            if (data.state) {
                const stateEl = utils.findElement(mapping.state);
                if (stateEl) utils.setValue(stateEl, data.state);
            }

            // Fill zip/CEP
            if (data.zip) {
                const zipEl = utils.findElement(mapping.zip);
                if (zipEl) utils.setValue(zipEl, utils.formatCep(data.zip));
            }

            // Fill phone
            if (data.phonenumber) {
                const phoneEl = utils.findElement(mapping.phonenumber);
                if (phoneEl && !phoneEl.value) {
                    utils.setValue(phoneEl, data.phonenumber);
                }
            }

            // Fill email (only for leads and if empty)
            if (data.email && context === 'lead') {
                const emailEl = utils.findElement(mapping.email);
                if (emailEl && !emailEl.value) {
                    utils.setValue(emailEl, data.email);
                }
            }

            // Try to fill custom field "Bairro" if exists
            if (data.bairro) {
                const bairroEl = document.querySelector('input[name*="bairro" i], input[id*="bairro" i]');
                if (bairroEl) utils.setValue(bairroEl, data.bairro);
            }

            // Try to select country Brazil
            this.selectBrazil();

            utils.showSuccess(config.lang.data_filled);
        },

        /**
         * Fill CEP data
         */
        fillCepData: function(data) {
            const context = this.getContext();
            const mapping = fieldMappings[context].cep;

            // Fill address
            if (data.address) {
                const addressEl = utils.findElement(mapping.address);
                if (addressEl) utils.setValue(addressEl, data.address);
            }

            // Fill city
            if (data.city) {
                const cityEl = utils.findElement(mapping.city);
                if (cityEl) utils.setValue(cityEl, data.city);
            }

            // Fill state
            if (data.state) {
                const stateEl = utils.findElement(mapping.state);
                if (stateEl) utils.setValue(stateEl, data.state);
            }

            // Try to fill custom field "Bairro" if exists
            if (data.bairro) {
                const bairroEl = document.querySelector('input[name*="bairro" i], input[id*="bairro" i]');
                if (bairroEl) utils.setValue(bairroEl, data.bairro);
            }

            // Try to select country Brazil
            this.selectBrazil();

            utils.showSuccess(config.lang.data_filled);
        },

        /**
         * Select Brazil in country dropdown
         */
        selectBrazil: function() {
            const countrySelects = document.querySelectorAll('select[name="country"], select[name*="country"]');
            countrySelects.forEach(function(select) {
                const options = select.options;
                for (let i = 0; i < options.length; i++) {
                    const text = options[i].text.toLowerCase();
                    if (text === 'brazil' || text === 'brasil') {
                        select.value = options[i].value;
                        $(select).trigger('change');
                        if ($(select).hasClass('selectpicker')) {
                            $(select).selectpicker('refresh');
                        }
                        break;
                    }
                }
            });
        },

        /**
         * Handle CNPJ blur event
         */
        handleCnpjBlur: async function(event) {
            const input = event.target;
            const value = utils.onlyNumbers(input.value);

            if (!value || value.length !== 14) return;
            if (!utils.isValidCnpj(value)) return;

            utils.showLoading(input);

            try {
                const data = await api.consultarCnpj(value);
                autoFill.fillCnpjData(data);
            } catch (error) {
                utils.showError(error);
            } finally {
                utils.hideLoading(input);
            }
        },

        /**
         * Handle CEP blur event
         */
        handleCepBlur: async function(event) {
            const input = event.target;
            const value = utils.onlyNumbers(input.value);

            if (!value || value.length !== 8) return;
            if (!utils.isValidCep(value)) return;

            utils.showLoading(input);

            try {
                const data = await api.consultarCep(value);
                autoFill.fillCepData(data);
            } catch (error) {
                utils.showError(error);
            } finally {
                utils.hideLoading(input);
            }
        }
    };

    /**
     * Initialize module
     */
    function init() {
        // Wait for DOM
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', initEventListeners);
        } else {
            initEventListeners();
        }

        // Re-initialize on modal open (for leads modal)
        $(document).on('shown.bs.modal', function(e) {
            setTimeout(initEventListeners, 200);
        });

        // Also listen for AJAX complete events (PerfexCRM uses a lot of AJAX)
        $(document).ajaxComplete(function(event, xhr, settings) {
            if (settings.url && (settings.url.indexOf('lead') !== -1 || settings.url.indexOf('client') !== -1)) {
                setTimeout(initEventListeners, 300);
            }
        });

        // Use MutationObserver to detect when lead modal content is loaded
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.addedNodes.length > 0) {
                    mutation.addedNodes.forEach(function(node) {
                        if (node.nodeType === 1 && node.querySelector) {
                            if (node.querySelector('input[name="zip"]') || node.querySelector('input[name="vat"]')) {
                                setTimeout(initEventListeners, 100);
                            }
                        }
                    });
                }
            });
        });

        observer.observe(document.body, {
            childList: true,
            subtree: true
        });
    }

    /**
     * Initialize event listeners
     */
    function initEventListeners() {
        // CNPJ field (VAT field in customers, custom fields in leads)
        if (config.enable_cnpj) {
            const cnpjSelectors = [
                'input[name="vat"]',
                'input#vat',
                'input[name*="cnpj" i]',
                'input[name*="cpf_cnpj" i]',
                'input[id*="cnpj" i]',
                'input[id*="cpf_cnpj" i]'
            ];

            const cnpjFields = document.querySelectorAll(cnpjSelectors.join(', '));
            cnpjFields.forEach(function(field) {
                if (field.dataset.mnsAutofillInit) return;
                field.dataset.mnsAutofillInit = 'true';

                if (config.auto_fill_on_blur) {
                    field.addEventListener('blur', autoFill.handleCnpjBlur);
                }

                addSearchButton(field, 'cnpj');
            });
        }

        // CEP field (ZIP field and custom fields)
        if (config.enable_cep) {
            const cepSelectors = [
                'input[name="zip"]',
                'input#zip',
                'input[name*="cep" i]',
                'input[id*="cep" i]',
                'input[name*="postal" i]'
            ];

            const cepFields = document.querySelectorAll(cepSelectors.join(', '));
            cepFields.forEach(function(field) {
                if (field.dataset.mnsAutofillInit) return;
                field.dataset.mnsAutofillInit = 'true';

                if (config.auto_fill_on_blur) {
                    field.addEventListener('blur', autoFill.handleCepBlur);
                }

                addSearchButton(field, 'cep');
            });
        }
    }

    /**
     * Add search button next to field
     */
    function addSearchButton(field, type) {
        // Check if button already exists
        if (field.parentElement.querySelector('.mns-autofill-btn')) return;

        // Create button
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-default mns-autofill-btn';
        btn.title = type === 'cnpj' ? 'Buscar dados do CNPJ' : 'Buscar endereço pelo CEP';
        btn.innerHTML = '<i class="fa fa-search"></i>';

        btn.addEventListener('click', async function(e) {
            e.preventDefault();
            const value = utils.onlyNumbers(field.value);

            if (type === 'cnpj') {
                if (!value || value.length !== 14) {
                    utils.showError('Digite um CNPJ válido com 14 dígitos');
                    return;
                }

                utils.showLoading(field);
                try {
                    const data = await api.consultarCnpj(value);
                    autoFill.fillCnpjData(data);
                } catch (error) {
                    utils.showError(error);
                } finally {
                    utils.hideLoading(field);
                }
            } else {
                if (!value || value.length !== 8) {
                    utils.showError('Digite um CEP válido com 8 dígitos');
                    return;
                }

                utils.showLoading(field);
                try {
                    const data = await api.consultarCep(value);
                    autoFill.fillCepData(data);
                } catch (error) {
                    utils.showError(error);
                } finally {
                    utils.hideLoading(field);
                }
            }
        });

        // Wrap field in input-group if not already
        const parent = field.parentElement;
        if (!parent.classList.contains('input-group')) {
            const wrapper = document.createElement('div');
            wrapper.className = 'input-group';
            parent.insertBefore(wrapper, field);
            wrapper.appendChild(field);

            const btnWrapper = document.createElement('span');
            btnWrapper.className = 'input-group-btn';
            btnWrapper.appendChild(btn);
            wrapper.appendChild(btnWrapper);
        } else {
            const btnWrapper = document.createElement('span');
            btnWrapper.className = 'input-group-btn';
            btnWrapper.appendChild(btn);
            parent.appendChild(btnWrapper);
        }
    }

    // Initialize
    init();

})();

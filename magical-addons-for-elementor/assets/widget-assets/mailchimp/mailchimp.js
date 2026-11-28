/**
 * Magical Addons for Elementor - MailChimp Widget Handler
 *
 * Human-readable, unminified source code for the MailChimp widget frontend handler.
 *
 * @package Magical_Addons_For_Elementor
 */
(function ($) {
    'use strict';

    /**
     * MailChimp Elementor Frontend Handler
     */
    var Mg_Mailchimp = elementorModules.frontend.handlers.Base.extend({
        getDefaultSettings: function () {
            return {
                selectors: {
                    mcForm: '.mg-mc-form'
                }
            };
        },

        getDefaultElements: function () {
            var element = this.$element.get(0);
            var selectors = this.getSettings('selectors');
            return {
                mcForm: element ? element.querySelectorAll(selectors.mcForm) : []
            };
        },

        onInit: function () {
            elementorModules.frontend.handlers.Base.prototype.onInit.apply(this, arguments);
            this.setupEventListeners();
        },

        setupEventListeners: function () {
            var mcForms = this.elements.mcForm;
            if (!mcForms || !mcForms.length) {
                return;
            }

            mcForms.forEach(function (form) {
                var parent = form.parentNode;
                var listID = parent ? parent.getAttribute('data-list-id') : '';
                var buttonText = parent ? parent.getAttribute('data-button-text') : 'Subscribe';
                var successText = parent ? parent.getAttribute('data-success-text') : 'Thank you for subscribing!';
                var loadingText = parent ? parent.getAttribute('data-loading-text') : 'Subscribing...';

                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    var fname = '';
                    var fnamElement = form.querySelector('.mg-mc-input-fn');
                    if (fnamElement) {
                        fname = (fnamElement.value || '').trim();
                    } else {
                        var hfname = document.getElementById('hfname');
                        if (hfname) {
                            fname = (hfname.value || '').trim();
                        }
                    }

                    var lname = '';
                    var lnamElement = form.querySelector('.mg-mc-input-ln');
                    if (lnamElement) {
                        lname = (lnamElement.value || '').trim();
                    } else {
                        var hlname = document.getElementById('lname');
                        if (hlname) {
                            lname = (hlname.value || '').trim();
                        }
                    }

                    var emailInput = form.querySelector('.mg-mc-input-email');
                    var emailAddress = emailInput ? (emailInput.value || '').trim() : '';

                    var btn = form.querySelector('.mg-mc-subscribe');
                    var btnText = form.querySelector('.mg-mc-subscribe span');
                    var msg = form.querySelector('.mg-mc-message');

                    if (btn) {
                        btn.classList.add('mc-btn-loading');
                    }
                    if (btnText) {
                        btnText.innerHTML = loadingText;
                    }

                    var formData = new FormData();
                    formData.append('action', 'magical_addons_mc_form');
                    formData.append('nonce', typeof magicalAddonsMailchimp !== 'undefined' ? magicalAddonsMailchimp.nonce : '');
                    formData.append('listId', listID);
                    formData.append('firstname', fname);
                    formData.append('lastname', lname);
                    formData.append('email', emailAddress);

                    var ajaxUrl = typeof magicalAddonsMailchimp !== 'undefined' ? magicalAddonsMailchimp.ajax_url : '/wp-admin/admin-ajax.php';
                    var params = new URLSearchParams(formData);

                    fetch(ajaxUrl, {
                        method: 'POST',
                        credentials: 'same-origin',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'Cache-Control': 'no-cache'
                        },
                        body: params
                    })
                        .then(function (response) {
                            return response.json();
                        })
                        .then(function (response) {
                            if (response && response.status === 'subscribed') {
                                form.reset();
                                if (msg) {
                                    msg.classList.remove('mg-mc-error-text');
                                    msg.classList.add('mg-mc-success-text');
                                    msg.style.display = 'block';
                                    msg.innerHTML = '<p>' + successText + '</p>';
                                }
                            } else {
                                if (msg) {
                                    msg.classList.remove('mg-mc-success-text');
                                    msg.classList.add('mg-mc-error-text');
                                    msg.style.display = 'block';
                                    msg.innerHTML = '<p>' + (response && response.status ? response.status : 'Subscription failed.') + '</p>';
                                }
                            }

                            if (btn) {
                                btn.classList.remove('mc-btn-loading');
                            }
                            if (btnText) {
                                btnText.innerHTML = buttonText;
                            }
                        })
                        .catch(function (err) {
                            if (msg) {
                                msg.classList.remove('mg-mc-success-text');
                                msg.classList.add('mg-mc-error-text');
                                msg.style.display = 'block';
                                msg.innerHTML = '<p>' + (err && err.message ? err.message : 'An error occurred.') + '</p>';
                            }
                            if (btn) {
                                btn.classList.remove('mc-btn-loading');
                            }
                            if (btnText) {
                                btnText.innerHTML = buttonText;
                            }
                        });
                });
            });
        }
    });

    /**
     * Register Handler on Elementor Init
     */
    $(window).on('elementor/frontend/init', function () {
        elementorFrontend.hooks.addAction('frontend/element_ready/mg-mailchimp.default', function ($element) {
            elementorFrontend.elementsHandler.addHandler(Mg_Mailchimp, {
                $element: $element
            });
        });
    });
})(jQuery);

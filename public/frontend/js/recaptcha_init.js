/**
 * Google reCAPTCHA Initialization Script
 * - Renders reCAPTCHA widget on pages where the container exists
 * - Sets token value on successful verification
 */

window.onloadCallback = function () {
    const recaptchaElement = document.getElementById("recaptcha");
    if (recaptchaElement && window.recaptchaConfig && window.recaptchaConfig.siteKey) {
        grecaptcha.render("recaptcha", {
            sitekey: window.recaptchaConfig.siteKey,
            callback: function (token) {
                const tokenField = document.getElementById("recaptcha_token");
                if (tokenField) {
                    tokenField.value = token;
                }
            }
        });
    }
};

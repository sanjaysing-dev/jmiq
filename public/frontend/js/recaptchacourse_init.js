function onloadCallback() {
    ['recaptcha1', 'recaptcha2'].forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            grecaptcha.render(id, {
                sitekey: window.recaptchaConfig.siteKey,
                callback: function (token) {
                    const input = document.querySelector(`input[name="${id}"]`);
                    if (input) input.value = token;
                }
            });
        }
    });
}

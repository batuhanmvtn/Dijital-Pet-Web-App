// kayit.js — Kayıt formu client-side doğrulama

(function () {
    const pwInput       = document.getElementById('password');
    const confirmInput  = document.getElementById('passwordConfirm');
    const confirmWrap   = document.getElementById('confirmWrapper');
    const matchHint     = document.getElementById('pwMatchHint');
    const form          = document.getElementById('regForm');

    function checkMatch() {
        const pw  = pwInput ? pwInput.value : '';
        const pw2 = confirmInput ? confirmInput.value : '';

        if (!pw2) {
            if (matchHint) matchHint.textContent = '';
            if (confirmWrap) confirmWrap.classList.remove('match-ok', 'match-error');
            return true;
        }

        if (pw === pw2) {
            if (matchHint) {
                matchHint.textContent = '✓ Şifreler eşleşiyor';
                matchHint.className = 'input-hint hint-ok';
            }
            if (confirmWrap) {
                confirmWrap.classList.remove('match-error');
                confirmWrap.classList.add('match-ok');
            }
            return true;
        } else {
            if (matchHint) {
                matchHint.textContent = '✗ Şifreler eşleşmiyor';
                matchHint.className = 'input-hint hint-error';
            }
            if (confirmWrap) {
                confirmWrap.classList.remove('match-ok');
                confirmWrap.classList.add('match-error');
            }
            return false;
        }
    }

    if (confirmInput) confirmInput.addEventListener('input', checkMatch);
    if (pwInput)      pwInput.addEventListener('input', checkMatch);

    if (form) {
        form.addEventListener('submit', function (e) {
            const username = form.querySelector('input[name="username"]');
            const pw = form.querySelector('input[name="password"]');
            const pw2 = form.querySelector('input[name="password_confirm"]');

            // Kullanıcı adı kontrolü
            if (username && !/^[a-zA-Z0-9_]{3,30}$/.test(username.value.trim())) {
                e.preventDefault();
                alert('Kullanıcı adı 3-30 karakter, sadece harf, rakam ve alt çizgi içerebilir.');
                return;
            }

            // Şifre uzunluk kontrolü
            if (pw && pw.value.length < 6) {
                e.preventDefault();
                alert('Şifre en az 6 karakter olmalıdır.');
                return;
            }

            // Şifre eşleşme kontrolü
            if (!checkMatch()) {
                e.preventDefault();
                alert('Şifreler eşleşmiyor, lütfen tekrar kontrol edin.');
                return;
            }
        });
    }
})();

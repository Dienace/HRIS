<details class="sso-language-menu">
    <summary class="sso-language-menu__button" aria-label="Pilih bahasa">
        <span class="sso-language-menu__code">ID</span>
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m7 10 5 5 5-5z"/></svg>
    </summary>
    <div class="sso-language-menu__dropdown">
        <span class="sso-language-menu__option sso-language-menu__option--active" aria-current="true">ID - Indonesia</span>
        <span class="sso-language-menu__option">EN - English <small>(belum tersedia)</small></span>
    </div>
</details>
<script>
    (() => {
        const languageMenu = document.currentScript.previousElementSibling;
        document.addEventListener('click', (event) => {
            if (!languageMenu.contains(event.target)) {
                languageMenu.open = false;
            }
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && languageMenu.open) {
                languageMenu.open = false;
                languageMenu.querySelector('summary').focus();
            }
        });
    })();
</script>

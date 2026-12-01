</main>

<footer class="pelak-footer">
    <div class="pelak-footer-grid">
        <div>
            <h3>Gabinety Medyczne Pelak</h3>
            <p class="pelak-footer-desc">
                Profesjonalne usługi lekarskie w dziedzinie angiologii, flebologii i gastroenterologii.
                Bezpieczeństwo rzetelnej informacji i opieki klinicznej.
            </p>
            <p class="pelak-footer-copy">© <?php echo date('Y'); ?> Praktyka Lekarska Pelak. Wszelkie prawa zastrzeżone.</p>
        </div>

        <div>
            <h3>Dane Kontaktowe</h3>
            <div class="pelak-footer-row">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>
                    Lubin: CDT Medicus, ul. Leśna 8 · NZOZ „Duodent”, ul. Kresowa 14b/1<br>
                    Polkowice: NZOZ „MEDPOL”, ul. Chełmońskiego 5
                </span>
            </div>
            <div class="pelak-footer-row">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.58 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                <span>
                    <a href="tel:608340162">dr Tomasz Pelak: 608 340 162</a><br>
                    <a href="tel:696161191">dr Joanna Pelak: 696 161 191 (najlepiej SMS)</a>
                </span>
            </div>
        </div>

        <div>
            <h3>Przejrzystość &amp; Standardy</h3>
            <p class="pelak-footer-desc pelak-footer-desc--sm">
                Zapewniamy pełną transparentność procesowania danych medycznych pacjentów zgodnie z unijnymi wymaganiami RODO.
            </p>
            <div class="pelak-footer-rodo">
                <button type="button" class="pelak-rodo-btn" onclick="document.getElementById('pelak-privacy-modal').classList.add('is-open')">
                    Przejdź do: Polityka Prywatności (RODO)
                </button>
            </div>
        </div>
    </div>
</footer>

<?php if (!is_front_page()) : ?>
<a href="<?php echo esc_url(home_url('/')); ?>" class="floating-home" title="Wróć na stronę główną" aria-label="Wróć na stronę główną">
    <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M3 10.5L12 3l9 7.5"/><path d="M5 10v10h14V10"/><path d="M10 20v-6h4v6"/>
    </svg>
</a>
<?php endif; ?>

<div id="pelak-privacy-modal" class="pelak-modal" role="dialog" aria-modal="true" aria-labelledby="pelak-modal-title">
    <div class="pelak-modal-backdrop" onclick="this.parentElement.classList.remove('is-open')"></div>
    <div class="pelak-modal-box">
        <div class="pelak-modal-head">
            <div>
                <h3 id="pelak-modal-title">Polityka Prywatności i RODO</h3>
                <span>Gabinety Medyczne Pelak</span>
            </div>
            <button type="button" class="pelak-modal-close" aria-label="Zamknij" onclick="document.getElementById('pelak-privacy-modal').classList.remove('is-open')">×</button>
        </div>
        <div class="pelak-modal-body">
            <h4>1. Administrator Danych</h4>
            <p>Administratorem danych osobowych pacjentów jest Gabinety Medyczne Pelak (lek. med. Tomasz Pelak oraz lek. med. Joanna Pelak).</p>
            <h4>2. Cel przetwarzania</h4>
            <p>Dane kontaktowe i medyczne przetwarzane są w celu realizacji usług zdrowotnych, rejestracji na wizyty lekarskie oraz prowadzenia dokumentacji medycznej zgodnie z przepisami RODO.</p>
            <h4>3. Bezpieczeństwo serwisu</h4>
            <p>Kwestionariusze na stronie działają wyłącznie lokalnie w przeglądarce i nie przesyłają ani nie zapisują danych zdrowotnych na serwerze.</p>
        </div>
        <div class="pelak-modal-foot">
            <button type="button" class="pelak-modal-accept" onclick="document.getElementById('pelak-privacy-modal').classList.remove('is-open')">Rozumiem i akceptuję</button>
        </div>
    </div>
</div>

<?php wp_footer(); ?>
</body>
</html>
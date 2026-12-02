/* ============================================================
   Office maps (Leaflet + OpenStreetMap)
   - [data-office-map]    homepage: every office as a red dot; clicking a dot opens Google Maps directions,
                            hovering shows a contact pop-up that links to Contact Us
   - [data-location-map]  Contact Us pages: one office (created when scrolled into view)
   ============================================================ */

(() => {
    if (typeof L === 'undefined') return;

    const SRI_LANKA = [[5.85, 79.5], [9.9, 81.95]];
    const TILES = 'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png';
    const ATTRIBUTION = '&copy; <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>';

    const RED = '#d62828';
    const DOT = { radius: 7, color: '#ffffff', weight: 2, fillColor: RED, fillOpacity: 1 };
    const HEAD_DOT = { radius: 10, color: '#ffffff', weight: 3, fillColor: '#9b1c1c', fillOpacity: 1 };

    const escapeHtml = (text) => String(text ?? '').replace(/[&<>"']/g, (c) => (
        { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]
    ));

    function baseMap(el, options = {}) {
        const map = L.map(el, { scrollWheelZoom: false, ...options });
        L.tileLayer(TILES, { maxZoom: 18, attribution: ATTRIBUTION }).addTo(map);
        // Zoom with the wheel only after the visitor clicks the map (page scrolling is not hijacked)
        map.on('click focus', () => map.scrollWheelZoom.enable());
        map.on('mouseout blur', () => map.scrollWheelZoom.disable());
        return map;
    }

    /* ── Homepage: all offices ─────────────────────────────── */
    document.querySelectorAll('[data-office-map]').forEach((el) => {
        let offices = [];
        try { offices = JSON.parse(el.querySelector('script[type="application/json"]')?.textContent || '[]'); } catch { /* none */ }

        const canvas = el.querySelector('.office-map-canvas');
        const map = baseMap(canvas, { minZoom: 6, maxBounds: [[4.5, 78], [11, 83.5]] });
        map.fitBounds(SRI_LANKA);

        const goLabel = el.dataset.goLabel || '';
        const directionsLabel = el.dataset.directionsLabel || '';
        // Phones / tablets have no hover: the first tap shows the pop-up (it has its own Directions button)
        const noHover = window.matchMedia('(hover: none)').matches;
        const openDirections = (office) => window.open(office.directions, '_blank', 'noopener');

        // Pop-up: the contact details are one link to Contact Us; "Get directions" is a separate button
        const popupHtml = (office) => {
            const line = (icon, text) => (text ? `<span class="office-popup-line"><span aria-hidden="true">${icon}</span>${escapeHtml(text)}</span>` : '');
            return `<a class="office-popup-card" href="${escapeHtml(office.url)}">`
                + `<strong class="office-popup-name">${escapeHtml(office.name)}</strong>`
                + line('📍', office.address)
                + line('📞', office.phone)
                + line('✉️', office.email)
                + `<span class="office-popup-go">${escapeHtml(goLabel)} →</span>`
                + `</a>`
                + `<a class="office-popup-dir" href="${escapeHtml(office.directions)}" target="_blank" rel="noopener">${escapeHtml(directionsLabel)}</a>`;
        };

        // Hover pop-ups stay open while the pointer moves from the dot onto the pop-up
        let closeTimer = null;
        const keepOpen = () => { clearTimeout(closeTimer); };
        const closeSoon = (dot) => { keepOpen(); closeTimer = setTimeout(() => dot.closePopup(), 250); };

        // Head Office drawn last so it sits on top
        const sorted = [...offices].sort((a, b) => (a.type === 'head') - (b.type === 'head'));
        sorted.forEach((office) => {
            const pulse = L.circleMarker([office.lat, office.lng], {
                radius: office.type === 'head' ? 18 : 13, stroke: false, fillColor: RED, fillOpacity: .18,
                interactive: false, className: 'office-dot-halo',
            }).addTo(map);

            const dot = L.circleMarker([office.lat, office.lng], {
                ...(office.type === 'head' ? HEAD_DOT : DOT),
                className: 'office-dot',
                bubblingMouseEvents: false,
            }).addTo(map);

            dot.bindPopup(popupHtml(office), {
                className: 'office-popup', offset: [0, -6], closeButton: noHover, autoPan: noHover, maxWidth: 280,
            });
            // Leaflet opens the pop-up on click by default – only phones keep that
            dot.off('click', dot._openPopup, dot);

            dot.on('click', () => {
                if (noHover && !dot.isPopupOpen()) { dot.openPopup(); return; }
                openDirections(office);
            });
            dot.on('mouseover', () => {
                pulse.setStyle({ fillOpacity: .32 });
                if (noHover) return;
                keepOpen();
                map.closePopup();
                dot.openPopup();
            });
            dot.on('mouseout', () => {
                pulse.setStyle({ fillOpacity: .18 });
                if (!noHover) closeSoon(dot);
            });
            dot.on('popupopen', (e) => {
                const box = e.popup.getElement();
                if (!box || box.dataset.hover) return;
                box.dataset.hover = '1';
                box.addEventListener('mouseenter', keepOpen);
                box.addEventListener('mouseleave', () => closeSoon(dot));
            });

            // Keyboard: focus a dot to see its pop-up, Enter opens the directions
            const path = dot.getElement();
            if (path) {
                path.setAttribute('tabindex', '0');
                path.setAttribute('role', 'link');
                path.setAttribute('aria-label', `${office.name} – ${directionsLabel}`);
                path.addEventListener('keydown', (e) => {
                    if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); openDirections(office); }
                });
                path.addEventListener('focus', () => { keepOpen(); dot.openPopup(); });
                path.addEventListener('blur', () => closeSoon(dot));
            }
        });

        // Office list next to the map: hovering a name highlights its dot
        el.querySelectorAll('[data-office-index]').forEach((link) => {
            const office = offices[Number(link.dataset.officeIndex)];
            if (!office) return;
            link.addEventListener('mouseenter', () => map.flyTo([office.lat, office.lng], Math.max(map.getZoom(), 8), { duration: .6 }));
        });
    });

    /* ── Contact pages: one office per map ─────────────────── */
    function createSingle(el) {
        if (el.dataset.ready) return;
        el.dataset.ready = '1';
        const lat = Number(el.dataset.lat);
        const lng = Number(el.dataset.lng);
        const map = baseMap(el, { zoomControl: true });
        map.setView([lat, lng], Number(el.dataset.zoom || 15));
        L.circleMarker([lat, lng], { ...HEAD_DOT, radius: 9 }).addTo(map)
            .bindTooltip(escapeHtml(el.dataset.name || ''), { direction: 'top', offset: [0, -8], className: 'office-tooltip' });
    }

    const singles = document.querySelectorAll('[data-location-map]');
    if ('IntersectionObserver' in window) {
        const io = new IntersectionObserver((entries) => entries.forEach((entry) => {
            if (entry.isIntersecting) { createSingle(entry.target); io.unobserve(entry.target); }
        }), { rootMargin: '200px' });
        singles.forEach((el) => io.observe(el));
    } else {
        singles.forEach(createSingle);
    }

    // Arriving from the homepage map (…#office-12): make sure that card's map is drawn
    const target = location.hash.length > 1 ? document.getElementById(decodeURIComponent(location.hash.slice(1))) : null;
    target?.querySelectorAll('[data-location-map]').forEach(createSingle);
})();

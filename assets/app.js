(() => {
    const catalogue = document.querySelector('[data-catalogue]');
    if (!catalogue) return;
    const links = [...catalogue.querySelectorAll('[data-filter-brand]')];
    const cards = [...catalogue.querySelectorAll('[data-product-brand]')];
    const count = catalogue.querySelector('[data-result-count]');
    const empty = catalogue.querySelector('[data-empty-state]');
    function filter(brand) {
        let visible = 0;
        cards.forEach(card => {
            card.hidden = brand !== 'all' && card.dataset.productBrand !== brand;
            if (!card.hidden) visible++;
        });
        links.forEach(link => {
            const active = link.dataset.filterBrand === brand;
            link.classList.toggle('active', active);
            if (active) link.setAttribute('aria-current', 'true');
            else link.removeAttribute('aria-current');
        });
        count.textContent = `${visible} ${visible === 1 ? 'find' : 'finds'} to fall in love with`;
        empty.hidden = visible > 0;
    }
    links.forEach(link => link.addEventListener('click', event => {
        if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return;
        event.preventDefault();
        history.pushState({}, '', new URL(link.href));
        filter(link.dataset.filterBrand);
    }));
    window.addEventListener('popstate', () => {
        const brand = new URLSearchParams(location.search).get('brand') || 'all';
        filter(links.some(link => link.dataset.filterBrand === brand) ? brand : 'all');
    });
    filter(catalogue.dataset.selectedBrand);
})();

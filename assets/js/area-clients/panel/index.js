!(function () {
    const logoutBtn = document.getElementById('logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function () {
            logoutBtn.disabled = true;
            $.ajax('/use/access', {
                method: 'POST',
                contentType: 'application/json',
                ready: function () {
                    if (this.response.trim() === 'success') {
                        $.href('/');
                    } else {
                        logoutBtn.disabled = false;
                    }
                },
                send: $.stringfy({ type: 'logout' }),
            });
        });
    }

    // Search & category filtering for services
    const searchInput = document.getElementById('orderSearch');
    const toolFilter = document.getElementById('toolFilter');
    const desktopRows = Array.from(document.querySelectorAll('#ordersTableBody .order-row'));
    const mobileCards = Array.from(document.querySelectorAll('#ordersMobileList .order-mobile-card'));
    const countBadge = document.getElementById('ordersCountBadge');
    const tableTotalEl = document.getElementById('tableGrandTotal');
    const mobileTotalEl = document.getElementById('mobileGrandTotal');
    const tableWrap = document.querySelector('.table-wrap');
    const mobileTotalBox = document.querySelector('.orders-mobile-total');
    const filterEmptyState = document.getElementById('filterEmptyState');
    const resetFiltersBtn = document.getElementById('resetFiltersBtn');

    function applyFilters() {
        const query = (searchInput ? searchInput.value : '').trim().toLowerCase();
        const selectedTool = (toolFilter ? toolFilter.value : '').trim().toLowerCase();

        let visibleCount = 0;
        let visibleTotal = 0;

        desktopRows.forEach(function (row) {
            const haystack = row.getAttribute('data-search') || '';
            const rowTool = row.getAttribute('data-tool') || '';
            const matchesQuery = query === '' || haystack.includes(query);
            const matchesTool = selectedTool === '' || rowTool === selectedTool;
            const visible = matchesQuery && matchesTool;

            row.style.display = visible ? '' : 'none';
            if (visible) {
                visibleCount += 1;
                visibleTotal += parseFloat(row.getAttribute('data-amount') || '0') || 0;
            }
        });

        mobileCards.forEach(function (card) {
            const haystack = card.getAttribute('data-search') || '';
            const cardTool = card.getAttribute('data-tool') || '';
            const matchesQuery = query === '' || haystack.includes(query);
            const matchesTool = selectedTool === '' || cardTool === selectedTool;

            card.style.display = matchesQuery && matchesTool ? '' : 'none';
        });

        if (countBadge) {
            countBadge.textContent = String(visibleCount);
        }

        const formattedTotal = visibleTotal.toFixed(2) + ' €';
        if (tableTotalEl) {
            tableTotalEl.textContent = formattedTotal;
        }
        if (mobileTotalEl) {
            mobileTotalEl.textContent = formattedTotal;
        }

        const hasVisible = visibleCount > 0;
        if (filterEmptyState) {
            filterEmptyState.hidden = hasVisible;
        }
        if (tableWrap) {
            tableWrap.style.display = hasVisible ? '' : 'none';
        }
        if (mobileTotalBox) {
            mobileTotalBox.style.display = hasVisible ? '' : 'none';
        }
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }
    if (toolFilter) {
        toolFilter.addEventListener('change', applyFilters);
    }
    if (resetFiltersBtn) {
        resetFiltersBtn.addEventListener('click', function () {
            if (searchInput) searchInput.value = '';
            if (toolFilter) toolFilter.value = '';
            applyFilters();
        });
    }

    // Copy order reference to clipboard
    const copyButtons = document.querySelectorAll('[data-copy-id]');
    copyButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const fullId = btn.getAttribute('data-copy-id') || '';
            if (!fullId || !navigator.clipboard) return;

            navigator.clipboard.writeText(fullId).then(function () {
                btn.classList.add('is-copied');
                const codeEl = btn.querySelector('code');
                const previousText = codeEl ? codeEl.textContent : '';
                if (codeEl) {
                    codeEl.textContent = 'Copiado';
                }
                setTimeout(function () {
                    btn.classList.remove('is-copied');
                    if (codeEl && previousText) {
                        codeEl.textContent = previousText;
                    }
                }, 1400);
            }).catch(function () {});
        });
    });
})();

(() => {
  const pageSize = 20;

  function initializeTable(table) {
    const body = table.tBodies[0];
    if (!body) return;

    const rows = Array.from(body.rows).filter(row => !row.querySelector('.empty-table'));
    const emptySearchRow = document.createElement('tr');
    emptySearchRow.className = 'empty-table empty-search-row';
    emptySearchRow.style.display = 'none';
    const emptySearchCell = document.createElement('td');
    emptySearchCell.colSpan = table.tHead?.rows[0]?.cells.length || 1;
    emptySearchCell.className = 'empty-table';
    emptySearchCell.innerHTML = '<div class="empty-state"><div class="empty-state-icon"><i class="fas fa-magnifying-glass" aria-hidden="true"></i></div><h4>No searches found</h4><p>Try a different search term.</p></div>';
    emptySearchRow.appendChild(emptySearchCell);
    body.appendChild(emptySearchRow);

    let filteredRows = rows;

    const wrapper = table.closest('.table-responsive');
    if (!wrapper) return;

    const pagination = document.createElement('div');
    pagination.className = 'table-pagination';

    const summary = document.createElement('span');
    summary.className = 'table-pagination-summary';

    const controls = document.createElement('nav');
    controls.className = 'table-pagination-pages';
    controls.setAttribute('aria-label', 'Table pages');

    pagination.append(summary, controls);
    wrapper.after(pagination);

    let currentPage = 1;
    let pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));

    function render() {
      pageCount = Math.max(1, Math.ceil(filteredRows.length / pageSize));
      currentPage = Math.min(currentPage, pageCount);
      const start = (currentPage - 1) * pageSize;
      const end = Math.min(start + pageSize, filteredRows.length);
      const currentRows = new Set(filteredRows.slice(start, end));

      rows.forEach(row => {
        row.style.display = currentRows.has(row) ? '' : 'none';
      });

      summary.textContent = filteredRows.length ? `Showing ${start + 1}-${end} of ${filteredRows.length}` : 'Showing 0 of 0';
      controls.replaceChildren();

      function addButton(label, page, options) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'table-page-button';
        button.textContent = label;
        button.disabled = options.disabled;
        button.setAttribute('aria-label', options.ariaLabel);

        if (options.current) {
          button.classList.add('is-current');
          button.setAttribute('aria-current', 'page');
        }

        button.addEventListener('click', () => {
          currentPage = page;
          render();
        });
        controls.appendChild(button);
      }

      addButton('Prev', currentPage - 1, {
        disabled: currentPage === 1,
        ariaLabel: 'Previous page'
      });

      const visiblePages = new Set([1, pageCount]);
      for (let page = Math.max(2, currentPage - 1); page <= Math.min(pageCount - 1, currentPage + 1); page++) {
        visiblePages.add(page);
      }

      let previousPage = 0;
      Array.from(visiblePages).sort((a, b) => a - b).forEach(page => {
        if (page - previousPage > 1) {
          const ellipsis = document.createElement('span');
          ellipsis.className = 'table-pagination-ellipsis';
          ellipsis.textContent = '...';
          controls.appendChild(ellipsis);
        }

        addButton(String(page), page, {
          disabled: false,
          ariaLabel: `Page ${page}`,
          current: page === currentPage
        });
        previousPage = page;
      });

      addButton('Next', currentPage + 1, {
        disabled: currentPage === pageCount,
        ariaLabel: 'Next page'
      });
    }

    render();
    table.addEventListener('catalog-search', event => {
      const query = String(event.detail?.query || '').trim().toLocaleLowerCase();
      Array.from(body.rows).filter(row => row.querySelector('.empty-table')).forEach(row => {
        row.style.display = query ? 'none' : '';
      });
      filteredRows = query
        ? rows.filter(row => row.textContent.toLocaleLowerCase().includes(query))
        : rows;
      emptySearchRow.style.display = query && filteredRows.length === 0 ? '' : 'none';
      currentPage = 1;
      render();
    });
  }

  function initializeTables() {
    document.querySelectorAll('.table-responsive table').forEach(initializeTable);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initializeTables);
  } else {
    initializeTables();
  }
})();

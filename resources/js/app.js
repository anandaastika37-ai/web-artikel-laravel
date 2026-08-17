import Alpine from 'alpinejs'
window.Alpine = Alpine

// Wrap in DOMContentLoaded so this is safe even if the script tag
// ever ends up loaded without `type="module"` defer behavior (e.g. after
// a bundler config change, or if this code gets copy-pasted elsewhere).
document.addEventListener('DOMContentLoaded', () => {

  // Sidebar toggle (mobile)
  const sidebar = document.getElementById('sidebar');
  const backdrop = document.getElementById('backdrop');
  const openBtn = document.getElementById('openSidebar');
  const closeBtn = document.getElementById('closeSidebar');

  function openSidebar(){
    if (!sidebar || !backdrop) return; // guard: avoid throwing if markup isn't on this page
    sidebar.classList.remove('-translate-x-full');
    backdrop.classList.remove('hidden');
  }
  function closeSidebar(){
    if (!sidebar || !backdrop) return;
    sidebar.classList.add('-translate-x-full');
    backdrop.classList.add('hidden');
  }
  openBtn?.addEventListener('click', openSidebar);
  closeBtn?.addEventListener('click', closeSidebar);
  backdrop?.addEventListener('click', closeSidebar);

  // Select all / bulk bar
  const selectAll = document.getElementById('selectAll');
  const bulkBar = document.getElementById('bulkBar');
  const bulkCount = document.getElementById('bulkCount');
  const cardGrid = document.getElementById('cardGrid');

  function refreshBulk(){
    if (!bulkBar || !bulkCount) return;
    const checks = Array.from(document.querySelectorAll('.row-check'));
    const visibleChecked = checks.filter(c => {
      const card = c.closest('.card-item');
      return c.checked && card && card.style.display !== 'none';
    });
    if (visibleChecked.length > 0){
      bulkBar.classList.remove('hidden'); bulkBar.classList.add('flex');
      bulkCount.textContent = visibleChecked.length;
    } else {
      bulkBar.classList.add('hidden'); bulkBar.classList.remove('flex');
    }
  }

  selectAll?.addEventListener('change', () => {
    document.querySelectorAll('.row-check').forEach(c => {
      const card = c.closest('.card-item');
      if (card && card.style.display !== 'none') c.checked = selectAll.checked;
    });
    refreshBulk();
  });

  // Event delegation instead of binding to each checkbox individually.
  // This means checkboxes added later (pagination, AJAX-loaded cards,
  // Livewire re-renders, etc.) work automatically without re-binding.
  cardGrid?.addEventListener('change', (e) => {
    if (e.target.classList.contains('row-check')) refreshBulk();
  });

  // Filter + search
  const searchInput = document.getElementById('tableSearch');
  const categoryFilter = document.getElementById('filterCategory');
  const emptyState = document.getElementById('emptyState');

  function applyFilters(){
    if (!searchInput || !categoryFilter) return;
    const q = searchInput.value.trim().toLowerCase();
    const cat = categoryFilter.value;
    const cards = Array.from(document.querySelectorAll('.card-item')); // re-query live, not cached
    let visibleCount = 0;
    cards.forEach(card => {
      const matchQ = !q || card.dataset.title.includes(q);
      const matchCat = !cat || card.dataset.category === cat;
      const show = matchQ && matchCat;
      card.style.display = show ? '' : 'none';
      if (show) visibleCount++;
    });
    emptyState?.classList.toggle('hidden', visibleCount !== 0);
    refreshBulk();
  }
  searchInput?.addEventListener('input', applyFilters);
  categoryFilter?.addEventListener('change', applyFilters);

  // Delete modal
  const deleteModal = document.getElementById('deleteModal');
  const modalTitle = document.getElementById('modalArticleTitle');
  const cancelDelete = document.getElementById('cancelDelete');
  const confirmDelete = document.getElementById('confirmDelete');
  const modalBackdrop = document.getElementById('modalBackdrop');
  let cardToDelete = null;

  function showModal(card, title){
    if (!deleteModal || !modalTitle) return;
    cardToDelete = card;
    modalTitle.textContent = '"' + title + '"';
    deleteModal.classList.remove('hidden');
    deleteModal.classList.add('flex');
  }
  function hideModal(){
    if (!deleteModal) return;
    deleteModal.classList.add('hidden');
    deleteModal.classList.remove('flex');
    cardToDelete = null;
  }

  // Delegated click handler so delete buttons on newly-added cards work too.
  cardGrid?.addEventListener('click', (e) => {
    const btn = e.target.closest('.btn-delete');
    if (!btn) return;
    showModal(btn.closest('.card-item'), btn.dataset.title);
  });

  cancelDelete?.addEventListener('click', hideModal);
  modalBackdrop?.addEventListener('click', hideModal);
  confirmDelete?.addEventListener('click', () => {
    if (cardToDelete){
      cardToDelete.classList.add('card-removing');
      setTimeout(() => cardToDelete?.remove(), 250);
    }
    hideModal();
  });

});


document.addEventListener('alpine:init', () => {
    Alpine.store('nav', {
        tab: 'statistik',
        setTab(tab) {
            this.tab = tab
        }
    })
})

Alpine.start()

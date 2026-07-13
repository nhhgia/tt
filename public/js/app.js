document.addEventListener('DOMContentLoaded', function() {
    // Sidebar toggle for mobile
    const menuToggle = document.querySelector('.layout-menu-toggle');
    const layoutMenu = document.getElementById('layout-menu');
    const layoutOverlay = document.querySelector('.layout-overlay');
    const dragTarget = document.querySelector('.drag-target');

    if (menuToggle && layoutMenu) {
        menuToggle.addEventListener('click', function() {
            layoutMenu.classList.toggle('show');
            if (layoutOverlay) layoutOverlay.classList.toggle('show');
        });
    }

    if (layoutOverlay) {
        layoutOverlay.addEventListener('click', function() {
            if (layoutMenu) layoutMenu.classList.remove('show');
            layoutOverlay.classList.remove('show');
        });
    }

    if (dragTarget) {
        dragTarget.addEventListener('click', function() {
            if (layoutMenu) layoutMenu.classList.remove('show');
            if (layoutOverlay) layoutOverlay.classList.remove('show');
        });
    }

    // Close sidebar on window resize to desktop
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 1200) {
            if (layoutMenu) layoutMenu.classList.remove('show');
            if (layoutOverlay) layoutOverlay.classList.remove('show');
        }
    });

    // CSRF token setup for AJAX
    const csrfToken = document.querySelector('meta[name="csrf-token"]');
    if (csrfToken) {
        window.csrfToken = csrfToken.getAttribute('content');
    }

    // Context menu for cards
    const contextMenu = document.getElementById('contextMenu');
    const ctxEdit = document.getElementById('ctx-edit');
    const ctxDeleteForm = document.getElementById('ctx-delete-form');

    document.addEventListener('contextmenu', function(e) {
        const card = e.target.closest('.card[data-type]');
        if (!card) return;
        e.preventDefault();

        const type = card.dataset.type;
        const id = card.dataset.id;

        const routes = {
            branch: { edit: 'branch.edit', destroy: 'branch.destroy' },
            facility: { edit: 'facility.edit', destroy: 'facility.destroy' },
            room: { edit: 'room.edit', destroy: 'room.destroy' }
        };

        const route = routes[type];
        if (!route) return;

        ctxEdit.href = '/' + (type === 'branch' ? 'branches' : type === 'facility' ? 'facilities' : 'room') + '/' + id + '/edit';
        ctxDeleteForm.action = '/' + (type === 'branch' ? 'branches' : type === 'facility' ? 'facilities' : 'room') + '/' + id;

        contextMenu.style.display = 'block';
        contextMenu.style.left = e.pageX + 'px';
        contextMenu.style.top = e.pageY + 'px';

        // keep menu within viewport
        const rect = contextMenu.getBoundingClientRect();
        if (rect.right > window.innerWidth) {
            contextMenu.style.left = (e.pageX - rect.width) + 'px';
        }
        if (rect.bottom > window.innerHeight) {
            contextMenu.style.top = (e.pageY - rect.height) + 'px';
        }
    });

    document.addEventListener('click', function() {
        contextMenu.style.display = 'none';
    });
});
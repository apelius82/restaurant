/**
 * Menu Items drag-and-drop and AJAX handler.
 *
 * @package RestaurantManager
 */

(function () {
	'use strict';

	const API = {
		add: function (data) {
			return this.request('restaurant_add_menu_item', data);
		},
		update: function (data) {
			return this.request('restaurant_update_menu_item', data);
		},
		delete: function (postId) {
			return this.request('restaurant_delete_menu_item', { post_id: postId });
		},
		toggleVisibility: function (postId) {
			return this.request('restaurant_toggle_menu_item_visibility', { post_id: postId });
		},
		reorder: function (items) {
			return this.request('restaurant_reorder_menu_items', { items });
		},
		request: function (action, data) {
			data = data || {};
			data.nonce = restaurantManagerAdmin.restNonce;

			return fetch(restaurantManagerAdmin.ajaxUrl, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded',
				},
				body: new URLSearchParams({
					action,
					...data,
				}),
			}).then((response) => response.json());
		},
	};

	document.addEventListener('DOMContentLoaded', function () {
		const modal = document.getElementById('menu-item-modal');
		const form = document.getElementById('menu-item-form');
		const itemsList = document.getElementById('menu-items-list');

		// Add button
		const btnAdd = document.getElementById('btn-add-item');
		if (btnAdd) {
			btnAdd.addEventListener('click', function () {
				document.getElementById('item-id').value = '';
				document.getElementById('modal-title').textContent = restaurantManagerAdmin.i18n.loading;
				form.reset();
				modal.style.display = 'flex';
			});
		}

		// Edit buttons
		document.querySelectorAll('.btn-edit-item').forEach((btn) => {
			btn.addEventListener('click', function () {
				const itemId = this.dataset.itemId;
				// Load item data and populate form
				document.getElementById('item-id').value = itemId;
				modal.style.display = 'flex';
			});
		});

		// Delete buttons
		document.querySelectorAll('.btn-delete-item').forEach((btn) => {
			btn.addEventListener('click', async function () {
				if (!confirm(restaurantManagerAdmin.i18n.deleteConfirm)) {
					return;
				}

				const itemId = this.dataset.itemId;
				const response = await API.delete(itemId);

				if (response.success) {
					const card = document.querySelector(`[data-item-id="${itemId}"]`);
					if (card) {
						card.style.opacity = '0';
						card.style.transition = 'opacity 0.3s';
						setTimeout(() => card.remove(), 300);
					}
				}
			});
		});

		// Visibility toggle
		document.querySelectorAll('.btn-toggle-visibility').forEach((btn) => {
			btn.addEventListener('click', async function () {
				const itemId = this.dataset.itemId;
				const response = await API.toggleVisibility(itemId);

				if (response.success) {
					const card = document.querySelector(`[data-item-id="${itemId}"]`);
					const visibility = card.querySelector('.menu-item-visibility');
					const isNow = response.data.new_status === 'publish';

					visibility.textContent = isNow ? 'Visible' : 'Hidden';
					visibility.classList.toggle('visible', isNow);
					visibility.classList.toggle('hidden', !isNow);

					this.textContent = isNow ? 'Hide' : 'Show';
				}
			});
		});

		// Form submission
		if (form) {
			form.addEventListener('submit', async function (e) {
				e.preventDefault();

				const formData = new FormData(form);
				const itemId = document.getElementById('item-id').value;

				const data = {
					name: formData.get('name'),
					description: formData.get('description'),
					price: formData.get('price'),
					categories: formData.getAll('categories'),
					badges: formData.getAll('badges'),
					allergens: formData.get('allergens').split(',').map(a => a.trim()),
				};

				const response = itemId
					? await API.update({ ...data, post_id: itemId })
					: await API.add(data);

				if (response.success) {
					modal.style.display = 'none';
					// Reload the page to show updated items
					location.reload();
				}
			});
		}

		// Close modal
		const closeModal = () => {
			modal.style.display = 'none';
		};

		document.getElementById('btn-modal-close').addEventListener('click', closeModal);
		document.querySelector('.modal-close').addEventListener('click', closeModal);
		document.querySelector('.modal-overlay').addEventListener('click', closeModal);

		// Drag and drop reordering (if list exists)
		if (itemsList && itemsList.children.length > 0) {
			enableDragDrop();
		}
	});

	function enableDragDrop() {
		let draggedElement = null;

		document.querySelectorAll('.menu-item-card').forEach((item) => {
			item.draggable = true;

			item.addEventListener('dragstart', function () {
				draggedElement = this;
				this.style.opacity = '0.5';
			});

			item.addEventListener('dragend', function () {
				this.style.opacity = '1';
			});

			item.addEventListener('dragover', function (e) {
				e.preventDefault();
				if (draggedElement !== this) {
					this.parentNode.insertBefore(draggedElement, this);
				}
			});
		});

		// Save order on drop
		document.addEventListener('dragend', async function () {
			if (!draggedElement) return;

			const items = Array.from(document.querySelectorAll('.menu-item-card')).map(
				(el) => parseInt(el.dataset.itemId)
			);

		const response = await API.reorder(items);
		if (response.success) {
			console.log('Items reordered successfully');
		}
	});
	}
})();

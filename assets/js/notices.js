/**
 * Notices AJAX handler.
 *
 * @package RestaurantManager
 */

(function () {
	'use strict';

	const NoticeAPI = {
		add: function (data) {
			return this.request('restaurant_add_notice', data);
		},
		update: function (data) {
			return this.request('restaurant_update_notice', data);
		},
		delete: function (noticeId) {
			return this.request('restaurant_delete_notice', { post_id: noticeId });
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
		const modal = document.getElementById('notice-modal');
		const form = document.getElementById('notice-form');

		// Add button
		const btnAdd = document.getElementById('btn-add-notice');
		if (btnAdd) {
			btnAdd.addEventListener('click', function () {
				document.getElementById('notice-id').value = '';
				document.getElementById('modal-title').textContent = restaurantManagerAdmin.i18n.loading;
				form.reset();
				// Set default times
				document.getElementById('notice-start-time').value = '00:00';
				document.getElementById('notice-end-time').value = '23:59';
				modal.style.display = 'flex';
			});
		}

		// Edit buttons
		document.querySelectorAll('.btn-edit-notice').forEach((btn) => {
			btn.addEventListener('click', function () {
				const noticeId = this.dataset.noticeId;
				document.getElementById('notice-id').value = noticeId;
				// TODO: Load notice data and populate form
				modal.style.display = 'flex';
			});
		});

		// Delete buttons
		document.querySelectorAll('.btn-delete-notice').forEach((btn) => {
			btn.addEventListener('click', async function () {
				if (!confirm(restaurantManagerAdmin.i18n.deleteConfirm)) {
					return;
				}

				const noticeId = this.dataset.noticeId;
				const response = await NoticeAPI.delete(noticeId);

				if (response.success) {
					const card = document.querySelector(`[data-notice-id="${noticeId}"]`);
					if (card) {
						card.style.opacity = '0';
						card.style.transition = 'opacity 0.3s';
						setTimeout(() => card.remove(), 300);
					}
				}
			});
		});

		// Form submission
		if (form) {
			form.addEventListener('submit', async function (e) {
				e.preventDefault();

				const formData = new FormData(form);
				const noticeId = document.getElementById('notice-id').value;

				const data = {
					title: formData.get('title'),
					content: formData.get('content'),
					type: formData.get('type'),
					start_date: formData.get('start_date'),
					start_time: formData.get('start_time'),
					end_date: formData.get('end_date'),
					end_time: formData.get('end_time'),
					button_text: formData.get('button_text'),
					button_url: formData.get('button_url'),
				};

				const response = noticeId
					? await NoticeAPI.update({ ...data, post_id: noticeId })
					: await NoticeAPI.add(data);

				if (response.success) {
					modal.style.display = 'none';
					// Reload to show updated notices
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
	});
})();

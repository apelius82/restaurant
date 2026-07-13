/**
 * Opening Hours AJAX handler.
 *
 * @package RestaurantManager
 */

(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		const exceptionForm = document.getElementById('exception-form');
		const closedCheckbox = document.getElementById('exception-closed');
		const exceptionTimes = document.querySelector('.exception-times');
		const tabButtons = document.querySelectorAll('.tab-button');
		const tabContents = document.querySelectorAll('.tab-content');

		// Tab switching
		if (tabButtons.length > 0) {
			tabButtons.forEach((button) => {
				button.addEventListener('click', function () {
					const tabName = this.dataset.tab;

					// Hide all tabs
					tabContents.forEach((content) => {
						content.style.display = 'none';
						content.classList.remove('active');
					});

					// Remove active from all buttons
					tabButtons.forEach((btn) => btn.classList.remove('active'));

					// Show selected tab
					const selectedTab = document.getElementById(tabName);
					if (selectedTab) {
						selectedTab.style.display = 'block';
						selectedTab.classList.add('active');
					}

					// Add active to clicked button
					this.classList.add('active');
				});
			});
		}

	// Day closed checkboxes - toggle time inputs
		document.querySelectorAll('.day-closed-checkbox').forEach((checkbox) => {
			checkbox.addEventListener('change', function () {
				const dayCard = this.closest('.hours-day-card');
				const dayTimes = dayCard.querySelector('.day-times');
				if (dayTimes) {
					dayTimes.style.display = this.checked ? 'none' : 'flex';
				}
			});
		});

	// Exception closed checkbox - toggle time inputs
		if (closedCheckbox) {
			closedCheckbox.addEventListener('change', function () {
				if (exceptionTimes) {
					exceptionTimes.style.display = this.checked ? 'none' : 'flex';
				}
			});
		}

	// Exception form submission
		if (exceptionForm) {
			exceptionForm.addEventListener('submit', async function (e) {
				e.preventDefault();

				const formData = new FormData(exceptionForm);
				const data = {
					action: 'restaurant_add_exception',
					nonce: restaurantManagerAdmin.restNonce,
					date: formData.get('date'),
					open_time: formData.get('open_time'),
					close_time: formData.get('close_time'),
					is_closed: formData.get('is_closed') ? 1 : 0,
					message: formData.get('message'),
				};

				const response = await fetch(restaurantManagerAdmin.ajaxUrl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: new URLSearchParams(data),
				}).then((res) => res.json());

				if (response.success) {
					exceptionForm.reset();
					// Reload to show new exception
					location.reload();
				}
			});
		}

	// Delete exception buttons
		document.querySelectorAll('.btn-delete-exception').forEach((btn) => {
			btn.addEventListener('click', async function () {
				if (!confirm(restaurantManagerAdmin.i18n.deleteConfirm)) {
					return;
				}

				const date = this.dataset.date;
				const data = {
					action: 'restaurant_delete_exception',
					nonce: restaurantManagerAdmin.restNonce,
					date,
				};

				const response = await fetch(restaurantManagerAdmin.ajaxUrl, {
					method: 'POST',
					headers: {
						'Content-Type': 'application/x-www-form-urlencoded',
					},
					body: new URLSearchParams(data),
				}).then((res) => res.json());

				if (response.success) {
					const row = document.querySelector(`[data-exception-date="${date}"]`);
					if (row) {
						row.style.opacity = '0';
						row.style.transition = 'opacity 0.3s';
						setTimeout(() => row.remove(), 300);
					}
				}
			});
		});
	});
})();

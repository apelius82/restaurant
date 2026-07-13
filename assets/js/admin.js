/**
 * Admin JavaScript.
 *
 * @package RestaurantManager
 */

(function () {
	'use strict';

	document.addEventListener('DOMContentLoaded', function () {
		// Handle sold-out checkbox visibility
		const soldOutCheckbox = document.getElementById('lunch_sold_out');
		const soldOutTextGroup = document.getElementById('sold-out-text-group');

		if (soldOutCheckbox && soldOutTextGroup) {
			soldOutCheckbox.addEventListener('change', function () {
				soldOutTextGroup.style.display = this.checked ? 'block' : 'none';
			});
		}

		// Clear success transient after 5 seconds
		const successNotice = document.querySelector('.restaurant-manager-notice.notice-success');
		if (successNotice) {
			setTimeout(function () {
				successNotice.style.opacity = '0';
				successNotice.style.transition = 'opacity 0.3s';
				setTimeout(function () {
					successNotice.remove();
				}, 300);
			}, 5000);
		}

		// Focus management for accessibility
		const form = document.querySelector('.restaurant-manager-form');
		if (form) {
			form.addEventListener('submit', function () {
				const submitButton = form.querySelector('[type="submit"]');
				if (submitButton) {
					submitButton.disabled = true;
					submitButton.textContent = restaurantManagerAdmin.i18n.loading;
				}
			});
		}
	});
})();

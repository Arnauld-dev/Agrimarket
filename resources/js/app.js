

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

document.querySelectorAll('[data-password-toggle]').forEach((button) => {
	button.addEventListener('click', () => {
		const input = document.getElementById(button.dataset.passwordToggle);
		if (!input) return;
		const isPassword = input.type === 'password';
		input.type = isPassword ? 'text' : 'password';
		button.textContent = isPassword ? 'Masquer' : 'Voir';
		button.setAttribute('aria-label', isPassword ? 'Masquer le mot de passe' : 'Afficher le mot de passe');
	});
});

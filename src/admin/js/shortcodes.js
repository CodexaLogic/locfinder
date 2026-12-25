/**
 * The Shortcodes settings page: the attribute filter and the copy buttons.
 *
 * Both start hidden in the markup, so the page still lists every
 * attribute when this script doesn't run. Uses window.locfinderShortcodes
 * for translated strings.
 */

const root = document.querySelector("[data-locfinder-shortcodes]");
const text = window.locfinderShortcodes ?? {};

/** How long the copied check shows, in milliseconds. */
const COPIED_FOR = 2000;

/** Pause between clearing and setting a message, so a repeat is read again. */
const ANNOUNCE_DELAY = 100;

if (root) {
	initializeFilter(root);
	initializeCopy(root);
}

/**
 * Replaces each %s or numbered %1$d placeholder in order.
 *
 * @param {string}           template Translated text.
 * @param {...(string|number)} values Values for the placeholders.
 * @returns {string} The text with the values in.
 */
function format(template, ...values) {
	let next = 0;

	return String(template ?? "").replace(
		/%(?:(\d+)\$)?[sd]/g,
		(match, position) => String(values[position ? position - 1 : next++])
	);
}

/**
 * Hides the rows, and then the groups, that don't match the filter.
 *
 * @param {HTMLElement} container The page's [data-locfinder-shortcodes] element.
 * @returns {void}
 */
function initializeFilter(container) {
	const field = container.querySelector("[data-filter]");
	const input = field?.querySelector("input");
	const count = container.querySelector("[data-count]");
	const empty = container.querySelector("[data-empty]");
	const groups = [...container.querySelectorAll("[data-group]")];
	const rows = [...container.querySelectorAll("tr[data-search]")];

	if (!field || !input) {
		return;
	}

	// Lowercased here, so the PHP doesn't need multibyte functions.
	for (const row of rows) {
		row.dataset.search = row.dataset.search.toLocaleLowerCase();
	}

	const handleInput = () => {
		const query = input.value.trim();
		const needle = query.toLocaleLowerCase();
		let shown = 0;

		for (const row of rows) {
			row.hidden = needle !== "" && !row.dataset.search.includes(needle);
			shown += row.hidden ? 0 : 1;
		}

		for (const group of groups) {
			group.hidden = !group.querySelector(
				"tr[data-search]:not([hidden])"
			);
		}

		count.textContent = needle
			? format(text.count, shown, rows.length)
			: "";
		empty.hidden = shown > 0;
		empty.textContent = shown > 0 ? "" : format(text.empty, query);
	};

	field.hidden = false;
	input.addEventListener("input", handleInput);
}

/**
 * Shows the copy buttons and copies each one's text when clicked.
 *
 * @param {HTMLElement} container The page's [data-locfinder-shortcodes] element.
 * @returns {void}
 */
function initializeCopy(container) {
	const status = container.querySelector("[data-copy-status]");
	const timers = new WeakMap();
	let announceTimer;

	// One visible error, moved under whichever box failed.
	const error = document.createElement("p");
	error.className = "locfinder-shortcode-docs__copy-error";
	error.hidden = true;

	const announce = (message) => {
		status.textContent = "";
		clearTimeout(announceTimer);
		announceTimer = setTimeout(() => {
			status.textContent = message;
		}, ANNOUNCE_DELAY);
	};

	const handleClick = async (event) => {
		const button = event.target.closest("[data-copy]");

		if (!button) {
			return;
		}

		const value = button.dataset.copy;
		const box = button.parentElement;

		if (!(await copyText(value))) {
			selectText(box.querySelector("code"));
			error.textContent = text.failed ?? "";
			box.after(error);
			error.hidden = false;
			announce(error.textContent);
			return;
		}

		error.hidden = true;
		announce(format(text.copied, value));
		button.classList.add("is-copied");
		clearTimeout(timers.get(button));
		timers.set(
			button,
			setTimeout(() => button.classList.remove("is-copied"), COPIED_FOR)
		);
	};

	for (const button of container.querySelectorAll("[data-copy]")) {
		button.hidden = false;
	}

	container.addEventListener("click", handleClick);
}

/**
 * Selects an element's text, so it can be copied by hand.
 *
 * @param {HTMLElement|null} element The element to select.
 * @returns {void}
 */
function selectText(element) {
	const selection = window.getSelection();

	if (!element || !selection) {
		return;
	}

	const range = document.createRange();
	range.selectNodeContents(element);
	selection.removeAllRanges();
	selection.addRange(range);
}

/**
 * Copies text to the clipboard. The Clipboard API needs HTTPS, so on a
 * plain HTTP site this falls back to a selected, off-screen textarea.
 *
 * @param {string} value Text to copy.
 * @returns {Promise<boolean>} Whether it was copied.
 */
async function copyText(value) {
	if (window.isSecureContext && navigator.clipboard) {
		try {
			await navigator.clipboard.writeText(value);
			return true;
		} catch {
			// Denied; try the fallback.
		}
	}

	const area = document.createElement("textarea");
	const focused = document.activeElement;

	area.value = value;
	area.setAttribute("readonly", "");
	area.style.position = "fixed";
	area.style.insetInlineStart = "-9999px";
	document.body.append(area);
	area.select();

	let copied = false;

	try {
		copied = document.execCommand("copy");
	} catch {
		copied = false;
	}

	area.remove();
	focused?.focus();

	return copied;
}

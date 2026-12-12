import { __ } from "@wordpress/i18n";

/**
 * A note that a feature is in Location Finder Pro: the Pro badge and a
 * short title, then an optional description and a "Learn more" link.
 * Shown only where Pro hasn't added its own control. Matches
 * Admin::proUpsell() on the settings pages, and Codexa Blocks' Pro note.
 *
 * @param   {Object} props
 * @param   {string} props.title         Short phrase next to the badge, e.g. "Style your map".
 * @param   {string} [props.description] What the feature does, below the badge.
 * @param   {string} props.url           Destination for the "Learn more" link. Omitted entirely when empty.
 * @param   {string} [props.badgeLabel]  Badge text. Defaults to "Pro".
 * @param   {string} [props.linkText]    Link text before the arrow. Defaults to "Learn more".
 * @returns {JSX.Element}                The rendered note.
 */
export function ProUpsell({
	title,
	description,
	url,
	badgeLabel = __("Pro", "locfinder"),
	linkText = __("Learn more", "locfinder"),
}) {
	return (
		<div className="locfinder-pro-upsell">
			<div className="locfinder-pro-note">
				<div className="locfinder-pro-note__line">
					<span className="locfinder-pro-badge">
						<LockIcon />
						{badgeLabel}
					</span>
					<span className="locfinder-pro-note__text">{title}</span>
				</div>
				{description && (
					<p className="locfinder-pro-note__description">
						{description}
					</p>
				)}
				{url && (
					<a
						className="locfinder-pro-note__link"
						href={url}
						target="_blank"
						rel="noopener noreferrer"
					>
						{linkText}
						<span className="screen-reader-text">
							{" "}
							{__("(opens in a new tab)", "locfinder")}
						</span>
						<span aria-hidden="true">→</span>
					</a>
				)}
			</div>
		</div>
	);
}

/**
 * The badge's padlock, the same drawing as Admin::LOCK_ICON and Codexa
 * Blocks' Pro note.
 *
 * @returns {JSX.Element} The icon.
 */
function LockIcon() {
	return (
		<svg
			xmlns="http://www.w3.org/2000/svg"
			viewBox="0 0 24 24"
			width="14"
			height="14"
			aria-hidden="true"
			focusable="false"
		>
			<path
				d="M9.25 11.1H7.75C7.47386 11.1 7.25 11.3239 7.25 11.6V17.6C7.25 17.8761 7.47386 18.1 7.75 18.1H16.25C16.5261 18.1 16.75 17.8761 16.75 17.6V11.6C16.75 11.3239 16.5261 11.1 16.25 11.1H14.75M9.25 11.1V7.85C9.25 6.33122 10.4812 5.1 12 5.1C13.5188 5.1 14.75 6.33122 14.75 7.85V11.1M9.25 11.1H14.75"
				fill="none"
				stroke="currentColor"
				strokeWidth="1.5"
				vectorEffect="non-scaling-stroke"
			/>
			<path
				d="M16.25 18.1H7.75C7.47386 18.1 7.25 17.8761 7.25 17.6V11.6C7.25 11.3239 7.47386 11.1 7.75 11.1H16.25C16.5261 11.1 16.75 11.3239 16.75 11.6V17.6C16.75 17.8761 16.5261 18.1 16.25 18.1Z"
				fill="currentColor"
			/>
		</svg>
	);
}

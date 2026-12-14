/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import { translate as t } from '@nextcloud/l10n'

export const HINTS = {
	add_button: {
		placement: 'left-start',
		distance: 16,
		title: () => t('nmc_onboarding', 'Welcome to your MagentaCLOUD!'),
		text: () => t('nmc_onboarding', 'Use "+ Add" to upload files and folders or to create new folders. You can also simply drag and drop files into this window. From package M onwards, you can create Office documents here as well.'),
		findAnchor: () => document.querySelector('[data-cy-upload-picker].files-list__header-upload-button'),
	},
	share_button: {
		placement: 'bottom-end',
		distance: 20,
		title: () => t('nmc_onboarding', 'Ready to share?'),
		text: () => t('nmc_onboarding', 'Would you like to share your file or folder with others? This button lets you decide how and with whom you share your content.'),
		findAnchor: () => document.querySelector('[data-cy-files-list-row] .files-list__row-action-sharing-popup'),
	},
}

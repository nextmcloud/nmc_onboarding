/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import { translate as t } from '@nextcloud/l10n'

const isAlbumsRoute = () => /\/apps\/photos\/(albums|sharedalbums)(\/|$)/.test(window.location.pathname)

/**
 * page: where the hint can appear.
 * trigger: 'auto' shows the hint whenever its anchor is visible,
 * 'event' only after main.js has triggered it.
 * Lower priority wins when several hints could show.
 */
export const HINTS = {
	share_dialog: {
		page: 'files',
		trigger: 'auto',
		priority: 0,
		variant: 'green',
		placement: 'left',
		// Arrow tip on the dialog edge, vertically at the recipient input.
		offset: ({ elements }) => {
			const dialog = elements.reference.closest('.modal-container')
			return elements.reference.getBoundingClientRect().left - dialog.getBoundingClientRect().left + 6
		},
		dismissOnAnchorClick: false,
		dismissWhenAnchorGone: true,
		title: () => t('nmc_onboarding', 'How do you want to share?'),
		text: () => t('nmc_onboarding', 'Enter an email address at the top to send the link to the file or folder directly by email. Or create a link that is copied to your clipboard – to paste and pass on wherever you like.'),
		findAnchor: () => document.querySelector('.modal-container .sharingPopup__content .sharing-search'),
	},
	share_button: {
		page: 'files',
		trigger: 'event',
		priority: 1,
		variant: 'lime',
		placement: 'bottom-end',
		offset: 20,
		title: () => t('nmc_onboarding', 'Ready to share?'),
		text: () => t('nmc_onboarding', 'Would you like to share your file or folder with others? This button lets you decide how and with whom you share your content.'),
		findAnchor: () => document.querySelector('[data-cy-files-list-row] .files-list__row-action-sharing-popup'),
	},
	navigation: {
		page: 'files',
		trigger: 'event',
		priority: 2,
		variant: 'mint',
		placement: 'bottom-start',
		offset: 16,
		arrowInset: 16,
		title: () => t('nmc_onboarding', 'Everything at a glance'),
		text: () => t('nmc_onboarding', 'In this menu you can filter by favorites or shared content. Deleted data first ends up in the trash, where you can restore it. In the display settings you can adjust your view. At the very bottom you always see your storage usage.'),
		findAnchor: () => document.querySelector('#app-navigation-vue [data-cy-files-navigation-settings-button] .app-navigation-entry__name'),
	},
	add_button: {
		page: 'files',
		trigger: 'auto',
		priority: 3,
		variant: 'green',
		placement: 'left-start',
		offset: 16,
		title: () => t('nmc_onboarding', 'Welcome to your MagentaCLOUD!'),
		text: () => t('nmc_onboarding', 'Use "+ Add" to upload files and folders or to create new folders. You can also simply drag and drop files into this window. From package M onwards, you can create Office documents here as well.'),
		findAnchor: () => document.querySelector('[data-cy-upload-picker].files-list__header-upload-button'),
	},
	albums: {
		page: 'photos',
		trigger: 'auto',
		priority: 4,
		variant: 'mint',
		placement: 'bottom-end',
		// Arrow near the bubble's end edge, pointing at the button centre.
		offset: ({ rects }) => ({ mainAxis: 16, alignmentAxis: rects.reference.width / 2 - 22 }),
		title: () => t('nmc_onboarding', 'Your first album starts here'),
		text: () => t('nmc_onboarding', 'Use “Create album” to create a new album. In the following dialog you give it a name and then select the photos and videos that belong to it.'),
		findAnchor: () => document.querySelector('.albums-list .photos-navigation button.button-vue--primary'),
	},
	photos: {
		page: 'photos',
		trigger: 'auto',
		priority: 5,
		variant: 'mint',
		placement: 'right',
		offset: 16,
		title: () => t('nmc_onboarding', 'Your photos & videos at a glance'),
		text: () => t('nmc_onboarding', 'Here you can view and organize your photos and videos. In the left menu you filter by photos, videos or favorites. Under “Albums” you can put together your own collections and share them with others.'),
		findAnchor: () => isAlbumsRoute() ? null : document.querySelector('#app-navigation-vue .app-navigation__all_media'),
	},
}

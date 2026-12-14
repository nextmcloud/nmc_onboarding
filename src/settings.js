/**
 * @copyright Copyright (c) 2026 T-Systems International
 *
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import axios from '@nextcloud/axios'
import { translate as t } from '@nextcloud/l10n'
import { generateUrl } from '@nextcloud/router'

import './settings.scss'

const init = () => {
	const button = document.getElementById('nmc-onboarding-show-tips')
	const status = document.getElementById('nmc-onboarding-status')
	const error = document.getElementById('nmc-onboarding-error')
	if (!button || !status || !error) {
		return
	}

	button.addEventListener('click', async () => {
		button.disabled = true
		status.textContent = ''
		error.textContent = ''

		try {
			await axios.post(generateUrl('/apps/nmc_onboarding/hints/reset'))
			status.textContent = t('nmc_onboarding', 'Tips will appear again as soon as you use the respective feature.')
		} catch (exception) {
			console.error('[nmc_onboarding] Failed to reset hints', exception)
			error.textContent = t('nmc_onboarding', 'Your setting could not be saved. Please try again later.')
		} finally {
			button.disabled = false
		}
	})
}

if (document.readyState === 'loading') {
	document.addEventListener('DOMContentLoaded', init)
} else {
	init()
}
